<?php
/**
 * Theme Customizer
 *
 * @package Terrabyt
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Add customizer settings
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function terrabyt_customize_register( $wp_customize ) {

    // ========================================
    // General Settings Panel
    // ========================================
    $wp_customize->add_panel( 'terrabyt_general_panel', array(
        'title'    => __( 'Terrabyt Settings', 'terrabyt' ),
        'priority' => 30,
    ) );

    // ----------------------------------------
    // Header Settings Section
    // ----------------------------------------
    $wp_customize->add_section( 'terrabyt_header_section', array(
        'title'    => __( 'Header Settings', 'terrabyt' ),
        'panel'    => 'terrabyt_general_panel',
        'priority' => 10,
    ) );

    // Show Top Bar
    $wp_customize->add_setting( 'terrabyt_show_top_bar', array(
        'default'           => true,
        'sanitize_callback' => 'terrabyt_sanitize_checkbox',
    ) );

    $wp_customize->add_control( 'terrabyt_show_top_bar', array(
        'label'    => __( 'Show Top Bar', 'terrabyt' ),
        'section'  => 'terrabyt_header_section',
        'type'     => 'checkbox',
    ) );

    // Sticky Header
    $wp_customize->add_setting( 'terrabyt_sticky_header', array(
        'default'           => true,
        'sanitize_callback' => 'terrabyt_sanitize_checkbox',
    ) );

    $wp_customize->add_control( 'terrabyt_sticky_header', array(
        'label'    => __( 'Enable Sticky Header', 'terrabyt' ),
        'section'  => 'terrabyt_header_section',
        'type'     => 'checkbox',
    ) );

    // Phone Number
    $wp_customize->add_setting( 'terrabyt_phone', array(
        'default'           => '+971 4 238 0921',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'terrabyt_phone', array(
        'label'   => __( 'Phone Number', 'terrabyt' ),
        'section' => 'terrabyt_header_section',
        'type'    => 'text',
    ) );

    // Email
    $wp_customize->add_setting( 'terrabyt_email', array(
        'default'           => 'sales@terrabyt.com',
        'sanitize_callback' => 'sanitize_email',
    ) );

    $wp_customize->add_control( 'terrabyt_email', array(
        'label'   => __( 'Email Address', 'terrabyt' ),
        'section' => 'terrabyt_header_section',
        'type'    => 'email',
    ) );

    // WhatsApp Number
    $wp_customize->add_setting( 'terrabyt_whatsapp_number', array(
        'default'           => '+97142380921',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'terrabyt_whatsapp_number', array(
        'label'       => __( 'WhatsApp Number', 'terrabyt' ),
        'description' => __( 'Enter with country code (e.g., +97142380921)', 'terrabyt' ),
        'section'     => 'terrabyt_header_section',
        'type'        => 'text',
    ) );

    // Free Shipping Text
    $wp_customize->add_setting( 'terrabyt_free_shipping_text', array(
        'default'           => '*Free Shipping',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'terrabyt_free_shipping_text', array(
        'label'   => __( 'Free Shipping Text', 'terrabyt' ),
        'section' => 'terrabyt_header_section',
        'type'    => 'text',
    ) );

    // ----------------------------------------
    // Shop Settings Section
    // ----------------------------------------
    $wp_customize->add_section( 'terrabyt_shop_section', array(
        'title'    => __( 'Shop Settings', 'terrabyt' ),
        'panel'    => 'terrabyt_general_panel',
        'priority' => 20,
    ) );

    // Products Per Page
    $wp_customize->add_setting( 'terrabyt_products_per_page', array(
        'default'           => 12,
        'sanitize_callback' => 'absint',
    ) );

    $wp_customize->add_control( 'terrabyt_products_per_page', array(
        'label'   => __( 'Products Per Page', 'terrabyt' ),
        'section' => 'terrabyt_shop_section',
        'type'    => 'number',
        'input_attrs' => array(
            'min' => 4,
            'max' => 48,
            'step' => 4,
        ),
    ) );

    // Products Columns
    $wp_customize->add_setting( 'terrabyt_products_columns', array(
        'default'           => 4,
        'sanitize_callback' => 'absint',
    ) );

    $wp_customize->add_control( 'terrabyt_products_columns', array(
        'label'   => __( 'Products Columns', 'terrabyt' ),
        'section' => 'terrabyt_shop_section',
        'type'    => 'select',
        'choices' => array(
            2 => '2',
            3 => '3',
            4 => '4',
            5 => '5',
            6 => '6',
        ),
    ) );

    // Default View
    $wp_customize->add_setting( 'terrabyt_default_view', array(
        'default'           => 'grid',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'terrabyt_default_view', array(
        'label'   => __( 'Default View', 'terrabyt' ),
        'section' => 'terrabyt_shop_section',
        'type'    => 'select',
        'choices' => array(
            'grid' => __( 'Grid', 'terrabyt' ),
            'list' => __( 'List', 'terrabyt' ),
        ),
    ) );

    // Shop Sidebar Position
    $wp_customize->add_setting( 'terrabyt_shop_sidebar_position', array(
        'default'           => 'left',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'terrabyt_shop_sidebar_position', array(
        'label'   => __( 'Shop Sidebar Position', 'terrabyt' ),
        'section' => 'terrabyt_shop_section',
        'type'    => 'select',
        'choices' => array(
            'left'  => __( 'Left', 'terrabyt' ),
            'right' => __( 'Right', 'terrabyt' ),
            'none'  => __( 'No Sidebar', 'terrabyt' ),
        ),
    ) );

    // Show USD Price
    $wp_customize->add_setting( 'terrabyt_show_usd_price', array(
        'default'           => true,
        'sanitize_callback' => 'terrabyt_sanitize_checkbox',
    ) );

    $wp_customize->add_control( 'terrabyt_show_usd_price', array(
        'label'   => __( 'Show USD Equivalent Price', 'terrabyt' ),
        'section' => 'terrabyt_shop_section',
        'type'    => 'checkbox',
    ) );

    // USD Rate
    $wp_customize->add_setting( 'terrabyt_usd_rate', array(
        'default'           => 0.27,
        'sanitize_callback' => 'terrabyt_sanitize_float',
    ) );

    $wp_customize->add_control( 'terrabyt_usd_rate', array(
        'label'       => __( 'USD Conversion Rate', 'terrabyt' ),
        'description' => __( 'Enter the conversion rate from your currency to USD', 'terrabyt' ),
        'section'     => 'terrabyt_shop_section',
        'type'        => 'number',
        'input_attrs' => array(
            'min'  => 0,
            'max'  => 10,
            'step' => 0.01,
        ),
    ) );

    // Show Ex Tax
    $wp_customize->add_setting( 'terrabyt_show_ex_tax', array(
        'default'           => true,
        'sanitize_callback' => 'terrabyt_sanitize_checkbox',
    ) );

    $wp_customize->add_control( 'terrabyt_show_ex_tax', array(
        'label'   => __( 'Show Price Excluding Tax', 'terrabyt' ),
        'section' => 'terrabyt_shop_section',
        'type'    => 'checkbox',
    ) );

    // ----------------------------------------
    // Homepage Settings Section
    // ----------------------------------------
    $wp_customize->add_section( 'terrabyt_homepage_section', array(
        'title'    => __( 'Homepage Settings', 'terrabyt' ),
        'panel'    => 'terrabyt_general_panel',
        'priority' => 30,
    ) );

    // Slider Images (1-5)
    for ( $i = 1; $i <= 5; $i++ ) {
        $wp_customize->add_setting( "terrabyt_slider_image_{$i}", array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ) );

        $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, "terrabyt_slider_image_{$i}", array(
            'label'   => sprintf( __( 'Slider Image %d', 'terrabyt' ), $i ),
            'section' => 'terrabyt_homepage_section',
        ) ) );

        $wp_customize->add_setting( "terrabyt_slider_link_{$i}", array(
            'default'           => '#',
            'sanitize_callback' => 'esc_url_raw',
        ) );

        $wp_customize->add_control( "terrabyt_slider_link_{$i}", array(
            'label'   => sprintf( __( 'Slider %d Link', 'terrabyt' ), $i ),
            'section' => 'terrabyt_homepage_section',
            'type'    => 'url',
        ) );
    }

    // Promo Banners
    for ( $i = 1; $i <= 3; $i++ ) {
        $wp_customize->add_setting( "terrabyt_promo_banner_{$i}", array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ) );

        $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, "terrabyt_promo_banner_{$i}", array(
            'label'   => sprintf( __( 'Promo Banner %d', 'terrabyt' ), $i ),
            'section' => 'terrabyt_homepage_section',
        ) ) );

        $wp_customize->add_setting( "terrabyt_promo_banner_{$i}_link", array(
            'default'           => '#',
            'sanitize_callback' => 'esc_url_raw',
        ) );

        $wp_customize->add_control( "terrabyt_promo_banner_{$i}_link", array(
            'label'   => sprintf( __( 'Promo Banner %d Link', 'terrabyt' ), $i ),
            'section' => 'terrabyt_homepage_section',
            'type'    => 'url',
        ) );
    }

    // ----------------------------------------
    // Footer Settings Section
    // ----------------------------------------
    $wp_customize->add_section( 'terrabyt_footer_section', array(
        'title'    => __( 'Footer Settings', 'terrabyt' ),
        'panel'    => 'terrabyt_general_panel',
        'priority' => 40,
    ) );

    // Footer About Text
    $wp_customize->add_setting( 'terrabyt_footer_about', array(
        'default'           => 'Terrabyt is a leading IT wholesale and retail distribution company based in the UAE.',
        'sanitize_callback' => 'wp_kses_post',
    ) );

    $wp_customize->add_control( 'terrabyt_footer_about', array(
        'label'   => __( 'Footer About Text', 'terrabyt' ),
        'section' => 'terrabyt_footer_section',
        'type'    => 'textarea',
    ) );

    // Copyright Text
    $wp_customize->add_setting( 'terrabyt_copyright_text', array(
        'default'           => '',
        'sanitize_callback' => 'wp_kses_post',
    ) );

    $wp_customize->add_control( 'terrabyt_copyright_text', array(
        'label'       => __( 'Copyright Text', 'terrabyt' ),
        'description' => __( 'Leave empty for default', 'terrabyt' ),
        'section'     => 'terrabyt_footer_section',
        'type'        => 'textarea',
    ) );

    // Popular Searches
    $wp_customize->add_setting( 'terrabyt_popular_searches', array(
        'default'           => 'router, 5g router, access point, poe switch, wifi6, wifi7, ip phone',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'terrabyt_popular_searches', array(
        'label'       => __( 'Popular Searches', 'terrabyt' ),
        'description' => __( 'Comma separated keywords', 'terrabyt' ),
        'section'     => 'terrabyt_footer_section',
        'type'        => 'textarea',
    ) );

    // ----------------------------------------
    // Social Media Section
    // ----------------------------------------
    $wp_customize->add_section( 'terrabyt_social_section', array(
        'title'    => __( 'Social Media', 'terrabyt' ),
        'panel'    => 'terrabyt_general_panel',
        'priority' => 50,
    ) );

    $social_networks = array(
        'facebook'  => __( 'Facebook URL', 'terrabyt' ),
        'twitter'   => __( 'Twitter URL', 'terrabyt' ),
        'instagram' => __( 'Instagram URL', 'terrabyt' ),
        'youtube'   => __( 'YouTube URL', 'terrabyt' ),
        'linkedin'  => __( 'LinkedIn URL', 'terrabyt' ),
        'tiktok'    => __( 'TikTok URL', 'terrabyt' ),
        'pinterest' => __( 'Pinterest URL', 'terrabyt' ),
    );

    foreach ( $social_networks as $network => $label ) {
        $wp_customize->add_setting( "terrabyt_{$network}", array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ) );

        $wp_customize->add_control( "terrabyt_{$network}", array(
            'label'   => $label,
            'section' => 'terrabyt_social_section',
            'type'    => 'url',
        ) );
    }

    // ----------------------------------------
    // App Downloads Section
    // ----------------------------------------
    $wp_customize->add_section( 'terrabyt_apps_section', array(
        'title'    => __( 'App Downloads', 'terrabyt' ),
        'panel'    => 'terrabyt_general_panel',
        'priority' => 60,
    ) );

    $wp_customize->add_setting( 'terrabyt_app_store_link', array(
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
    ) );

    $wp_customize->add_control( 'terrabyt_app_store_link', array(
        'label'   => __( 'App Store Link', 'terrabyt' ),
        'section' => 'terrabyt_apps_section',
        'type'    => 'url',
    ) );

    $wp_customize->add_setting( 'terrabyt_play_store_link', array(
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
    ) );

    $wp_customize->add_control( 'terrabyt_play_store_link', array(
        'label'   => __( 'Google Play Store Link', 'terrabyt' ),
        'section' => 'terrabyt_apps_section',
        'type'    => 'url',
    ) );

    $wp_customize->add_setting( 'terrabyt_app_gallery_link', array(
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
    ) );

    $wp_customize->add_control( 'terrabyt_app_gallery_link', array(
        'label'   => __( 'Huawei AppGallery Link', 'terrabyt' ),
        'section' => 'terrabyt_apps_section',
        'type'    => 'url',
    ) );

    // ----------------------------------------
    // Colors Section
    // ----------------------------------------
    $wp_customize->add_section( 'terrabyt_colors_section', array(
        'title'    => __( 'Theme Colors', 'terrabyt' ),
        'panel'    => 'terrabyt_general_panel',
        'priority' => 70,
    ) );

    $wp_customize->add_setting( 'terrabyt_primary_color', array(
        'default'           => '#1a3a6e',
        'sanitize_callback' => 'sanitize_hex_color',
    ) );

    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'terrabyt_primary_color', array(
        'label'   => __( 'Primary Color', 'terrabyt' ),
        'section' => 'terrabyt_colors_section',
    ) ) );

    $wp_customize->add_setting( 'terrabyt_secondary_color', array(
        'default'           => '#f7941d',
        'sanitize_callback' => 'sanitize_hex_color',
    ) );

    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'terrabyt_secondary_color', array(
        'label'   => __( 'Secondary Color', 'terrabyt' ),
        'section' => 'terrabyt_colors_section',
    ) ) );
}
add_action( 'customize_register', 'terrabyt_customize_register' );

/**
 * Sanitize checkbox
 *
 * @param bool $checked Whether the checkbox is checked.
 * @return bool
 */
function terrabyt_sanitize_checkbox( $checked ) {
    return ( isset( $checked ) && true === $checked ) ? true : false;
}

/**
 * Sanitize float
 *
 * @param float $number Float number.
 * @return float
 */
function terrabyt_sanitize_float( $number ) {
    return floatval( $number );
}

/**
 * Output custom CSS from customizer
 */
function terrabyt_customizer_css() {
    $primary = get_theme_mod( 'terrabyt_primary_color', '#1a3a6e' );
    $secondary = get_theme_mod( 'terrabyt_secondary_color', '#f7941d' );

    $css = '';

    if ( $primary !== '#1a3a6e' ) {
        $css .= ":root { --tb-primary: {$primary}; }";
    }

    if ( $secondary !== '#f7941d' ) {
        $css .= ":root { --tb-secondary: {$secondary}; }";
    }

    if ( ! empty( $css ) ) {
        wp_add_inline_style( 'terrabyt-style', $css );
    }
}
add_action( 'wp_enqueue_scripts', 'terrabyt_customizer_css', 20 );

/**
 * Enqueue customizer preview scripts
 */
function terrabyt_customize_preview_js() {
    wp_enqueue_script( 'terrabyt-customizer', TERRABYT_URI . '/assets/js/customizer.js', array( 'customize-preview' ), TERRABYT_VERSION, true );
}
add_action( 'customize_preview_init', 'terrabyt_customize_preview_js' );
