<?php
/**
 * Plugin Name: CableVault
 * Description: Manage products with their name, variation and color.
 * Version:     0.0.03
 * Author:      Hammad-Ali-DS
 * Text Domain: cablevault
 */

// Block direct access to this file.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'CABLEVAULT_VERSION', '0.0.03' );
define( 'CABLEVAULT_PATH', plugin_dir_path( __FILE__ ) );
define( 'CABLEVAULT_URL', plugin_dir_url( __FILE__ ) );

require_once CABLEVAULT_PATH . 'includes/post-type.php';
require_once CABLEVAULT_PATH . 'includes/meta-boxes.php';
require_once CABLEVAULT_PATH . 'includes/details.php';
require_once CABLEVAULT_PATH . 'includes/front.php';
require_once CABLEVAULT_PATH . 'includes/parts.php';
require_once CABLEVAULT_PATH . 'includes/elementor.php';

// Refresh permalinks so product URLs work immediately.
register_activation_hook( __FILE__, function () {
    cablevault_register_content();
    flush_rewrite_rules();
} );
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );

// Updates from GitHub releases.
require_once CABLEVAULT_PATH . 'plugin-update-checker/plugin-update-checker.php';

$cablevault_updater = YahnisElsts\PluginUpdateChecker\v5\PucFactory::buildUpdateChecker(
    'https://github.com/Hammad-Ali-DS/CableVault/',
    __FILE__,
    'CableVault'
);
$cablevault_updater->setBranch( 'main' );
