<?php
/** Real WordPress hooks and translation APIs; no wp-config or database. */
error_reporting( E_ALL );
set_error_handler( static function ( $severity, $message, $file, $line ) {
	if ( error_reporting() & $severity ) {
		throw new ErrorException( $message, 0, $severity, $file, $line );
	}
	return false;
} );
$wp_root = getenv( 'WP_CORE_DIR' );
if ( ! $wp_root || ! is_file( $wp_root . '/wp-includes/l10n.php' ) ) {
	fwrite( STDERR, "Set WP_CORE_DIR to an unpacked WordPress directory.\n" );
	exit( 1 );
}
define( 'ABSPATH', rtrim( $wp_root, '/\\' ) . '/' );
define( 'WPINC', 'wp-includes' );
require ABSPATH . WPINC . '/plugin.php';
require ABSPATH . WPINC . '/load.php';
require ABSPATH . WPINC . '/pomo/mo.php';
require ABSPATH . WPINC . '/l10n.php';
$GLOBALS['locale'] = 'fr_FR';
foreach ( array( 'yootheme', 'default', 'another-plugin' ) as $domain ) {
	$GLOBALS['l10n'][ $domain ] = new NOOP_Translations();
}
$checks = 0;
function check_same( $expected, $actual, $label ) {
	global $checks;
	++$checks;
	if ( $expected !== $actual ) {
		throw new RuntimeException( 'FAIL: ' . $label );
	}
}
function catalog_data() {
	return json_decode( file_get_contents( dirname( __DIR__ ) . '/languages/consent.json' ), true, 8, JSON_THROW_ON_ERROR );
}
