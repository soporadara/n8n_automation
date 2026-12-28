<?php
/**
 * TYPHON SPIDER ONE Walking Excavator — Theme Functions
 *
 * @package TyphonSpiderOne
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TYPHON_SPIDER_VERSION', '1.0.0' );
define( 'TYPHON_ECWID_STORE_ID', '80100025' );

function typhon_spider_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus(
		array(
			'primary' => __( 'Primary Showroom Navigation', 'typhon-spider-one' ),
		)
	);
}
add_action( 'after_setup_theme', 'typhon_spider_setup' );

function typhon_spider_enqueue_assets() {
	wp_enqueue_style(
		'typhon-spider-fonts',
		'https://fonts.googleapis.com/css2?family=Manrope:wght@600;700;800&family=Nunito:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'typhon-spider-showroom',
		get_template_directory_uri() . '/assets/css/showroom.css',
		array( 'typhon-spider-fonts' ),
		TYPHON_SPIDER_VERSION
	);

	wp_enqueue_script(
		'typhon-spider-showroom-js',
		get_template_directory_uri() . '/assets/js/showroom.js',
		array(),
		TYPHON_SPIDER_VERSION,
		true
	);

	// Configure Ecwid cleanUrls:true before script.js executes
	wp_register_script( 'typhon-ecwid-config', false, array(), TYPHON_SPIDER_VERSION, false );
	wp_enqueue_script( 'typhon-ecwid-config' );
	wp_add_inline_script(
		'typhon-ecwid-config',
		'window.ec = window.ec || {}; window.ec.config = window.ec.config || {}; window.ec.config.storefrontUrls = { cleanUrls: true };'
	);

	wp_enqueue_script(
		'typhon-ecwid-storefront',
		'https://app.ecwid.com/script.js?' . TYPHON_ECWID_STORE_ID . '&data_platform=code',
		array( 'typhon-ecwid-config' ),
		null,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'typhon_spider_enqueue_assets' );

function typhon_spider_script_attrs( $tag, $handle ) {
	if ( 'typhon-ecwid-storefront' === $handle ) {
		return str_replace( ' src=', ' data-cfasync="false" async src=', $tag );
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'typhon_spider_script_attrs', 10, 2 );
