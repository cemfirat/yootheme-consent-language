<?php
require __DIR__ . '/bootstrap.php';
require dirname( __DIR__ ) . '/yootheme-consent-language.php';

$context = $argv[1] ?? 'frontend';
$flags = array( 'admin' => 'WP_ADMIN', 'rest' => 'REST_REQUEST', 'ajax' => 'DOING_AJAX', 'cron' => 'DOING_CRON', 'cli' => 'WP_CLI' );
if ( isset( $flags[ $context ] ) ) {
	define( $flags[ $context ], true ); // Late request detection must work.
}
$data = catalog_data();
$enabled = 'frontend' === $context;
check_same( 5, count( $data['en'] ), 'Only five source strings' );
check_same( 5, count( array_unique( $data['en'] ) ), 'Unique source strings' );

// Every shipped catalog, every string, all non-frontend request types.
foreach ( $data as $locale => $targets ) {
	$GLOBALS['locale'] = $locale;
	check_same( 5, count( $targets ), 'Complete catalog: ' . $locale );
	foreach ( $data['en'] as $index => $source ) {
		check_same( true, is_string( $targets[ $index ] ) && '' !== $targets[ $index ], 'Nonempty translation' );
		check_same( 0, preg_match( '/[<>\x00-\x1f]/', $targets[ $index ] ), 'Plain text only' );
		check_same( $enabled ? $targets[ $index ] : $source, __( $source, 'yootheme' ), "$context/$locale/$index" );
		check_same( $source, __( $source, 'another-plugin' ), 'Other domain' );
		check_same( $source, __( $source ), 'Default domain' );
		check_same( $source, _x( $source, 'unrelated context', 'yootheme' ), 'Context is not targeted' );
	}
}

$cases = array(
	'de_DE' => 'de', 'de_AT' => 'de', 'de_DE_formal' => 'de', 'de-AT' => 'de', 'DE_at' => 'de',
	'fr_FR' => 'fr', 'fr_CA' => 'fr', 'fr_BE' => 'fr', 'fr-CH' => 'fr',
	'es_MX' => 'es', 'it_IT' => 'it', 'pt_PT' => 'pt', 'pt-br' => 'pt_BR', 'pt_BR_formal' => 'pt_BR',
	'ja' => 'ja', 'ar' => 'ar', 'en_US' => 'en', 'en_GB' => 'en',
	'zh_CN' => 'zh_Hans', 'zh_SG' => 'zh_Hans', 'zh_TW' => 'zh_Hant', 'zh_HK' => 'zh_Hant',
	'zh-MO' => 'zh_Hant', 'zh-Hant-TW' => 'zh_Hant', 'zh-Hans-CN' => 'zh_Hans',
	'sr_RS' => 'sr', 'sr-Cyrl-RS' => 'sr', 'sr-Latn-RS' => 'sr_Latn', 'sr_RS_latin' => 'sr_Latn',
);
foreach ( $cases as $locale => $key ) {
	$GLOBALS['locale'] = $locale;
	foreach ( $data['en'] as $index => $source ) {
		check_same( $enabled ? $data[ $key ][ $index ] : $source, __( $source, 'yootheme' ), 'Regional locale: ' . $locale );
	}
}

foreach ( array( 'zz_ZZ', 'zh_Latn', 'sr_Arab', '', '../fr', 'fr/../../de', 'fr_FR<script>', 'fr__FR', 'fr.FR', 'fr_FR.UTF-8' ) as $locale ) {
	$GLOBALS['locale'] = $locale;
	check_same( 'Functional', __( 'Functional', 'yootheme' ), 'Unsupported/invalid locale is unchanged' );
}
$GLOBALS['locale'] = 'fr_FR';
foreach ( array( 'Marketing', 'Preferences', 'Accept all', 'Reject all', 'Save', 'GA4', 'Google Ads', 'OpenAI Ads', 'Functional ', 'functional', '<b>Functional</b>' ) as $source ) {
	check_same( $source, __( $source, 'yootheme' ), 'Exact source allowlist' );
}
check_same( $enabled ? 'Fonctionnels' : 'Functional', __( 'Functional', 'yootheme' ), 'French regression anchor' );
check_same( $enabled ? 'Statistiques' : 'Statistics', __( 'Statistics', 'yootheme' ), 'French statistics anchor' );
$GLOBALS['locale'] = 'de_AT';
check_same( $enabled ? 'Technisch notwendig' : 'Functional', __( 'Functional', 'yootheme' ), 'Austrian regression anchor' );

// A page language switch is read immediately; no locale-dependent value cache.
$locale_filter = static function () { return 'fr_CA'; };
add_filter( 'locale', $locale_filter );
check_same( $enabled ? 'Fonctionnels' : 'Functional', __( 'Functional', 'yootheme' ), 'Live locale filter' );
remove_filter( 'locale', $locale_filter );
check_same( $enabled ? 'Technisch notwendig' : 'Functional', __( 'Functional', 'yootheme' ), 'Restored locale' );

// Native/custom translations, including intentional blanks, are authoritative.
$native = new MO();
$native->add_entry( new Translation_Entry( array( 'singular' => 'Functional', 'translations' => array( 'Custom existing label' ) ) ) );
$native->add_entry( new Translation_Entry( array( 'singular' => 'Save', 'translations' => array( 'Custom save' ) ) ) );
$GLOBALS['l10n']['yootheme'] = $native;
check_same( 'Custom existing label', __( 'Functional', 'yootheme' ), 'Native catalog preserved' );
check_same( 'Custom save', __( 'Save', 'yootheme' ), 'Unrelated catalog entry preserved' );
check_same( '', CCF\YOOthemeConsentLanguage\translate_consent( '', 'Functional', 'yootheme' ), 'Intentional blank preserved' );

$GLOBALS['l10n']['yootheme'] = new NOOP_Translations();
$override = static function ( $translation, $text ) { return 'Functional' === $text ? 'My chosen label' : $translation; };
add_filter( 'gettext_yootheme', $override, 10, 2 );
check_same( 'My chosen label', __( 'Functional', 'yootheme' ), 'Earlier custom override preserved' );
remove_filter( 'gettext_yootheme', $override, 10 );
remove_filter( 'gettext_yootheme', 'CCF\\YOOthemeConsentLanguage\\translate_consent', 20 );
check_same( 'Functional', __( 'Functional', 'yootheme' ), 'Deactivation restores original' );
echo "PASS $context: $checks checks\n";
