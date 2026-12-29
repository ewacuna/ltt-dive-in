/**
 * When Are You Visiting: open the date panel and load results without reloading the page.
 *
 * Without JavaScript the form submits as a normal GET and the server renders the results.
 */
( function () {
	'use strict';

	document.querySelectorAll( '[data-visit-planner]' ).forEach( function ( root ) {
		const form = root.querySelector( '[data-visit-planner-form]' );
		const toggle = root.querySelector( '[data-visit-planner-toggle]' );
		const panel = root.querySelector( '[data-visit-planner-dates]' );
		const label = root.querySelector( '[data-visit-planner-label]' );
		const from = root.querySelector( '[data-visit-planner-from]' );
		const to = root.querySelector( '[data-visit-planner-to]' );
		const results = root.querySelector( '[data-visit-planner-results]' );
		const status = root.querySelector( '[data-visit-planner-status]' );
		const clearLink = root.querySelector( '[data-visit-planner-clear]' );

		if ( ! form || ! toggle || ! panel || ! from || ! to || ! results || ! window.fetch ) {
			return;
		}

		let controller = null;

		const setOpen = function ( open ) {
			toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			panel.hidden = ! open;
		};

		const announce = function ( message ) {
			if ( status ) {
				status.textContent = '';
				window.setTimeout( function () {
					status.textContent = message;
				}, 50 );
			}
		};

		const setUrl = function ( params ) {
			const url = new URL( window.location.href );
			url.searchParams.delete( 'visit_from' );
			url.searchParams.delete( 'visit_to' );
			Object.keys( params ).forEach( function ( key ) {
				url.searchParams.set( key, params[ key ] );
			} );
			window.history.replaceState( null, '', url.toString() );
		};

		const clear = function () {
			from.value = '';
			to.value = '';
			to.min = from.min;
			results.innerHTML = '';
			results.hidden = true;
			label.textContent = root.dataset.selectLabel;
			if ( clearLink ) {
				clearLink.hidden = true;
			}
			setOpen( false );
			setUrl( {} );
			announce( root.dataset.cleared );
			toggle.focus();
		};

		const load = function () {
			if ( ! from.value ) {
				from.focus();
				return;
			}

			if ( controller ) {
				controller.abort();
			}
			controller = new AbortController();

			const query = new URLSearchParams( {
				visit_from: from.value,
				visit_to: to.value || from.value,
				id: root.id,
				page: root.dataset.page || '',
			} );

			root.setAttribute( 'aria-busy', 'true' );
			announce( root.dataset.loading );

			fetch( root.dataset.endpoint + ( root.dataset.endpoint.indexOf( '?' ) === -1 ? '?' : '&' ) + query.toString(), {
				credentials: 'same-origin',
				signal: controller.signal,
			} )
				.then( function ( response ) {
					if ( ! response.ok ) {
						throw new Error( 'Request failed' );
					}
					return response.json();
				} )
				.then( function ( data ) {
					results.innerHTML = data.html;
					results.hidden = false;
					label.textContent = data.label;
					from.value = data.from;
					to.value = data.to;
					setUrl( { visit_from: data.from, visit_to: data.to } );
					if ( clearLink ) {
						clearLink.hidden = false;
					}
					setOpen( false );
					announce( root.dataset.shown.replace( '%s', data.label ) );
				} )
				.catch( function ( error ) {
					if ( 'AbortError' !== error.name ) {
						announce( root.dataset.error );
					}
				} )
				.finally( function () {
					root.removeAttribute( 'aria-busy' );
				} );
		};

		toggle.hidden = false;
		setOpen( false );

		toggle.addEventListener( 'click', function () {
			const open = 'true' !== toggle.getAttribute( 'aria-expanded' );
			setOpen( open );
			if ( open ) {
				from.focus();
			}
		} );

		from.addEventListener( 'change', function () {
			to.min = from.value || from.min;
			if ( to.value && to.value < from.value ) {
				to.value = from.value;
			}
		} );

		form.addEventListener( 'submit', function ( event ) {
			event.preventDefault();
			load();
		} );

		root.addEventListener( 'keydown', function ( event ) {
			if ( 'Escape' === event.key && ! panel.hidden ) {
				setOpen( false );
				toggle.focus();
			}
		} );

		if ( clearLink ) {
			clearLink.addEventListener( 'click', function ( event ) {
				event.preventDefault();
				clear();
			} );
		}
	} );
}() );
