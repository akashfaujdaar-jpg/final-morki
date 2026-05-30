<?php
/**
 * Morki Theme Customizer Controls
 * Registers settings, sections, panels and controls to customize homepage copy dynamically.
 *
 * @package Morki_Theme
 */

function morki_customize_register( $wp_customize ) {

  // --- 1. Master Homepage Panel ---
  $wp_customize->add_panel( 'morki_homepage_panel', array(
    'title'       => __( 'Morki Homepage Options', 'morki-theme' ),
    'description' => __( 'Configure layout, copy text, images, and contact links for the front landing page.', 'morki-theme' ),
    'priority'    => 30,
  ));

  // --- Helper: Sanitizers ---
  function morki_sanitize_text( $input ) {
    return sanitize_text_field( $input );
  }
  function morki_sanitize_url( $input ) {
    return esc_url_raw( $input );
  }
  function morki_sanitize_email( $input ) {
    return sanitize_email( $input );
  }

  // =========================================================================
  // SECTION A: HEADER & CONTACT INFO
  // =========================================================================
  $wp_customize->add_section( 'morki_contact_section', array(
    'title'       => __( 'Header & Contact Details', 'morki-theme' ),
    'description'=> __( 'Manage topbar banners, store phones, emails, and address locations.', 'morki-theme' ),
    'panel'       => 'morki_homepage_panel',
  ));

  // 1. Phone number
  $wp_customize->add_setting( 'contact_phone', array(
    'default'           => '+91 12345 67890',
    'sanitize_callback' => 'morki_sanitize_text',
    'transport'         => 'refresh',
  ));
  $wp_customize->add_control( 'contact_phone', array(
    'label'    => __( 'Store Phone Number', 'morki-theme' ),
    'section'  => 'morki_contact_section',
    'type'     => 'text',
  ));

  // 2. Email Address
  $wp_customize->add_setting( 'contact_email', array(
    'default'           => 'support@morki.in',
    'sanitize_callback' => 'morki_sanitize_email',
    'transport'         => 'refresh',
  ));
  $wp_customize->add_control( 'contact_email', array(
    'label'    => __( 'Support Email Address', 'morki-theme' ),
    'section'  => 'morki_contact_section',
    'type'     => 'email',
  ));

  // 3. Physical Address
  $wp_customize->add_setting( 'contact_address', array(
    'default'           => 'Bengaluru, Karnataka, India',
    'sanitize_callback' => 'morki_sanitize_text',
    'transport'         => 'refresh',
  ));
  $wp_customize->add_control( 'contact_address', array(
    'label'    => __( 'Physical Location Address', 'morki-theme' ),
    'section'  => 'morki_contact_section',
    'type'     => 'text',
  ));

  // 4. Free Shipping Alert Banner
  $wp_customize->add_setting( 'shipping_alert', array(
    'default'           => 'Free shipping on orders over ₹999',
    'sanitize_callback' => 'morki_sanitize_text',
    'transport'         => 'refresh',
  ));
  $wp_customize->add_control( 'shipping_alert', array(
    'label'    => __( 'Shipping Alert Text Banner', 'morki-theme' ),
    'section'  => 'morki_contact_section',
    'type'     => 'text',
  ));


  // =========================================================================
  // SECTION B: HERO BANNER SETTINGS
  // =========================================================================
  $wp_customize->add_section( 'morki_hero_section', array(
    'title'       => __( 'Hero Banner Settings', 'morki-theme' ),
    'description'=> __( 'Customize titles, tags, custom buttons, and the hero backdrop image.', 'morki-theme' ),
    'panel'       => 'morki_homepage_panel',
  ));

  // 1. Hero Badge text
  $wp_customize->add_setting( 'hero_badge', array(
    'default'           => 'NEW COLLECTION 2026',
    'sanitize_callback' => 'morki_sanitize_text',
    'transport'         => 'refresh',
  ));
  $wp_customize->add_control( 'hero_badge', array(
    'label'    => __( 'Hero Section Tagline Badge', 'morki-theme' ),
    'section'  => 'morki_hero_section',
    'type'     => 'text',
  ));

  // 2. Hero Headline
  $wp_customize->add_setting( 'hero_title', array(
    'default'           => 'Unleashing Potential in Electronics Innovation',
    'sanitize_callback' => 'morki_sanitize_text',
    'transport'         => 'refresh',
  ));
  $wp_customize->add_control( 'hero_title', array(
    'label'    => __( 'Hero Banner Heading Title', 'morki-theme' ),
    'section'  => 'morki_hero_section',
    'type'     => 'textarea',
  ));

  // 3. Hero Description Subtitle
  $wp_customize->add_setting( 'hero_subtitle', array(
    'default'           => 'From dev boards to drone parts — discover thousands of genuine components for makers, engineers and innovators.',
    'sanitize_callback' => 'morki_sanitize_text',
    'transport'         => 'refresh',
  ));
  $wp_customize->add_control( 'hero_subtitle', array(
    'label'    => __( 'Hero Paragraph Subtitle', 'morki-theme' ),
    'section'  => 'morki_hero_section',
    'type'     => 'textarea',
  ));

  // 4. Hero Primary Button Label
  $wp_customize->add_setting( 'hero_btn_text', array(
    'default'           => 'Shop Now',
    'sanitize_callback' => 'morki_sanitize_text',
    'transport'         => 'refresh',
  ));
  $wp_customize->add_control( 'hero_btn_text', array(
    'label'    => __( 'Primary Button Title', 'morki-theme' ),
    'section'  => 'morki_hero_section',
    'type'     => 'text',
  ));

  // 5. Hero Primary Button Link
  $wp_customize->add_setting( 'hero_btn_url', array(
    'default'           => '#',
    'sanitize_callback' => 'morki_sanitize_text',
    'transport'         => 'refresh',
  ));
  $wp_customize->add_control( 'hero_btn_url', array(
    'label'    => __( 'Primary Button Target Link', 'morki-theme' ),
    'section'  => 'morki_hero_section',
    'type'     => 'text',
  ));

  // 6. Hero Secondary Button Label
  $wp_customize->add_setting( 'hero_sec_btn_text', array(
    'default'           => 'Explore Categories',
    'sanitize_callback' => 'morki_sanitize_text',
    'transport'         => 'refresh',
  ));
  $wp_customize->add_control( 'hero_sec_btn_text', array(
    'label'    => __( 'Secondary Button Title', 'morki-theme' ),
    'section'  => 'morki_hero_section',
    'type'     => 'text',
  ));

  // 7. Hero Secondary Button Link
  $wp_customize->add_setting( 'hero_sec_btn_url', array(
    'default'           => '#',
    'sanitize_callback' => 'morki_sanitize_text',
    'transport'         => 'refresh',
  ));
  $wp_customize->add_control( 'hero_sec_btn_url', array(
    'label'    => __( 'Secondary Button Target Link', 'morki-theme' ),
    'section'  => 'morki_hero_section',
    'type'     => 'text',
  ));

  // 8. Hero Background Image Upload
  $wp_customize->add_setting( 'hero_bg_image', array(
    'default'           => '',
    'sanitize_callback' => 'morki_sanitize_url',
    'transport'         => 'refresh',
  ));
  $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'hero_bg_image', array(
    'label'    => __( 'Hero Backdrop Custom Image', 'morki-theme' ),
    'section'  => 'morki_hero_section',
  )));


  // =========================================================================
  // SECTION C: MEGA PROMO BANNER SETTINGS
  // =========================================================================
  $wp_customize->add_section( 'morki_promo_section', array(
    'title'       => __( 'Promo Banner Settings', 'morki-theme' ),
    'description'=> __( 'Manage promotional taglines, discount coupon codes, and action buttons.', 'morki-theme' ),
    'panel'       => 'morki_homepage_panel',
  ));

  // 1. Promo Badge
  $wp_customize->add_setting( 'promo_badge', array(
    'default'           => 'MEGA SALE',
    'sanitize_callback' => 'morki_sanitize_text',
    'transport'         => 'refresh',
  ));
  $wp_customize->add_control( 'promo_badge', array(
    'label'    => __( 'Promo Tagline Badge', 'morki-theme' ),
    'section'  => 'morki_promo_section',
    'type'     => 'text',
  ));

  // 2. Promo Title
  $wp_customize->add_setting( 'promo_title', array(
    'default'           => 'Up to 50% OFF on Robotics Kits & Components',
    'sanitize_callback' => 'morki_sanitize_text',
    'transport'         => 'refresh',
  ));
  $wp_customize->add_control( 'promo_title', array(
    'label'    => __( 'Promo Heading Title', 'morki-theme' ),
    'section'  => 'morki_promo_section',
    'type'     => 'textarea',
  ));

  // 3. Coupon code
  $wp_customize->add_setting( 'promo_coupon', array(
    'default'           => 'MORKI50',
    'sanitize_callback' => 'morki_sanitize_text',
    'transport'         => 'refresh',
  ));
  $wp_customize->add_control( 'promo_coupon', array(
    'label'    => __( 'Discount Coupon Code', 'morki-theme' ),
    'section'  => 'morki_promo_section',
    'type'     => 'text',
  ));

  // 4. Promo URL
  $wp_customize->add_setting( 'promo_btn_url', array(
    'default'           => '#',
    'sanitize_callback' => 'morki_sanitize_text',
    'transport'         => 'refresh',
  ));
  $wp_customize->add_control( 'promo_btn_url', array(
    'label'    => __( 'Promo Button Action Link', 'morki-theme' ),
    'section'  => 'morki_promo_section',
    'type'     => 'text',
  ));

  // 5. Promo Background Image Upload
  $wp_customize->add_setting( 'promo_bg_image', array(
    'default'           => '',
    'sanitize_callback' => 'morki_sanitize_url',
    'transport'         => 'refresh',
  ));
  $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'promo_bg_image', array(
    'label'    => __( 'Promo Section Custom Image', 'morki-theme' ),
    'section'  => 'morki_promo_section',
  )));


  // =========================================================================
  // SECTION D: FOOTER & SOCIAL CONNECTS
  // =========================================================================
  $wp_customize->add_section( 'morki_footer_section', array(
    'title'       => __( 'Footer & Socials Settings', 'morki-theme' ),
    'description'=> __( 'Customize footer about content, copy write texts, and social connections links.', 'morki-theme' ),
    'panel'       => 'morki_homepage_panel',
  ));

  // 1. Footer about company description
  $wp_customize->add_setting( 'footer_about', array(
    'default'           => "India's trusted destination for electronics components, robotics kits, and maker supplies. Quality you can build on.",
    'sanitize_callback' => 'morki_sanitize_text',
    'transport'         => 'refresh',
  ));
  $wp_customize->add_control( 'footer_about', array(
    'label'    => __( 'Footer About Description', 'morki-theme' ),
    'section'  => 'morki_footer_section',
    'type'     => 'textarea',
  ));

  // 2. Facebook Profile Link
  $wp_customize->add_setting( 'social_facebook', array(
    'default'           => '#',
    'sanitize_callback' => 'morki_sanitize_text',
    'transport'         => 'refresh',
  ));
  $wp_customize->add_control( 'social_facebook', array(
    'label'    => __( 'Facebook Profile Link', 'morki-theme' ),
    'section'  => 'morki_footer_section',
    'type'     => 'text',
  ));

  // 3. Twitter Profile Link
  $wp_customize->add_setting( 'social_twitter', array(
    'default'           => '#',
    'sanitize_callback' => 'morki_sanitize_text',
    'transport'         => 'refresh',
  ));
  $wp_customize->add_control( 'social_twitter', array(
    'label'    => __( 'Twitter/X Profile Link', 'morki-theme' ),
    'section'  => 'morki_footer_section',
    'type'     => 'text',
  ));

  // 4. Instagram Profile Link
  $wp_customize->add_setting( 'social_instagram', array(
    'default'           => '#',
    'sanitize_callback' => 'morki_sanitize_text',
    'transport'         => 'refresh',
  ));
  $wp_customize->add_control( 'social_instagram', array(
    'label'    => __( 'Instagram Profile Link', 'morki-theme' ),
    'section'  => 'morki_footer_section',
    'type'     => 'text',
  ));

  // 5. YouTube Profile Link
  $wp_customize->add_setting( 'social_youtube', array(
    'default'           => '#',
    'sanitize_callback' => 'morki_sanitize_text',
    'transport'         => 'refresh',
  ));
  $wp_customize->add_control( 'social_youtube', array(
    'label'    => __( 'YouTube Channel Link', 'morki-theme' ),
    'section'  => 'morki_footer_section',
    'type'     => 'text',
  ));

  // 6. LinkedIn Profile Link
  $wp_customize->add_setting( 'social_linkedin', array(
    'default'           => '#',
    'sanitize_callback' => 'morki_sanitize_text',
    'transport'         => 'refresh',
  ));
  $wp_customize->add_control( 'social_linkedin', array(
    'label'    => __( 'LinkedIn Company Link', 'morki-theme' ),
    'section'  => 'morki_footer_section',
    'type'     => 'text',
  ));

  // 7. Footer copyright info
  $wp_customize->add_setting( 'footer_copyright', array(
    'default'           => '© 2026 Morki Electronics. All rights reserved.',
    'sanitize_callback' => 'morki_sanitize_text',
    'transport'         => 'refresh',
  ));
  $wp_customize->add_control( 'footer_copyright', array(
    'label'    => __( 'Copyright Text Footer', 'morki-theme' ),
    'section'  => 'morki_footer_section',
    'type'     => 'text',
  ));
}
add_action( 'customize_register', 'morki_customize_register' );
