<?php
/**
 * Plugin Name:       Tradesw Share Intent
 * Plugin URI:        https://github.com/tradesouthwest/tradesw-share-intent
 * Description:       Adds social share buttons to bottom of posts
 * Version:           1.0.2
 * Requires at least: 4.9.15
 * Requires PHP:      7.4
 * Requires CP:       1.3
 * Author:            Larry Judd @Tradesouthwest
 * Author URI:        https://tradesouthwest.com/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       tradesw-share-intent
 * Domain Path:       /languages
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// Define plugin constants.
define( 'TSW_SHARE_INTENT_VERSION', '1.0.2' );
// This gets the absolute path to the main plugin directory.
define( 'TSW_SHARE_INTENT_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'TSW_SHARE_INTENT_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'TSW_SHARE_INTENT_SLUG', 'tradesw-share-intent' );

//load language scripts first
function tradesw_share_intent_load_text_domain() 
{
    load_plugin_textdomain( 'tradesw-share-intent', false, 
                            basename( dirname( __FILE__ ) ) . '/languages' ); 
}
// Fixed the function name here to match the definition above
add_action( 'init', 'tradesw_share_intent_load_text_domain' );

/**
 * PHP 8.0 support for autoloader
 * 
 * @since 1.0
 */
function tradesw_share_intent_eight_autoloader( $class ) {
    // We still check for the namespace prefix because your CLASS FILES likely use them
    if ( strpos( $class, 'Tradesw_Share_Intent\\' ) === 0 ) {
        $relative_class = str_replace( 'Tradesw_Share_Intent\\', '', $class );
        $file = TSW_SHARE_INTENT_PLUGIN_DIR . 'src/' . str_replace( '\\', '/', $relative_class ) . '.php';

        if ( file_exists( $file ) ) {
            require_once $file;
        }
    }
}

if ( function_exists( 'spl_autoload_register' ) ) {
    // This will now work because the function is in the global scope
    spl_autoload_register( 'tradesw_share_intent_eight_autoloader' ); 
}
remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
remove_action( 'wp_head', 'wp_oembed_add_host_js' );
/**
 * Main plugin function to retrieve the singleton instance.
 * We use a function instead of a direct class call to make it more accessible.
 * @return \\Core\Plugin
 */
function Tradesw_Share_Intent() {
    // Use the fully qualified name to find your class in the /src folder
    return \Tradesw_Share_Intent\Core\Plugin::get_instance();
}

// Initialize the plugin. This is where the singleton is first created.
Tradesw_Share_Intent();

/**
 * Register activation and deactivation hooks.
 * The static methods are defined in the main Plugin class.
 */
register_activation_hook( __FILE__, array( '\Tradesw_Share_Intent\Core\Plugin', 'activate' ) );
register_deactivation_hook( __FILE__, array( '\Tradesw_Share_Intent\Core\Plugin', 'deactivate' ) ); 