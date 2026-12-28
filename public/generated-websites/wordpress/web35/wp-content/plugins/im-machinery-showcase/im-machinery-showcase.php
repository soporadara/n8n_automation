<?php
/**
 * Plugin Name: ImpossibleMachinery Front Showcase & Clean Ecwid Bridge (web35)
 * Description: Renders 5-photo front product cards with "See More" jump directly into Ecwid Clean-URL store (#80100025) plus audited history.replaceState clean-url.js (modeled after americanforklift-ecwid-clean-url). Activate manually after staging review.
 * Version: 2.0.0
 * Author: ImpossibleMachinery
 * License: GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'wp_head', function () {
    $store_id = esc_js( get_option( 'ecwid_store_id', '80100025' ) );
    echo "<script>window.ec=window.ec||{};window.ec.config=window.ec.config||{};window.ec.config.storefrontUrls={cleanUrls:true};</script>\n";
    echo '<script data-cfasync="false" src="https://app.ecwid.com/script.js?' . esc_attr( $store_id ) . '&data_platform=code&data_date=2026-02-23" charset="utf-8" async></script>' . "\n";
}, 2 );

add_action( 'wp_enqueue_scripts', function () {
    wp_enqueue_script(
        'im-ecwid-clean-url',
        plugin_dir_url( __FILE__ ) . 'assets/clean-url.js',
        array(),
        '2.0.0',
        true
    );
} );

add_shortcode( 'im_store_embed', function ( $atts ) {
    $a = shortcode_atts( [ 'store_id' => get_option( 'ecwid_store_id', '80100025' ) ], $atts );
    $sid = preg_replace( '/[^0-9]/', '', (string) $a['store_id'] ) ?: '80100025';
    return '<div id="my-store-' . esc_attr( $sid ) . '"></div>'
        . '<script>window.xProductBrowser && xProductBrowser("categoriesPerRow=3","views=grid(20,3) list(60) table(60)","categoryView=grid","searchView=list","id=my-store-' . esc_js( $sid ) . '");</script>';
} );