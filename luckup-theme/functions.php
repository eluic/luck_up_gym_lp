<?php
/**
 * LUCK UP GYM Theme Functions
 *
 * @package LuckUp
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LUCKUP_VERSION', '1.0.0' );
define( 'LUCKUP_DIR', get_template_directory() );
define( 'LUCKUP_URI', get_template_directory_uri() );

/* ------------------------------------------------------------------ */
/*  Theme Setup                                                       */
/* ------------------------------------------------------------------ */
add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'luckup', LUCKUP_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 240,
		'flex-height' => true,
		'flex-width'  => true,
	) );

	register_nav_menus( array(
		'primary'   => __( 'ヘッダーナビゲーション', 'luckup' ),
		'footer'    => __( 'フッターナビゲーション', 'luckup' ),
	) );

	add_image_size( 'hero', 1920, 1080, true );
	add_image_size( 'card', 600, 400, true );
	add_image_size( 'trainer', 480, 600, true );
} );

/* ------------------------------------------------------------------ */
/*  Assets                                                            */
/* ------------------------------------------------------------------ */
add_action( 'wp_enqueue_scripts', function () {
	// Google Fonts — Noto Sans JP + Playfair Display
	wp_enqueue_style( 'luckup-google-fonts',
		'https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@300;400;500;700&family=Playfair+Display:wght@400;600;700&display=swap',
		array(), null
	);

	// Main stylesheet
	wp_enqueue_style( 'luckup-main',
		LUCKUP_URI . '/assets/css/main.css',
		array( 'luckup-google-fonts' ),
		LUCKUP_VERSION
	);

	// Theme stylesheet (required by WP)
	wp_enqueue_style( 'luckup-style',
		get_stylesheet_uri(),
		array( 'luckup-main' ),
		LUCKUP_VERSION
	);

	// Main JS — deferred
	wp_enqueue_script( 'luckup-main',
		LUCKUP_URI . '/assets/js/main.js',
		array(),
		LUCKUP_VERSION,
		array( 'strategy' => 'defer', 'in_footer' => true )
	);

	// トップページのみ: WP標準CSS・VKプラグインCSS を除外
	if ( is_front_page() ) {
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'wp-block-library-theme' );
		wp_dequeue_style( 'global-styles' );
		wp_dequeue_style( 'classic-theme-styles' );
		// VK Blocks / Lightning 旧プラグイン
		wp_dequeue_style( 'vkExUnit_common_style' );
		wp_dequeue_style( 'vk-components-style' );
		wp_dequeue_style( 'vkblocks-bootstrap' );
		wp_dequeue_style( 'vk-blocks-build-css' );
		wp_dequeue_style( 'veu-cta' );
		wp_dequeue_style( 'vk-font-awesome' );
		wp_dequeue_style( 'vk-swiper-style' );
	}
} );

/* ------------------------------------------------------------------ */
/*  Remove unnecessary head tags                                      */
/* ------------------------------------------------------------------ */
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
add_filter( 'emoji_svg_url', '__return_false' );
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

/* ------------------------------------------------------------------ */
/*  Include modules                                                   */
/* ------------------------------------------------------------------ */
require_once LUCKUP_DIR . '/inc/customizer.php';
require_once LUCKUP_DIR . '/inc/structured-data.php';

/* ------------------------------------------------------------------ */
/*  Helper: Get theme mod with fallback                               */
/* ------------------------------------------------------------------ */
function luckup_get( $key, $default = '' ) {
	$value = get_theme_mod( $key, $default );
	return ( '' === $value ) ? $default : $value;
}

/* ------------------------------------------------------------------ */
/*  Helper: Escape & line-break                                       */
/* ------------------------------------------------------------------ */
function luckup_nl2br( $key, $default = '' ) {
	return nl2br( esc_html( luckup_get( $key, $default ) ) );
}

/* ------------------------------------------------------------------ */
/*  WebP upload support                                               */
/* ------------------------------------------------------------------ */
add_filter( 'mime_types', function ( $mimes ) {
	$mimes['webp'] = 'image/webp';
	$mimes['svg']  = 'image/svg+xml';
	return $mimes;
} );

/* ------------------------------------------------------------------ */
/*  Preload critical assets                                           */
/* ------------------------------------------------------------------ */
add_action( 'wp_head', function () {
	if ( is_front_page() ) {
		$hero = luckup_get( 'luckup_hero_image' );
		if ( $hero ) {
			printf(
				'<link rel="preload" as="image" href="%s" fetchpriority="high">' . "\n",
				esc_url( $hero )
			);
		}
	}
}, 1 );

/* ------------------------------------------------------------------ */
/*  Admin: Add theme options page link                                */
/* ------------------------------------------------------------------ */
add_action( 'admin_menu', function () {
	add_theme_page(
		'LUCK UP GYM テーマ設定',
		'テーマ設定',
		'edit_theme_options',
		'customize.php'
	);
} );
