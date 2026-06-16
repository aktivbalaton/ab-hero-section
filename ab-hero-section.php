<?php
/**
 * Plugin Name:  AktívBalaton – Hero Szekció
 * Plugin URI:   https://aktivbalaton.hu
 * Description:  Teljes értékű Hero szekció Elementor widget: háttérkép/szín/videó,
 *               főcím, alcím, CTA gombok, overlay, magasság, igazítás – minden egy widgetben.
 *               Önálló plugin – nem függ sablontól, child theme nem szükséges.
 * Version:      2.1.0
 * Author:       AktívBalaton
 * Author URI:   https://aktivbalaton.hu
 * Text Domain:  ab-hero
 * Requires PHP: 8.0
 * Requires at least: 6.0
 * Elementor tested up to: 3.21
 */

defined('ABSPATH') || exit;

define('AB_HERO_VERSION', '2.1.0');
define('AB_HERO_PATH',    plugin_dir_path(__FILE__));
define('AB_HERO_URL',     plugin_dir_url(__FILE__));

add_action('plugins_loaded', function () {

    if (!did_action('elementor/loaded')) {
        add_action('admin_notices', function () {
            echo '<div class="notice notice-warning"><p>'
               . '<strong>AktívBalaton Hero Szekció:</strong> Az Elementor plugin szükséges a működéshez.'
               . '</p></div>';
        });
        return;
    }

    add_action('elementor/widgets/register', function ($wm) {
        require_once AB_HERO_PATH . 'includes/class-ab-hero-section-widget.php';
        $wm->register(new \AktivBalaton\Hero_Section_Widget());
    });

    add_action('elementor/frontend/after_enqueue_styles', function () {
        wp_enqueue_style(
            'ab-hero-section',
            AB_HERO_URL . 'assets/css/ab-hero-section.css',
            [],
            AB_HERO_VERSION
        );
    });

    add_action('elementor/editor/after_enqueue_styles', function () {
        wp_enqueue_style(
            'ab-hero-section',
            AB_HERO_URL . 'assets/css/ab-hero-section.css',
            [],
            AB_HERO_VERSION
        );
    });
});
