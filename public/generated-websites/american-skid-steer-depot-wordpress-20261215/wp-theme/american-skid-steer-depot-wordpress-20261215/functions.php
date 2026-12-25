<?php
if (! defined('ABSPATH')) exit;

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    register_nav_menus(['primary' => __('Primary Menu', 'american-skid-steer-depot-wordpress-20261215')]);
});

// Enforce Ecwid Clean URLs (Removes #! hashbangs on WordPress)
add_action('wp_head', function () {
    echo "<script>window.ec=window.ec||{};window.ec.config=window.ec.config||{};window.ec.config.storefrontUrls={cleanUrls:true};</script>";
}, 1);