<?php
/**
 * Morki Theme Core Functions & Script Enqueues
 *
 * @package Morki_Theme
 */

if ( ! function_exists( 'morki_setup' ) ) :
  /**
   * Sets up theme defaults and registers support for various WordPress features.
   */
  function morki_setup() {
    // Add default posts and comments RSS feed links to head.
    add_theme_support( 'automatic-feed-links' );

    // Enable dynamic document title tags in <head>
    add_theme_support( 'title-tag' );

    // Enable support for Post Thumbnails/Featured Images on posts and pages.
    add_theme_support( 'post-thumbnails' );

    // Switch default core markup for search forms, comment forms, etc., to output HTML5.
    add_theme_support( 'html5', array(
      'search-form',
      'comment-form',
      'comment-list',
      'gallery',
      'caption',
      'style',
      'script',
    ) );

    // Add support for core custom logos.
    add_theme_support( 'custom-logo', array(
      'height'      => 40,
      'width'       => 160,
      'flex-width'  => true,
      'flex-height' => true,
    ) );
  }
endif;
add_action( 'after_setup_theme', 'morki_setup' );

/**
 * Enqueue scripts and styles.
 */
function morki_scripts() {
  // 1. Enqueue Tailwind Play CDN Script in the <head> (in_footer = false)
  wp_enqueue_script( 'tailwind-cdn', 'https://cdn.tailwindcss.com', array(), null, false );

  // 2. Add Inline Tailwind configurations utilizing wp_add_inline_script
  $tailwind_config = "
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            navy: {
              DEFAULT: '#1b1b2f',
              soft: '#24243e',
              foreground: '#e2e2e9'
            },
            primary: {
              DEFAULT: '#f35520',
              foreground: '#ffffff'
            },
            secondary: {
              DEFAULT: '#f8f8fb',
              foreground: '#1b1b2f'
            },
            muted: {
              DEFAULT: '#f4f4f6',
              foreground: '#7e7e8c'
            },
            accent: {
              DEFAULT: '#f7f4f0',
              foreground: '#1b1b2f'
            },
            surface: '#fafafb',
            border: '#ececef'
          },
          fontFamily: {
            sans: ['Inter', 'system-ui', 'sans-serif'],
            display: ['Plus Jakarta Sans', 'Inter', 'system-ui', 'sans-serif']
          },
          boxShadow: {
            card: '0 4px 20px -4px rgba(27, 27, 47, 0.08)',
            'card-hover': '0 20px 40px -12px rgba(27, 27, 47, 0.18)',
            glow: '0 8px 30px -8px rgba(243, 85, 32, 0.45)'
          }
        }
      }
    }
  ";
  wp_add_inline_script( 'tailwind-cdn', $tailwind_config );

  // 3. Enqueue Custom Local Stylesheet Rules & Transitions
  wp_enqueue_style( 'morki-custom-style', get_template_directory_uri() . '/css/style.css', array(), '1.0.0' );

  // 4. Enqueue Vanilla JavaScript Store Interactions in the footer (in_footer = true)
  wp_enqueue_script( 'morki-custom-js', get_template_directory_uri() . '/js/main.js', array(), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'morki_scripts' );

/**
 * Load Homepage Theme Customizer panel settings.
 */
require get_template_directory() . '/inc/customizer.php';
