/**
 * Mapbox enhancement for the Map block.
 *
 * Follows the client's map prototype: gold destination names open a card,
 * attraction icons show their name on hover, focus, or tap, and theme-owned
 * roads, trails, shields, and labels are drawn over the Mapbox Studio style.
 * Every marker that does something is a native button. When Mapbox cannot
 * load, the text list of destinations is shown instead.
 *
 * @package LTT_Dive_In
 */
( function () {
	'use strict';

	const strings = window.ltt_dive_in_map || {};
	const canHover = window.matchMedia && window.matchMedia( '(hover: hover)' );
	const reducedMotion = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' );
	const smallScreen = window.matchMedia && window.matchMedia( '(max-width: 767.98px)' );
	const LABEL_ZOOM_GROWTH = 0.5;
	const LABEL_MAX_SCALE = 2.2;
	const SNOW = {
		density: 0.25,
		intensity: 0.5,
		color: '#ffffff',
		opacity: 0.6,
		'flake-size': 0.3,
		direction: [ 0, 50 ],
		'center-thinning': 0.2,
	};
	// Destination areas farther than this from every destination stay unlinked.
	const AREA_MATCH_METERS = 5000;

	function parse( value, fallback ) {
		try {
			return JSON.parse( value || '' ) || fallback;
		} catch ( error ) {
			return fallback;
		}
	}

	function element( tag, className, text ) {
		const node = document.createElement( tag );

		if ( className ) {
			node.className = className;
		}

		if ( text ) {
			node.textContent = text;
		}

		return node;
	}

	function decorativeImage( className, src, size ) {
		const image = element( 'img', className );

		image.src = src;
		image.alt = '';
		image.width = size;
		image.height = size;
		// The source images are not all square; contain them in the size box,
		// as the prototype's background-size: contain did.
		image.style.setProperty( '--ltt-map-image-size', size + 'px' );
		image.decoding = 'async';

		return image;
	}

	function initMap( root ) {
		const frame = root.querySelector( '[data-ltt-map-frame]' );
		const canvas = root.querySelector( '[data-ltt-map-canvas]' );
		const fallback = root.querySelector( '[data-ltt-map-fallback]' );
		const status = root.querySelector( '[data-ltt-map-status]' );

		if ( ! frame || ! canvas || ! fallback ) {
			return;
		}

		const places = parse( root.dataset.places, [] );
		const attractions = parse( root.dataset.attractions, [] );
		const cartography = parse( root.dataset.cartography, {} );
		const view = cartography.view || {};

		let map = null;
		let loaded = false;
		let activeDestination = null;
		let restoreFocus = false;
		let activeArea = null;
		let hoveredArea = null;
		const destinations = [];
		const tooltips = [];

		function showFallback( reason ) {
			if ( reason && window.console ) {
				window.console.warn( '[LTT Map]', reason );
			}

			root.classList.add( 'is-fallback' );
			frame.hidden = true;
			fallback.hidden = false;

			if ( map ) {
				map.remove();
				map = null;
			}
		}

		function announce( message ) {
			if ( ! status ) {
				return;
			}

			status.textContent = '';
			window.requestAnimationFrame( function () {
				status.textContent = message;
			} );
		}

		/*
		 * Destination areas.
		 */
		function setAreaState( id, highlighted ) {
			if ( null !== id && map && map.getSource( 'ltt-map-areas' ) ) {
				map.setFeatureState( { source: 'ltt-map-areas', id: id }, { highlighted: highlighted } );
			}
		}

		function selectArea( id ) {
			if ( activeArea === id ) {
				return;
			}

			setAreaState( activeArea, activeArea === hoveredArea );
			activeArea = id;
			setAreaState( activeArea, true );
		}

		function linkAreas( collection ) {
			( collection.features || [] ).forEach( function ( feature, index ) {
				const circle = feature.properties && feature.properties[ '@circle' ];
				const center = circle && circle.center;
				let nearest = null;
				let nearestDistance = AREA_MATCH_METERS;

				feature.id = index;

				if ( ! center ) {
					return;
				}

				destinations.forEach( function ( destination ) {
					const distance = new window.mapboxgl.LngLat( center[ 0 ], center[ 1 ] ).distanceTo( new window.mapboxgl.LngLat( destination.place.lngLat[ 0 ], destination.place.lngLat[ 1 ] ) );

					if ( distance < nearestDistance ) {
						nearest = destination;
						nearestDistance = distance;
					}
				} );

				if ( nearest && null === nearest.areaId ) {
					nearest.areaId = index;
				}
			} );

			return collection;
		}

		function addAreas() {
			if ( ! cartography.areas ) {
				return;
			}

			window.fetch( cartography.areas )
				.then( function ( response ) {
					return response.ok ? response.json() : Promise.reject( response.status );
				} )
				.then( function ( collection ) {
					if ( ! map ) {
						return;
					}

					map.addSource( 'ltt-map-areas', { type: 'geojson', data: linkAreas( collection ) } );
					map.addLayer( {
						id: 'ltt-map-areas-hit',
						type: 'fill',
						source: 'ltt-map-areas',
						paint: { 'fill-opacity': 0.001 },
					} );
					map.addLayer( {
						id: 'ltt-map-areas-glow',
						type: 'line',
						source: 'ltt-map-areas',
						paint: {
							'line-color': '#eeb040',
							'line-width': 10,
							'line-blur': 5,
							'line-opacity': [ 'case', [ 'boolean', [ 'feature-state', 'highlighted' ], false ], 0.25, 0 ],
						},
					} );
					map.addLayer( {
						id: 'ltt-map-areas-fill',
						type: 'fill',
						source: 'ltt-map-areas',
						paint: {
							'fill-color': '#eeb040',
							'fill-opacity': [ 'case', [ 'boolean', [ 'feature-state', 'highlighted' ], false ], 0.4, 0 ],
						},
					} );

					// An area opened before the source loaded can now be shown.
					if ( activeDestination ) {
						selectArea( activeDestination.areaId );
					}

					map.on( 'mousemove', 'ltt-map-areas-hit', function ( event ) {
						const id = event.features && event.features.length ? event.features[ 0 ].id : null;

						if ( id === hoveredArea ) {
							return;
						}

						// Only areas that open a destination look clickable.
						map.getCanvas().style.cursor = destinations.some( function ( destination ) {
							return destination.areaId === id;
						} ) ? 'pointer' : '';

						setAreaState( hoveredArea, hoveredArea === activeArea );
						hoveredArea = id;
						setAreaState( hoveredArea, true );
					} );

					map.on( 'mouseleave', 'ltt-map-areas-hit', function () {
						setAreaState( hoveredArea, hoveredArea === activeArea );
						hoveredArea = null;
						map.getCanvas().style.cursor = '';
					} );

					// Selecting an area opens its destination, the same result
					// keyboard users get from the destination name.
					map.on( 'click', 'ltt-map-areas-hit', function ( event ) {
						const id = event.features && event.features.length ? event.features[ 0 ].id : null;
						const match = destinations.find( function ( destination ) {
							return destination.areaId === id;
						} );

						if ( match ) {
							openDestination( match, false );
						}
					} );
				} )
				.catch( function ( error ) {
					if ( window.console ) {
						window.console.warn( '[LTT Map] Destination areas could not load.', error );
					}
				} );
		}

		/*
		 * Destinations.
		 */
		function popupContent( destination ) {
			const place = destination.place;
			const hasImage = place.image && place.image.src;
			const content = element( 'div', 'ltt-map__popup-body' + ( hasImage ? ' ltt-map__popup-body--image' : '' ) );
			const layout = element( 'div', 'ltt-map__popup-layout' );
			const details = element( 'div', 'ltt-map__popup-details' );
			const titleId = root.id + '-popup-title';
			const close = element( 'button', 'ltt-map__popup-close' );
			const closeIcon = element( 'span', '', '×' );

			content.setAttribute( 'role', 'dialog' );
			content.setAttribute( 'aria-labelledby', titleId );

			close.type = 'button';
			close.setAttribute( 'aria-label', strings.close || 'Close destination details' );
			closeIcon.setAttribute( 'aria-hidden', 'true' );
			close.append( closeIcon );
			close.addEventListener( 'click', function () {
				closeDestination( true );
			} );
			content.append( close, layout );

			if ( hasImage ) {
				const image = element( 'img', 'ltt-map__popup-image' );

				image.src = place.image.src;
				image.alt = '';
				image.width = place.image.width;
				image.height = place.image.height;
				image.decoding = 'async';

				if ( place.image.srcset ) {
					image.srcset = place.image.srcset;
					image.sizes = place.image.sizes;
				}

				layout.append( image );
			}

			layout.append( details );

			const title = element( 'p', 'ltt-map__popup-title', place.name );

			title.id = titleId;
			details.append( title );

			if ( place.region ) {
				details.append( element( 'p', 'ltt-map__popup-region', place.region ) );
			}

			if ( place.description ) {
				details.append( element( 'p', 'ltt-map__popup-text', place.description ) );
			}

			if ( place.link && place.link.url ) {
				const link = element( 'a', 'ltt-map__popup-link ltt-button ltt-button--dark-standard', place.link.title );

				link.href = place.link.url;

				if ( '_blank' === place.link.target ) {
					link.target = '_blank';
					link.rel = 'noopener';
					link.append( element( 'span', 'screen-reader-text', ' ' + ( strings.newTab || '(opens in a new tab)' ) ) );
				}

				details.append( link );
			}

			return content;
		}

		// Long text scrolls inside the card, so keyboard users must be able to
		// focus whichever part scrolls at this screen size.
		function makeScrollable( popup, titleId ) {
			popup.querySelectorAll( '.ltt-map__popup-layout, .ltt-map__popup-text' ).forEach( function ( node ) {
				const overflow = window.getComputedStyle( node ).overflowY;

				if ( 'auto' === overflow && node.scrollHeight > node.clientHeight ) {
					node.tabIndex = 0;
					node.setAttribute( 'role', 'group' );
					node.setAttribute( 'aria-labelledby', titleId );
				}
			} );
		}

		function closeDestination( returnFocus ) {
			if ( ! activeDestination ) {
				return;
			}

			restoreFocus = returnFocus;
			activeDestination.popup.remove();
		}

		function openDestination( destination, fromKeyboard ) {
			if ( activeDestination === destination ) {
				closeDestination( fromKeyboard );
				return;
			}

			closeDestination( false );
			hideTooltips();
			activeDestination = destination;
			destination.element.setAttribute( 'aria-expanded', 'true' );
			destination.popup.setDOMContent( popupContent( destination ) ).addTo( map );
			selectArea( destination.areaId );
			makeScrollable( destination.popup.getElement(), root.id + '-popup-title' );

			// The card is centered in the map, which can be taller than the screen.
			destination.popup.getElement().scrollIntoView( { block: 'nearest' } );

			// Move focus into the popup only for keyboard activation, so a mouse
			// click does not show a focus ring inside it.
			if ( fromKeyboard ) {
				const close = destination.popup.getElement().querySelector( '.ltt-map__popup-close' );

				if ( close ) {
					close.focus();
				}
			}

			announce( ( strings.opened || '%s details opened.' ).replace( '%s', destination.place.name ) );
		}

		function createDestinations() {
			places.forEach( function ( place ) {
				const button = element( 'button', 'ltt-map__destination', place.label || place.name );
				const destination = { place: place, element: button, areaId: null };

				button.type = 'button';
				button.setAttribute( 'aria-expanded', 'false' );
				button.setAttribute( 'aria-haspopup', 'dialog' );

				destination.popup = new window.mapboxgl.Popup( {
					closeButton: false,
					closeOnClick: true,
					focusAfterOpen: false,
					maxWidth: 'none',
					className: 'ltt-map__popup',
				} ).setLngLat( place.lngLat );

				destination.popup.on( 'close', function () {
					button.setAttribute( 'aria-expanded', 'false' );

					if ( activeDestination === destination ) {
						activeDestination = null;
						selectArea( null );

						if ( restoreFocus ) {
							button.focus();
						}
					}

					restoreFocus = false;
				} );

				button.addEventListener( 'click', function ( event ) {
					event.stopPropagation();
					// detail is 0 when a keyboard activated the button.
					openDestination( destination, 0 === event.detail );
				} );

				new window.mapboxgl.Marker( { element: button, anchor: 'center' } ).setLngLat( place.lngLat ).addTo( map );
				destinations.push( destination );
			} );
		}

		/*
		 * Attractions.
		 */
		function hideTooltips( except ) {
			tooltips.forEach( function ( tooltip ) {
				if ( tooltip !== except ) {
					tooltip.hide();
				}
			} );
		}

		function createAttractions() {
			attractions.forEach( function ( attraction ) {
				const button = element( 'button', 'ltt-map__attraction' );
				const image = decorativeImage( 'ltt-map__attraction-icon', attraction.icon, attraction.size );
				const hoverImage = decorativeImage( 'ltt-map__attraction-icon ltt-map__attraction-icon--hover', attraction.hoverIcon, attraction.size );
				const label = element( 'p', 'ltt-map__tooltip-text', attraction.name );
				let hideTimer = 0;

				// The button's accessible name already carries the attraction
				// name; the visible tooltip repeats it for sighted users.
				label.setAttribute( 'aria-hidden', 'true' );
				button.type = 'button';
				button.setAttribute( 'aria-label', attraction.name );
				button.append( image, hoverImage );

				const popup = new window.mapboxgl.Popup( {
					closeButton: false,
					closeOnClick: false,
					focusAfterOpen: false,
					maxWidth: 'none',
					className: 'ltt-map__tooltip',
				} ).setLngLat( attraction.lngLat ).setDOMContent( label );

				const tooltip = {
					show: function () {
						window.clearTimeout( hideTimer );
						hideTooltips( tooltip );

						if ( ! popup.isOpen() ) {
							// Icons change size on phones, so measure at opening time.
							popup.setOffset( Math.round( hoverImage.offsetHeight / 2 ) + 6 );
							popup.addTo( map );

							// WCAG 1.4.13: the pointer can move onto the tooltip
							// without it disappearing.
							popup.getElement().addEventListener( 'mouseenter', function () {
								window.clearTimeout( hideTimer );
							} );
							popup.getElement().addEventListener( 'mouseleave', tooltip.hideSoon );
						}

						button.classList.add( 'is-active' );
					},
					hide: function () {
						window.clearTimeout( hideTimer );
						popup.remove();
						button.classList.remove( 'is-active' );
					},
					hideSoon: function () {
						window.clearTimeout( hideTimer );
						hideTimer = window.setTimeout( function () {
							if ( document.activeElement !== button ) {
								tooltip.hide();
							}
						}, 200 );
					},
					isOpen: function () {
						return popup.isOpen();
					},
				};

				button.addEventListener( 'mouseenter', function () {
					if ( canHover && canHover.matches ) {
						tooltip.show();
					}
				} );
				button.addEventListener( 'mouseleave', function () {
					if ( canHover && canHover.matches ) {
						tooltip.hideSoon();
					}
				} );
				button.addEventListener( 'focus', tooltip.show );
				button.addEventListener( 'blur', tooltip.hideSoon );
				button.addEventListener( 'click', function ( event ) {
					event.stopPropagation();

					// Touch screens toggle on tap; hover and focus already show it.
					if ( canHover && canHover.matches && 0 !== event.detail ) {
						return;
					}

					if ( tooltip.isOpen() && 0 === event.detail ) {
						tooltip.hide();
					} else {
						tooltip.show();
					}
				} );

				new window.mapboxgl.Marker( { element: button, anchor: 'center' } ).setLngLat( attraction.lngLat ).addTo( map );
				tooltips.push( tooltip );
			} );
		}

		/*
		 * Theme cartography.
		 */
		function addLines() {
			( cartography.lines || [] ).forEach( function ( line ) {
				const id = 'ltt-map-line-' + line.id;

				map.addSource( id, { type: 'geojson', data: line.url } );
				map.addLayer( {
					id: id,
					type: 'line',
					source: id,
					paint: { 'line-color': line.color, 'line-width': line.width },
				} );
			} );
		}

		function addLabels() {
			( cartography.shields || [] ).forEach( function ( shield ) {
				const image = decorativeImage( 'ltt-map__shield', shield.image, shield.size );

				new window.mapboxgl.Marker( { element: image, anchor: 'center' } ).setLngLat( shield.lngLat ).addTo( map );
			} );

			( cartography.towns || [] ).forEach( function ( town ) {
				new window.mapboxgl.Marker( { element: element( 'p', 'ltt-map__town', town.name ), anchor: 'center' } ).setLngLat( town.lngLat ).addTo( map );
			} );

			( cartography.gateways || [] ).forEach( function ( gateway ) {
				const label = element( 'p', 'ltt-map__gateway ltt-map__gateway--' + gateway.align );

				( gateway.lines || [] ).forEach( function ( line, index ) {
					if ( index ) {
						label.append( document.createElement( 'br' ) );
					}

					label.append( line );
				} );

				if ( gateway.subtitle ) {
					label.append( element( 'span', 'ltt-map__gateway-subtitle', gateway.subtitle ) );
				}

				new window.mapboxgl.Marker( { element: label, anchor: gateway.anchor } ).setLngLat( gateway.lngLat ).addTo( map );
			} );
		}

		/*
		 * Snow. Editors turn it on per block; visitors have no control for it.
		 * It never runs for visitors who ask for reduced motion.
		 */
		function addSnow() {
			if ( ! root.hasAttribute( 'data-snow' ) || 'function' !== typeof map.setSnow ) {
				return;
			}

			function updateSnow() {
				if ( map ) {
					map.setSnow( reducedMotion && reducedMotion.matches ? null : SNOW );
				}
			}

			updateSnow();

			if ( reducedMotion && reducedMotion.addEventListener ) {
				reducedMotion.addEventListener( 'change', updateSnow );
			}
		}

		/*
		 * On phones, labels and icons start small and grow as the visitor zooms
		 * in, at half the speed of the map. The stylesheet applies the scale.
		 */
		function updateZoomScale() {
			const zoomedIn = map.getZoom() - map.getMinZoom();
			const scale = smallScreen && smallScreen.matches ? Math.min( LABEL_MAX_SCALE, Math.max( 1, Math.pow( 2, zoomedIn * LABEL_ZOOM_GROWTH ) ) ) : 1;

			canvas.style.setProperty( '--ltt-map-zoom-scale', scale.toFixed( 3 ) );
		}

		/*
		 * Map.
		 */
		if ( ! window.mapboxgl ) {
			showFallback( 'Mapbox GL JS could not be loaded.' );
			return;
		}

		if ( ! root.dataset.accessToken ) {
			showFallback( 'No Mapbox access token is configured.' );
			return;
		}

		if ( 'function' === typeof window.mapboxgl.supported && ! window.mapboxgl.supported() ) {
			showFallback( 'This browser does not support WebGL.' );
			return;
		}

		window.mapboxgl.accessToken = root.dataset.accessToken;

		// Everything the map opens on: the lake, destinations, and attractions.
		const contentBounds = new window.mapboxgl.LngLatBounds( view.bounds[ 0 ], view.bounds[ 1 ] );

		places.concat( attractions ).forEach( function ( item ) {
			contentBounds.extend( item.lngLat );
		} );

		// Room for the centered destination names and, on phones, the airport label.
		function fitPadding() {
			const side = canvas.clientWidth < 768 ? 56 : 72;

			return { top: 56, bottom: 32, left: side, right: side };
		}

		let userMoved = false;

		// The fitted view is the furthest visitors can zoom out; they zoom in
		// from there. Refit on resize until the visitor has moved the map.
		function fitContent() {
			const camera = map.cameraForBounds( contentBounds, { padding: fitPadding() } );

			if ( ! camera ) {
				return;
			}

			const zoom = Math.min( camera.zoom, view.maxZoom );

			map.setMinZoom( zoom );

			if ( ! userMoved ) {
				map.jumpTo( { center: camera.center, zoom: zoom, bearing: 0 } );
			}

			updateZoomScale();
		}

		try {
			map = new window.mapboxgl.Map( {
				container: canvas,
				style: root.dataset.mapStyle,
				projection: 'globe',
				bounds: contentBounds,
				fitBoundsOptions: { padding: fitPadding() },
				maxZoom: view.maxZoom,
				maxBounds: view.maxBounds,
				// One-finger drags scroll the page on touch screens; two fingers
				// move the map. The mouse wheel never zooms, as in the prototype.
				cooperativeGestures: true,
				scrollZoom: false,
			} );
		} catch ( error ) {
			showFallback( error && error.message );
			return;
		}

		map.touchZoomRotate.disableRotation();
		map.addControl( new window.mapboxgl.NavigationControl(), 'top-right' );
		fitContent();

		// Visitor gestures and controls carry an original event; a window
		// resize also does, but it is not the visitor moving the map.
		function markUserMove( event ) {
			if ( event.originalEvent && 'resize' !== event.originalEvent.type ) {
				userMoved = true;
			}
		}

		map.on( 'movestart', markUserMove );
		map.on( 'zoomstart', markUserMove );
		map.on( 'resize', fitContent );
		map.on( 'zoom', updateZoomScale );

		map.on( 'load', function () {
			loaded = true;
			map.getCanvas().setAttribute( 'aria-label', strings.canvas || 'Lake Tahoe map. Use the arrow keys to pan and plus or minus to zoom.' );
			addLines();
			addLabels();
			createAttractions();
			createDestinations();
			addAreas();
			addSnow();
		} );

		map.on( 'error', function ( event ) {
			const error = event && event.error;
			const code = error && error.status;

			if ( loaded ) {
				return;
			}

			if ( 401 === code ) {
				showFallback( 'Mapbox rejected the access token (401).' );
			} else if ( 403 === code || 404 === code ) {
				showFallback( 'The access token cannot load the map style or tilesets (' + code + '). Check the token account and URL restrictions.' );
			} else {
				showFallback( ( error && error.message ) || 'The map could not load.' );
			}
		} );

		map.on( 'click', function () {
			hideTooltips();
		} );

		// Document-level so Escape also works after a mouse click, which may not
		// move focus into the map (Safari). Only open content reacts.
		document.addEventListener( 'keydown', function ( event ) {
			if ( 'Escape' !== event.key ) {
				return;
			}

			if ( activeDestination ) {
				closeDestination( true );
			} else {
				hideTooltips();
			}
		} );
	}

	/*
	 * Mapbox GL JS and its stylesheet are heavy, so they are fetched only when
	 * a map comes within reach of the viewport. A failed script load leaves
	 * window.mapboxgl unset and initMap shows the text fallback.
	 */
	let mapboxLoader = null;

	function loadMapboxStyle() {
		if ( ! strings.mapboxStyle || document.querySelector( 'link[data-ltt-mapbox-style]' ) ) {
			return Promise.resolve();
		}

		return new Promise( function ( resolve ) {
			const link = document.createElement( 'link' );
			// Insert before the theme map styles so their overrides keep winning.
			const themeStyle = document.getElementById( 'ltt-dive-in-map-css' );

			link.rel = 'stylesheet';
			link.href = strings.mapboxStyle;
			link.setAttribute( 'data-ltt-mapbox-style', '' );
			link.onload = resolve;
			link.onerror = resolve;

			if ( themeStyle && themeStyle.parentNode ) {
				themeStyle.parentNode.insertBefore( link, themeStyle );
			} else {
				document.head.insertBefore( link, document.head.firstChild );
			}
		} );
	}

	function loadMapboxScript() {
		if ( window.mapboxgl || ! strings.mapboxScript ) {
			return Promise.resolve();
		}

		return new Promise( function ( resolve ) {
			const script = document.createElement( 'script' );

			script.src = strings.mapboxScript;
			script.async = true;
			script.onload = resolve;
			script.onerror = resolve;
			document.head.appendChild( script );
		} );
	}

	function loadMapbox() {
		if ( ! mapboxLoader ) {
			mapboxLoader = Promise.all( [ loadMapboxStyle(), loadMapboxScript() ] );
		}

		return mapboxLoader;
	}

	function start( root ) {
		loadMapbox().then( function () {
			initMap( root );
		} );
	}

	const roots = document.querySelectorAll( '[data-ltt-map]' );

	if ( ! ( 'IntersectionObserver' in window ) ) {
		roots.forEach( start );
		return;
	}

	const observer = new window.IntersectionObserver( function ( entries ) {
		entries.forEach( function ( entry ) {
			if ( entry.isIntersecting ) {
				observer.unobserve( entry.target );
				start( entry.target );
			}
		} );
	}, { rootMargin: '600px 0px' } );

	roots.forEach( function ( root ) {
		observer.observe( root );
	} );
}() );
