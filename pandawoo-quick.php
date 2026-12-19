<?php
/**
 * Plugin Name: PandaWoo Quick
 * Description: Mobile WooCommerce product capture with a securely paired installable web app.
 * Version: 0.5.4
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * WC requires at least: 8.0
 * Requires Plugins: woocommerce
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: pandawoo-quick
 * Domain Path: /languages
 */

defined( 'ABSPATH' ) || exit;

define( 'PANDAWOO_QUICK_VERSION', '0.5.4' );
define( 'PANDAWOO_QUICK_API_VERSION', '1.0' );
define( 'PANDAWOO_QUICK_PATH', plugin_dir_path( __FILE__ ) );
define( 'PANDAWOO_QUICK_URL', plugin_dir_url( __FILE__ ) );

require_once PANDAWOO_QUICK_PATH . 'includes/class-pandawoo-quick-core.php';
PandaWoo_Quick_Core::boot();
add_filter( 'plugin_row_meta', static function ( $links, $file ) {
	if ( plugin_basename( __FILE__ ) === $file ) {
		$links[] = esc_html__( 'The eraser clears pasted formatting from product descriptions while preserving paragraphs, line breaks and placeholders.', 'pandawoo-quick' ) . ' <a href="https://pandacosmo.com/pandawoo-quick-changelog/#version-' . esc_attr( PANDAWOO_QUICK_VERSION ) . '">' . esc_html__( 'View changelog', 'pandawoo-quick' ) . '</a>';
	}
	return $links;
}, 10, 2 );


// Included only in the GitHub distribution; WordPress.org remains independent.
if ( is_readable( PANDAWOO_QUICK_PATH . 'includes/class-panda-public-bootstrap.php' ) ) {
	require_once PANDAWOO_QUICK_PATH . 'includes/class-panda-public-bootstrap.php';
}

