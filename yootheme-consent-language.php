<?php
/**
 * Plugin Name: YOOtheme Consent Language
 * Plugin URI: https://github.com/cemfirat/yootheme-consent-language
 * Description: Fills missing YOOtheme consent translations using the current website language. Preserves existing translations and consent settings.
 * Version: 1.1.0
 * Requires at least: 6.1
 * Requires PHP: 7.4
 * Author: Cem Firat
 * Author URI: https://cemfirat.com
 * License: MIT
 * License URI: https://opensource.org/license/mit
 * Update URI: https://github.com/cemfirat/yootheme-consent-language
 * Text Domain: yootheme-consent-language
 *
 * @package CCF\YOOthemeConsentLanguage
 */

namespace CCF\YOOthemeConsentLanguage;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Load our fixed, local, plain-text catalog once per request. */
function catalogs() {
	static $catalogs;
	if ( null === $catalogs ) {
		$file = __DIR__ . '/languages/consent.json';
		$data = is_readable( $file ) ? file_get_contents( $file ) : false;
		$catalogs = is_string( $data ) ? json_decode( $data, true, 8 ) : array();
		if ( ! is_array( $catalogs ) || ! isset( $catalogs['en'] ) || ! is_array( $catalogs['en'] ) ) {
			$catalogs = array();
		}
	}
	return $catalogs;
}

/** Resolve a locale to an available catalog; never use locale input as a path. */
function catalog_key( $locale, $available ) {
	if ( ! is_string( $locale ) || ! preg_match( '/\A[a-z]{2,3}(?:[_-][a-z0-9]{2,8})*\z/i', $locale ) ) {
		return null;
	}
	$parts = preg_split( '/[_-]/', $locale );
	$language = strtolower( array_shift( $parts ) );
	$normalized = array( $language );
	$script = null;
	$region = null;
	foreach ( $parts as $part ) {
		if ( 4 === strlen( $part ) && ctype_alpha( $part ) ) {
			$part = ucfirst( strtolower( $part ) );
			$script = $part;
		} elseif ( 2 === strlen( $part ) && ctype_alpha( $part ) ) {
			$part = strtoupper( $part );
			$region = $part;
		} else {
			$part = strtolower( $part );
		}
		$normalized[] = $part;
	}
	$key = implode( '_', $normalized );
	if ( isset( $available[ $key ] ) ) {
		return $key;
	}
	// Keep an explicit regional catalog when a formal/other variant is requested.
	for ( $length = count( $normalized ) - 1; $length > 1; --$length ) {
		$key = implode( '_', array_slice( $normalized, 0, $length ) );
		if ( isset( $available[ $key ] ) ) {
			return $key;
		}
	}
	if ( 'sr' === $language && in_array( 'latin', $normalized, true ) ) {
		$script = 'Latn';
	}
	// Preserve writing systems: Traditional Chinese must not become Simplified.
	if ( 'zh' === $language && null === $script ) {
		$script = in_array( $region, array( 'TW', 'HK', 'MO' ), true ) ? 'Hant' : 'Hans';
	}
	if ( null !== $script ) {
		if ( 'sr' === $language && 'Cyrl' === $script ) {
			return isset( $available['sr'] ) ? 'sr' : null;
		}
		$key = $language . '_' . $script;
		return isset( $available[ $key ] ) ? $key : null;
	}
	return isset( $available[ $language ] ) ? $language : null;
}

/**
 * Fill only missing translations of the five verified PHP gettext strings.
 * Existing language packs/custom overrides win; rendering owns escaping.
 */
function translate_consent( $translation, $text, $domain ) {
	if ( 'yootheme' !== $domain || $translation !== $text || is_admin() ) {
		return $translation;
	}
	foreach ( array( 'REST_REQUEST', 'DOING_AJAX', 'DOING_CRON', 'WP_CLI' ) as $flag ) {
		if ( defined( $flag ) && constant( $flag ) ) {
			return $translation;
		}
	}
	$catalogs = catalogs();
	$index = isset( $catalogs['en'] ) ? array_search( $text, $catalogs['en'], true ) : false;
	if ( false === $index ) {
		return $translation;
	}
	// Re-read on every matching call: supports different languages in one request.
	$key = catalog_key( get_locale(), $catalogs );
	$value = null !== $key ? ( $catalogs[ $key ][ $index ] ?? null ) : null;
	return is_string( $value ) && '' !== $value ? $value : $translation;
}

add_filter( 'gettext_yootheme', __NAMESPACE__ . '\\translate_consent', 20, 3 );
