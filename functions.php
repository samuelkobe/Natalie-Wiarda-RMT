<?php
/**
 * Blocksy Child Theme - Natalie Wiarda RMT
 * Adds SEO Schema (JSON-LD) via Customizer settings.
 */

/**
 * Copy parent Blocksy theme mods to child theme on first activation.
 * This preserves the header/footer builder, colors, typography, etc.
 */
function nw_copy_parent_theme_mods() {
	// Only run once — skip if we've already migrated.
	if ( get_option( 'nw_parent_mods_copied' ) ) {
		return;
	}

	$parent_mods = get_option( 'theme_mods_blocksy' );

	if ( $parent_mods && is_array( $parent_mods ) ) {
		$child_slug  = get_option( 'stylesheet' );
		$child_mods  = get_option( "theme_mods_{$child_slug}" );

		// Merge: parent mods as base, child mods (if any) on top.
		if ( $child_mods && is_array( $child_mods ) ) {
			$merged = array_merge( $parent_mods, $child_mods );
		} else {
			$merged = $parent_mods;
		}

		update_option( "theme_mods_{$child_slug}", $merged );
	}

	update_option( 'nw_parent_mods_copied', true );
}
add_action( 'after_setup_theme', 'nw_copy_parent_theme_mods' );

/**
 * Sanitize price range select field.
 */
function nw_sanitize_price_range( $input ) {
	$valid = array( '$', '$$', '$$$', '$$$$' );
	return in_array( $input, $valid, true ) ? $input : '$$';
}

/**
 * Register Customizer panel, section, and settings for SEO Schema.
 */
function nw_schema_customizer( $wp_customize ) {

	// Panel.
	$wp_customize->add_panel( 'nw_seo_schema', array(
		'title'    => __( 'SEO Schema', 'blocksy-child' ),
		'priority' => 200,
	) );

	// Section.
	$wp_customize->add_section( 'nw_schema_business_info', array(
		'title' => __( 'Business Information', 'blocksy-child' ),
		'panel' => 'nw_seo_schema',
	) );

	// --- Settings & Controls ---

	// Business Name.
	$wp_customize->add_setting( 'nw_business_name', array(
		'default'           => 'Natalie Wiarda, RMT',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'nw_business_name', array(
		'label'   => __( 'Business Name', 'blocksy-child' ),
		'section' => 'nw_schema_business_info',
		'type'    => 'text',
	) );

	// Street Address.
	$wp_customize->add_setting( 'nw_street', array(
		'default'           => '10-2495 Commercial Drive',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'nw_street', array(
		'label'   => __( 'Street Address', 'blocksy-child' ),
		'section' => 'nw_schema_business_info',
		'type'    => 'text',
	) );

	// City.
	$wp_customize->add_setting( 'nw_city', array(
		'default'           => 'Vancouver',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'nw_city', array(
		'label'   => __( 'City', 'blocksy-child' ),
		'section' => 'nw_schema_business_info',
		'type'    => 'text',
	) );

	// Province / State.
	$wp_customize->add_setting( 'nw_province', array(
		'default'           => 'BC',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'nw_province', array(
		'label'   => __( 'Province / State', 'blocksy-child' ),
		'section' => 'nw_schema_business_info',
		'type'    => 'text',
	) );

	// Postal Code.
	$wp_customize->add_setting( 'nw_postal_code', array(
		'default'           => 'V5N 1B8',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'nw_postal_code', array(
		'label'   => __( 'Postal Code', 'blocksy-child' ),
		'section' => 'nw_schema_business_info',
		'type'    => 'text',
	) );

	// Country.
	$wp_customize->add_setting( 'nw_country', array(
		'default'           => 'CA',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'nw_country', array(
		'label'   => __( 'Country', 'blocksy-child' ),
		'section' => 'nw_schema_business_info',
		'type'    => 'text',
	) );

	// Phone.
	$wp_customize->add_setting( 'nw_phone', array(
		'default'           => '(604) XXX-XXXX',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'nw_phone', array(
		'label'       => __( 'Phone Number', 'blocksy-child' ),
		'section'     => 'nw_schema_business_info',
		'type'        => 'text',
		'description' => __( 'Update this with the real phone number.', 'blocksy-child' ),
	) );

	// Website URL.
	$wp_customize->add_setting( 'nw_website_url', array(
		'default'           => 'https://eastvancouvermassagetherapy.ca',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( 'nw_website_url', array(
		'label'   => __( 'Website URL', 'blocksy-child' ),
		'section' => 'nw_schema_business_info',
		'type'    => 'url',
	) );

	// Price Range.
	$wp_customize->add_setting( 'nw_price_range', array(
		'default'           => '$$',
		'sanitize_callback' => 'nw_sanitize_price_range',
	) );
	$wp_customize->add_control( 'nw_price_range', array(
		'label'   => __( 'Price Range', 'blocksy-child' ),
		'section' => 'nw_schema_business_info',
		'type'    => 'select',
		'choices' => array(
			'$'    => '$',
			'$$'   => '$$',
			'$$$'  => '$$$',
			'$$$$' => '$$$$',
		),
	) );

	// Business Image.
	$wp_customize->add_setting( 'nw_business_image', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'nw_business_image', array(
		'label'       => __( 'Business Image', 'blocksy-child' ),
		'section'     => 'nw_schema_business_info',
		'description' => __( 'Used in schema markup for Google rich results.', 'blocksy-child' ),
	) ) );
}
add_action( 'customize_register', 'nw_schema_customizer' );

/**
 * Output LocalBusiness + MassageTherapist JSON-LD on the homepage.
 */
function nw_homepage_schema_jsonld() {
	if ( ! is_front_page() && ! is_home() ) {
		return;
	}

	$business_name = get_theme_mod( 'nw_business_name', 'Natalie Wiarda, RMT' );
	$street        = get_theme_mod( 'nw_street', '10-2495 Commercial Drive' );
	$city          = get_theme_mod( 'nw_city', 'Vancouver' );
	$province      = get_theme_mod( 'nw_province', 'BC' );
	$postal_code   = get_theme_mod( 'nw_postal_code', 'V5N 1B8' );
	$country       = get_theme_mod( 'nw_country', 'CA' );
	$phone         = get_theme_mod( 'nw_phone', '(604) XXX-XXXX' );
	$website_url   = get_theme_mod( 'nw_website_url', 'https://eastvancouvermassagetherapy.ca' );
	$price_range   = get_theme_mod( 'nw_price_range', '$$' );

	$image = get_theme_mod( 'nw_business_image', '' );

	$schema = array(
		'@context'    => 'https://schema.org',
		'@type'       => array( 'LocalBusiness', 'MassageTherapist' ),
		'@id'         => esc_url( $website_url ) . '#local-business',
		'name'        => $business_name,
		'url'         => esc_url( $website_url ),
		'telephone'   => $phone,
		'priceRange'  => $price_range,
		'address'     => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => $street,
			'addressLocality' => $city,
			'addressRegion'   => $province,
			'postalCode'      => $postal_code,
			'addressCountry'  => $country,
		),
		'openingHoursSpecification' => array(
			array(
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => 'Saturday',
				'opens'     => '09:00',
				'closes'    => '17:00',
			),
		),
		'knowsAbout'  => array(
			'Registered Massage Therapy',
			'Chronic Pain Treatment',
			'TMJ Treatment',
			'Tech Neck Treatment',
		),
		'areaServed'  => array(
			array(
				'@type' => 'Place',
				'name'  => 'East Vancouver',
			),
			array(
				'@type' => 'Place',
				'name'  => 'Commercial Drive, Vancouver',
			),
		),
	);

	if ( $image ) {
		$schema['image'] = esc_url( $image );
	}

	echo '<script type="application/ld+json">' . "\n";
	echo wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT );
	echo "\n" . '</script>' . "\n";
}
add_action( 'wp_head', 'nw_homepage_schema_jsonld' );

/**
 * Output Service + HealthAndBeautyBusiness JSON-LD on single Treatment posts.
 */
function nw_treatment_schema_jsonld() {
	if ( ! is_singular( 'treatment' ) ) {
		return;
	}

	$business_name = get_theme_mod( 'nw_business_name', 'Natalie Wiarda, RMT' );
	$phone         = get_theme_mod( 'nw_phone', '(604) XXX-XXXX' );
	$website_url   = get_theme_mod( 'nw_website_url', 'https://eastvancouvermassagetherapy.ca' );
	$street        = get_theme_mod( 'nw_street', '10-2495 Commercial Drive' );
	$city          = get_theme_mod( 'nw_city', 'Vancouver' );
	$province      = get_theme_mod( 'nw_province', 'BC' );
	$postal_code   = get_theme_mod( 'nw_postal_code', 'V5N 1B8' );
	$country       = get_theme_mod( 'nw_country', 'CA' );
	$image         = get_theme_mod( 'nw_business_image', '' );

	$schema = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'Service',
		'name'        => get_the_title(),
		'description' => get_the_excerpt(),
		'url'         => get_permalink(),
		'provider'    => array(
			'@type'     => 'MassageTherapist',
			'name'      => $business_name,
			'url'       => esc_url( $website_url ),
			'telephone' => $phone,
			'address'   => array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => $street,
				'addressLocality' => $city,
				'addressRegion'   => $province,
				'postalCode'      => $postal_code,
				'addressCountry'  => $country,
			),
		),
	);

	if ( $image ) {
		$schema['image'] = esc_url( $image );
	}

	if ( has_post_thumbnail() ) {
		$schema['image'] = get_the_post_thumbnail_url( null, 'full' );
	}

	echo '<script type="application/ld+json">' . "\n";
	echo wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT );
	echo "\n" . '</script>' . "\n";
}
add_action( 'wp_head', 'nw_treatment_schema_jsonld' );

add_filter( 'wpcf7_autop_or_not', '__return_false' );
