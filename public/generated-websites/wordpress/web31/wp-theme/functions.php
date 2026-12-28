<?php
/**
 * TYPHON SPIDER ONE Walking Excavator Theme Functions
 *
 * @package typhon-spider-one
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme setup.
 */
function typhon_spider_one_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	register_nav_menus(
		array(
			'primary' => __( 'Primary Editorial Topbar', 'typhon-spider-one' ),
		)
	);
}
add_action( 'after_setup_theme', 'typhon_spider_one_setup' );

/**
 * Enqueue fonts, styles, interactive app script, and Ecwid #80100025 cleanUrls config.
 */
function typhon_spider_one_enqueue_assets() {
	wp_enqueue_style(
		'typhon-spider-one-fonts',
		'https://fonts.googleapis.com/css2?family=Manrope:wght@600;700;800&family=Nunito:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'typhon-spider-one-main',
		get_template_directory_uri() . '/assets/styles.css',
		array( 'typhon-spider-one-fonts' ),
		'1.0.0'
	);

	wp_enqueue_script(
		'typhon-spider-one-app',
		get_template_directory_uri() . '/assets/app.js',
		array(),
		'1.0.0',
		true
	);

	$ecwid_clean_urls = 'window.ec = window.ec || {}; window.ec.config = window.ec.config || {}; window.ec.config.storefrontUrls = { cleanUrls: true };';
	wp_add_inline_script( 'typhon-spider-one-app', $ecwid_clean_urls, 'before' );
}
add_action( 'wp_enqueue_scripts', 'typhon_spider_one_enqueue_assets' );
