<?php
/**
 * Plugin Name: GridPixl Blocks
 * Description: Lightweight Gutenberg blocks library to create WordPress sites in the Gutenberg Block Editor
 * Version:     1.1.0
 * Author:      GridPixl
 * License:     GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: gridpixl-blocks
 * Requires at least: 7.0
 * Requires PHP: 8.2
 */

defined( 'ABSPATH' ) || exit;

// Define plugin constants
define( 'GRIDPIXL_BLOCKS_VERSION', '1.1.0' ); // Keep in sync with the Version header.
define( 'GRIDPIXL_BLOCKS_FILE', __FILE__ );
define( 'GRIDPIXL_BLOCKS_PATH', plugin_dir_path( GRIDPIXL_BLOCKS_FILE ) );
define( 'GRIDPIXL_BLOCKS_URL', plugin_dir_url( GRIDPIXL_BLOCKS_FILE ) );
define( 'GRIDPIXL_BLOCKS_BASENAME', plugin_basename( GRIDPIXL_BLOCKS_FILE ) );
define( 'GRIDPIXL_BLOCKS_INC', trailingslashit( GRIDPIXL_BLOCKS_PATH . 'includes' ) );
define( 'GRIDPIXL_BLOCKS_ASSETS', trailingslashit( GRIDPIXL_BLOCKS_URL . 'assets' ) );
define( 'GRIDPIXL_BLOCKS_ASSETS_PATH', trailingslashit( GRIDPIXL_BLOCKS_PATH . 'assets' ) );
define( 'GRIDPIXL_BLOCKS_UPLOAD_DIR', wp_upload_dir()[ 'basedir' ] . '/gridpixl-blocks/' );
define( 'GRIDPIXL_BLOCKS_UPLOAD_URL', wp_upload_dir()[ 'baseurl' ] . '/gridpixl-blocks/' );
define( 'GRIDPIXL_BLOCKS_MIN_PHP', '8.2' );

// Load Composer autoloader
require_once GRIDPIXL_BLOCKS_PATH . 'vendor/autoload.php';

// Initialize the plugin
( new GridPixl\Blocks\Plugin() )->register_hooks();

