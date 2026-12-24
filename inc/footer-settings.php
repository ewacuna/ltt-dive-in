<?php
/**
 * Global footer settings and data helpers.
 *
 * @package LTT_Dive_In
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the footer options page and its versioned field group.
 */
function ltt_dive_in_register_footer_settings() {
	if ( ! function_exists( 'acf_add_options_sub_page' ) || ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$newsletter_form_choices = array();

	if ( is_admin() && class_exists( 'GFAPI' ) ) {
		$gravity_forms = GFAPI::get_forms( true, false, 'title', 'ASC' );

		if ( is_array( $gravity_forms ) ) {
			foreach ( $gravity_forms as $gravity_form ) {
				$newsletter_form_choices[ (string) $gravity_form['id'] ] = $gravity_form['title'];
			}
		}
	}

	acf_add_options_sub_page(
		array(
			'page_title'  => __( 'Footer Settings', 'ltt-dive-in' ),
			'menu_title'  => __( 'Footer Settings', 'ltt-dive-in' ),
			'menu_slug'   => 'ltt-dive-in-footer-settings',
			'parent_slug' => 'themes.php',
			'capability'  => 'edit_theme_options',
			'redirect'    => false,
		)
	);

	acf_add_local_field_group(
		array(
			'key'      => 'group_ltt_dive_in_footer_settings',
			'title'    => __( 'LTT Dive In — Footer Settings', 'ltt-dive-in' ),
			'fields'   => array(
				array(
					'key'   => 'field_ltt_dive_in_footer_content_tab',
					'label' => __( 'Content', 'ltt-dive-in' ),
					'name'  => '',
					'type'  => 'tab',
				),
				array(
					'key'           => 'field_ltt_dive_in_footer_faq_link',
					'label'         => __( 'Frequently Asked Questions button', 'ltt-dive-in' ),
					'name'          => 'ltt_dive_in_footer_faq_link',
					'type'          => 'link',
					'instructions'  => __( 'Choose the FAQ destination. Leave the label blank to use “Frequently Asked Questions”.', 'ltt-dive-in' ),
					'return_format' => 'array',
				),
				array(
					'key'           => 'field_ltt_dive_in_footer_newsletter_heading',
					'label'         => __( 'Newsletter heading', 'ltt-dive-in' ),
					'name'          => 'ltt_dive_in_footer_newsletter_heading',
					'type'          => 'text',
					'default_value' => __( 'Subscribe', 'ltt-dive-in' ),
				),
				array(
					'key'           => 'field_ltt_dive_in_footer_newsletter_description',
					'label'         => __( 'Newsletter description', 'ltt-dive-in' ),
					'name'          => 'ltt_dive_in_footer_newsletter_description',
					'type'          => 'textarea',
					'rows'          => 3,
					'new_lines'     => '',
					'default_value' => __( 'Get trip ideas and seasonal guides delivered to your inbox.', 'ltt-dive-in' ),
				),
				array(
					'key'           => 'field_ltt_dive_in_footer_newsletter_form_id',
					'label'         => __( 'Newsletter form', 'ltt-dive-in' ),
					'name'          => 'ltt_dive_in_footer_newsletter_form_id',
					'type'          => 'select',
					'instructions'  => __( 'Select the active Gravity Form used for footer subscriptions.', 'ltt-dive-in' ),
					'choices'       => $newsletter_form_choices,
					'default_value' => '1',
					'allow_null'    => 1,
					'ui'            => 1,
					'return_format' => 'value',
				),
				array(
					'key'           => 'field_ltt_dive_in_footer_newsletter_disclaimer',
					'label'         => __( 'Newsletter disclaimer', 'ltt-dive-in' ),
					'name'          => 'ltt_dive_in_footer_newsletter_disclaimer',
					'type'          => 'textarea',
					'instructions'  => __( 'Insert {privacy_policy} where the link should appear. Choose the page in Settings → Privacy.', 'ltt-dive-in' ),
					'rows'          => 3,
					'new_lines'     => '',
					'default_value' => __( 'By subscribing you agree to our {privacy_policy} and consent to receive updates from Lake Tahoe Travel.', 'ltt-dive-in' ),
				),
				array(
					'key'   => 'field_ltt_dive_in_footer_logos_tab',
					'label' => __( 'Logos', 'ltt-dive-in' ),
					'name'  => '',
					'type'  => 'tab',
				),
				array(
					'key'           => 'field_ltt_dive_in_footer_brand_logo',
					'label'         => __( 'Main Logo', 'ltt-dive-in' ),
					'name'          => 'ltt_dive_in_footer_brand_logo',
					'type'          => 'image',
					'instructions'  => __( 'Choose a logo that reads clearly on a dark background. Add alt text in the Media Library.', 'ltt-dive-in' ),
					'required'      => 1,
					'return_format' => 'id',
					'preview_size'  => 'medium',
					'library'       => 'all',
				),
				array(
					'key'          => 'field_ltt_dive_in_footer_partner_left_logos',
					'label'        => __( 'Left column logos', 'ltt-dive-in' ),
					'name'         => 'ltt_dive_in_footer_partner_left_logos',
					'type'         => 'repeater',
					'instructions' => __( 'Add at least one logo and arrange them in display order.', 'ltt-dive-in' ),
					'required'     => 1,
					'min'          => 1,
					'layout'       => 'block',
					'button_label' => __( 'Add logo', 'ltt-dive-in' ),
					'wrapper'      => array( 'width' => '50' ),
					'sub_fields'   => array(
						array(
							'key'           => 'field_ltt_dive_in_footer_partner_left_logo',
							'label'         => __( 'Logo', 'ltt-dive-in' ),
							'name'          => 'logo',
							'type'          => 'image',
							'instructions'  => __( 'Use artwork that reads clearly on a dark background and add alt text in the Media Library. SVG is preferred.', 'ltt-dive-in' ),
							'required'      => 1,
							'return_format' => 'id',
							'preview_size'  => 'medium',
							'library'       => 'all',
						),
					),
				),
				array(
					'key'          => 'field_ltt_dive_in_footer_partner_right_logos',
					'label'        => __( 'Right column logos', 'ltt-dive-in' ),
					'name'         => 'ltt_dive_in_footer_partner_right_logos',
					'type'         => 'repeater',
					'instructions' => __( 'Add at least one logo and arrange them in display order.', 'ltt-dive-in' ),
					'required'     => 1,
					'min'          => 1,
					'layout'       => 'block',
					'button_label' => __( 'Add logo', 'ltt-dive-in' ),
					'wrapper'      => array( 'width' => '50' ),
					'sub_fields'   => array(
						array(
							'key'           => 'field_ltt_dive_in_footer_partner_right_logo',
							'label'         => __( 'Logo', 'ltt-dive-in' ),
							'name'          => 'logo',
							'type'          => 'image',
							'instructions'  => __( 'Use artwork that reads clearly on a dark background and add alt text in the Media Library. SVG is preferred.', 'ltt-dive-in' ),
							'required'      => 1,
							'return_format' => 'id',
							'preview_size'  => 'medium',
							'library'       => 'all',
						),
					),
				),
				array(
					'key'   => 'field_ltt_dive_in_footer_social_tab',
					'label' => __( 'Social links', 'ltt-dive-in' ),
					'name'  => '',
					'type'  => 'tab',
				),
				array(
					'key'         => 'field_ltt_dive_in_footer_facebook_url',
					'label'       => __( 'Facebook URL', 'ltt-dive-in' ),
					'name'        => 'ltt_dive_in_footer_facebook_url',
					'type'        => 'url',
					'placeholder' => 'https://www.facebook.com/',
				),
				array(
					'key'         => 'field_ltt_dive_in_footer_instagram_url',
					'label'       => __( 'Instagram URL', 'ltt-dive-in' ),
					'name'        => 'ltt_dive_in_footer_instagram_url',
					'type'        => 'url',
					'placeholder' => 'https://www.instagram.com/',
				),
				array(
					'key'         => 'field_ltt_dive_in_footer_x_url',
					'label'       => __( 'X URL', 'ltt-dive-in' ),
					'name'        => 'ltt_dive_in_footer_x_url',
					'type'        => 'url',
					'placeholder' => 'https://x.com/',
				),
				array(
					'key'         => 'field_ltt_dive_in_footer_linkedin_url',
					'label'       => __( 'LinkedIn URL', 'ltt-dive-in' ),
					'name'        => 'ltt_dive_in_footer_linkedin_url',
					'type'        => 'url',
					'placeholder' => 'https://www.linkedin.com/',
				),
				array(
					'key'         => 'field_ltt_dive_in_footer_youtube_url',
					'label'       => __( 'YouTube URL', 'ltt-dive-in' ),
					'name'        => 'ltt_dive_in_footer_youtube_url',
					'type'        => 'url',
					'placeholder' => 'https://www.youtube.com/',
				),
				array(
					'key'         => 'field_ltt_dive_in_footer_pinterest_url',
					'label'       => __( 'Pinterest URL', 'ltt-dive-in' ),
					'name'        => 'ltt_dive_in_footer_pinterest_url',
					'type'        => 'url',
					'placeholder' => 'https://www.pinterest.com/',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'options_page',
						'operator' => '==',
						'value'    => 'ltt-dive-in-footer-settings',
					),
				),
			),
			'position' => 'normal',
			'style'    => 'default',
			'active'   => true,
		)
	);
}
add_action( 'acf/init', 'ltt_dive_in_register_footer_settings' );

/**
 * Get an optional ACF footer value without requiring ACF at runtime.
 *
 * @param string $field_name ACF field name.
 * @param mixed  $default    Value returned when the field is empty or unavailable.
 * @return mixed
 */
function ltt_dive_in_get_footer_option( $field_name, $default = '' ) {
	if ( ! function_exists( 'get_field' ) ) {
		return $default;
	}

	$value = get_field( $field_name, 'option' );

	return empty( $value ) ? $default : $value;
}

/**
 * Get configured footer logos grouped by their visual column.
 *
 * Empty and invalid image selections are omitted so partially configured columns
 * remain valid and no theme-owned logo is used as an implicit fallback.
 *
 * @return array{brand: array, columns: array}
 */
function ltt_dive_in_get_footer_logos() {
	$brand_id      = absint( ltt_dive_in_get_footer_option( 'ltt_dive_in_footer_brand_logo' ) );
	$column_fields = array(
		'left'  => 'ltt_dive_in_footer_partner_left_logos',
		'right' => 'ltt_dive_in_footer_partner_right_logos',
	);
	$columns       = array();

	foreach ( $column_fields as $column_name => $field_name ) {
		$rows                    = ltt_dive_in_get_footer_option( $field_name, array() );
		$columns[ $column_name ] = array();

		if ( ! is_array( $rows ) ) {
			continue;
		}

		foreach ( $rows as $row ) {
			$attachment_id = is_array( $row ) && isset( $row['logo'] ) ? absint( $row['logo'] ) : 0;

			if ( ! $attachment_id || ! wp_attachment_is_image( $attachment_id ) ) {
				continue;
			}

			$columns[ $column_name ][] = array(
				'attachment_id' => $attachment_id,
				'class'         => 'site-footer__partner-logo',
			);
		}
	}

	return array(
		'brand'   => $brand_id && wp_attachment_is_image( $brand_id ) ? array(
			'attachment_id' => $brand_id,
			'class'         => 'site-footer__brand-logo',
		) : array(),
		'columns' => $columns,
	);
}

/**
 * Get configured social profile links for the footer.
 *
 * @return array[]
 */
function ltt_dive_in_get_footer_social_links() {
	$networks = array(
		'facebook'  => __( 'Facebook', 'ltt-dive-in' ),
		'instagram' => __( 'Instagram', 'ltt-dive-in' ),
		'x'         => __( 'X', 'ltt-dive-in' ),
		'linkedin'  => __( 'LinkedIn', 'ltt-dive-in' ),
		'youtube'   => __( 'YouTube', 'ltt-dive-in' ),
		'pinterest' => __( 'Pinterest', 'ltt-dive-in' ),
	);
	$links    = array();

	foreach ( $networks as $slug => $label ) {
		$url = ltt_dive_in_get_footer_option( 'ltt_dive_in_footer_' . $slug . '_url' );

		if ( ! $url ) {
			continue;
		}

		$links[] = array(
			'label' => $label,
			'slug'  => $slug,
			'url'   => $url,
		);
	}

	return $links;
}

/**
 * Get the escaped newsletter disclaimer with its Privacy Policy link.
 *
 * Editors mark the link position with `{privacy_policy}`. Disclaimers saved
 * before the placeholder existed link their first literal "Privacy Policy"
 * instead. The link comes from the core privacy policy setting and falls back
 * to plain text when no published privacy page is configured.
 *
 * @return string Escaped HTML.
 */
function ltt_dive_in_get_footer_newsletter_disclaimer() {
	$placeholder = '{privacy_policy}';
	$label       = __( 'Privacy Policy', 'ltt-dive-in' );
	$disclaimer  = (string) ltt_dive_in_get_footer_option(
		'ltt_dive_in_footer_newsletter_disclaimer',
		/* translators: {privacy_policy} is replaced by a link to the privacy policy page. Keep it unchanged. */
		__( 'By subscribing you agree to our {privacy_policy} and consent to receive updates from Lake Tahoe Travel.', 'ltt-dive-in' )
	);

	if ( false === strpos( $disclaimer, $placeholder ) ) {
		$position = strpos( $disclaimer, $label );

		if ( false === $position ) {
			return esc_html( $disclaimer );
		}

		$disclaimer = substr_replace( $disclaimer, $placeholder, $position, strlen( $label ) );
	}

	$link  = get_the_privacy_policy_link();
	$parts = explode( $placeholder, $disclaimer, 2 );

	return esc_html( $parts[0] ) . ( $link ? $link : esc_html( $label ) ) . esc_html( str_replace( $placeholder, '', $parts[1] ) );
}

/**
 * Render the configured production newsletter form.
 *
 * Gravity Forms is preferred when a valid form is selected. The existing
 * widget area and integration hook remain as fallbacks for other providers.
 *
 * @return string
 */
function ltt_dive_in_get_footer_newsletter_form() {
	$form_id      = absint( ltt_dive_in_get_footer_option( 'ltt_dive_in_footer_newsletter_form_id', 1 ) );
	$gravity_form = $form_id && class_exists( 'GFAPI' ) ? GFAPI::get_form( $form_id ) : false;

	ob_start();

	if ( function_exists( 'gravity_form' ) && is_array( $gravity_form ) && ! empty( $gravity_form['is_active'] ) ) {
		gravity_form( $form_id, false, false, false, null, true, 0, true );
	} elseif ( is_active_sidebar( 'footer-1' ) ) {
		dynamic_sidebar( 'footer-1' );
	} else {
		/**
		 * Render a production newsletter form when Gravity Forms and the footer
		 * form widget are unavailable.
		 *
		 * Integrations should output a complete, accessible form with a real action.
		 */
		do_action( 'ltt_dive_in_footer_newsletter_form' );
	}

	return trim( ob_get_clean() );
}
