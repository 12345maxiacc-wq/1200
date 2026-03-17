<?php
/**
 * Calculation Tools Nest Functions
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme Setup
 */
function ctn_setup() {
    add_theme_support( 'custom-logo', array(
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    ) );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );

    // ✅ MENU FIX (ADDED)
    register_nav_menus(array(
        'primary' => 'Main Menu'
    ));
}
add_action( 'after_setup_theme', 'ctn_setup' );

/**
 * Register Customizer Panels, Sections, and Settings
 */
function ctn_customize_register( $wp_customize ) {

    // HEADER
    $wp_customize->add_section( 'ctn_header_section', array(
        'title'    => __( 'Header Settings', 'ctn' ),
        'priority' => 20,
    ) );

    $wp_customize->add_setting( 'ctn_site_name', array(
        'default'   => get_bloginfo( 'name' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'ctn_site_name', array(
        'label'    => __( 'Website Name', 'ctn' ),
        'section'  => 'ctn_header_section',
        'type'     => 'text',
    ) );

    $wp_customize->add_setting( 'ctn_tagline', array(
        'default'   => get_bloginfo( 'description' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'ctn_tagline', array(
        'label'    => __( 'Website Tagline', 'ctn' ),
        'section'  => 'ctn_header_section',
        'type'     => 'text',
    ) );

    // HERO SECTION
    $wp_customize->add_section( 'ctn_hero_section', array(
        'title'    => __( 'Hero Section', 'ctn' ),
        'priority' => 30,
    ) );

    $hero_fields = array(
        'ctn_hero_top_text' => 'Top Text',
        'ctn_hero_main_heading' => 'Main Heading',
        'ctn_hero_subheading' => 'Subheading',
        'ctn_hero_description' => 'Description',
    );

    foreach ( $hero_fields as $id => $label ) {
        $wp_customize->add_setting( $id, array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        ) );
        $wp_customize->add_control( $id, array(
            'label' => $label,
            'section' => 'ctn_hero_section',
            'type' => 'text',
        ) );
    }

    for ( $i = 1; $i <= 2; $i++ ) {
        $wp_customize->add_setting( "ctn_hero_btn_{$i}_text", array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
        $wp_customize->add_control( "ctn_hero_btn_{$i}_text", array( 'label' => "Button $i Text", 'section' => 'ctn_hero_section', 'type' => 'text' ) );

        $wp_customize->add_setting( "ctn_hero_btn_{$i}_link", array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
        $wp_customize->add_control( "ctn_hero_btn_{$i}_link", array( 'label' => "Button $i Link", 'section' => 'ctn_hero_section', 'type' => 'text' ) );
    }

    // BLOG SECTION
    $wp_customize->add_section( 'ctn_blog_section', array(
        'title'    => __( 'Homepage Blog Section', 'ctn' ),
        'priority' => 40,
    ) );

    $wp_customize->add_setting( 'ctn_blog_view_all_link', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
    ) );
    $wp_customize->add_control( 'ctn_blog_view_all_link', array(
        'label' => 'View All Blog Button Link',
        'section' => 'ctn_blog_section',
        'type' => 'text',
    ) );

    // TOOLS SECTION
    $wp_customize->add_section( 'ctn_tools_section', array(
        'title'    => __( 'Tools Section', 'ctn' ),
        'priority' => 50,
    ) );

    $wp_customize->add_setting( 'ctn_num_tools', array(
        'default' => 8,
        'sanitize_callback' => 'absint',
    ) );
    $wp_customize->add_control( 'ctn_num_tools', array(
        'label' => 'Number of Tools',
        'section' => 'ctn_tools_section',
        'type' => 'number',
    ) );

    // ADS SECTION
    $wp_customize->add_section( 'ctn_ads_section', array(
        'title'    => __( 'Advertisements', 'ctn' ),
        'priority' => 70,
    ) );

    $ad_locations = array(
        'above_header','below_header','below_hero','below_tools',
        'below_blog','middle_post','end_post','below_sidebar'
    );

    foreach ( $ad_locations as $id ) {
        $wp_customize->add_setting( "ctn_ad_$id", array(
            'default' => '',
            'sanitize_callback' => 'wp_kses_post',
        ) );
        $wp_customize->add_control( "ctn_ad_$id", array(
            'label'   => ucfirst(str_replace('_',' ', $id)) . ' Ad',
            'section' => 'ctn_ads_section',
            'type'    => 'textarea',
        ) );
    }
}
add_action( 'customize_register', 'ctn_customize_register' );

/**
 * Enqueue Scripts
 */
function ctn_enqueue_scripts() {

    $template_dir = untrailingslashit( get_template_directory() );
    $template_uri = untrailingslashit( get_template_directory_uri() );

    $js_files = glob($template_dir . '/dist/assets/*.js');
    $css_files = glob($template_dir . '/dist/assets/*.css');

    if (!empty($js_files)) {
        $js_file = basename($js_files[0]);
        wp_enqueue_script('ctn-react-app', $template_uri . '/dist/assets/' . $js_file, array(), null, true);
    }

    if (!empty($css_files)) {
        $css_file = basename($css_files[0]);
        wp_enqueue_style('ctn-react-style', $template_uri . '/dist/assets/' . $css_file, array(), null);
    }

    $custom_logo_id = get_theme_mod( 'custom_logo' );
    $logo_url = '';
    if ( $custom_logo_id ) {
        $logo = wp_get_attachment_image_src( $custom_logo_id, 'full' );
        $logo_url = $logo[0];
    }

    wp_localize_script( 'ctn-react-app', 'calculationToolsNestSettings', array(
        'siteName' => get_theme_mod( 'ctn_site_name', get_bloginfo('name') ),
        'tagline'  => get_theme_mod( 'ctn_tagline', get_bloginfo('description') ),
        'headerLogo' => $logo_url,
        'adEndPost' => get_theme_mod( 'ctn_ad_end_post', '' ),
    ));
}
add_action( 'wp_enqueue_scripts', 'ctn_enqueue_scripts' );

/**
 * Script type module fix
 */
add_filter('script_loader_tag', function($tag, $handle, $src) {
    if ('ctn-react-app' !== $handle) return $tag;
    return '<script type="module" src="' . esc_url($src) . '"></script>';
}, 10, 3);