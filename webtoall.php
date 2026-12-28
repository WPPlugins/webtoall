<?php
/**
 * Plugin Name:       WebToAll
 * Plugin URI:        https://webtoall.org/instalacao/wordpress
 * Description:       Adds the WebToAll accessibility widget to your site: one code, no theme editing.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            WebToAll
 * Author URI:        https://webtoall.org
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       webtoall
 * Domain Path:       /languages
 *
 * @package webtoall
 */

defined( 'ABSPATH' ) || exit;

define( 'WEBTOALL_VERSION', '1.0.0' );
define( 'WEBTOALL_FILE', __FILE__ );

/*
 * The widget address. Defined here unless something else already defined it,
 * and passed through the `webtoall_widget_src` filter before use (see
 * Webtoall_Frontend::widget_src). The settings page has no field for it.
 */
if ( ! defined( 'WEBTOALL_WIDGET_SRC' ) ) {
	define( 'WEBTOALL_WIDGET_SRC', 'https://webtoall.org/widget.min.js' );
}

require_once __DIR__ . '/includes/class-webtoall-settings.php';
require_once __DIR__ . '/includes/class-webtoall-frontend.php';
require_once __DIR__ . '/includes/class-webtoall-privacy.php';

register_activation_hook( WEBTOALL_FILE, array( 'Webtoall_Settings', 'activate' ) );

Webtoall_Settings::init();
Webtoall_Frontend::init();
Webtoall_Privacy::init();
