<?php
/** Optional integration test against a separately licensed YOOtheme installation. */
require __DIR__ . '/bootstrap.php';
$theme_dir = getenv( 'YOOTHEME_DIR' );
if ( ! $theme_dir || ! is_file( $theme_dir . '/templates/consent.php' ) ) {
	fwrite( STDERR, "Set YOOTHEME_DIR to the licensed parent theme directory.\n" );
	exit( 1 );
}
require $theme_dir . '/vendor/autoload.php';
require dirname( __DIR__ ) . '/yootheme-consent-language.php';

$app = YOOtheme\Application::getInstance();
$config = $app->get( YOOtheme\Config::class );
$defaults = require $theme_dir . '/packages/theme-consent/config/theme.php';
$props = $defaults['defaults']['consent'];
$props['type'] = 'optin';
$props['modal_categories_description'] = true;
$config->set( '~theme.consent', $props );
$theme_config = new YOOtheme\Theme\ThemeConfig();
$theme_config->scripts = array(
	array( 'category' => 'statistics', 'service' => 'ga4', 'service_title' => 'GA4', 'head' => '<script>/* inert fixture */</script>' ),
	array( 'category' => 'marketing', 'service' => 'google-ads', 'service_title' => 'Google Ads' ),
	array( 'category' => 'marketing', 'service' => 'openai-ads', 'service_title' => 'OpenAI Ads' ),
);
$consent = new YOOtheme\Theme\Consent\ConsentHelper( $config, new YOOtheme\View\MetadataManager(), $theme_config );
$app->set( YOOtheme\Theme\Consent\ConsentHelper::class, $consent );
$view = new YOOtheme\View();
$view->addHelper( YOOtheme\View\HtmlHelper::class );
$render = static function () use ( $view, $theme_dir, $config ) {
	return $view->render( $theme_dir . '/templates/consent.php', array( 'config' => $config ) );
};

$keys = array(
	'ar' => 'ar', 'be_BY' => 'be', 'bn_BD' => 'bn', 'ca' => 'ca', 'cs_CZ' => 'cs', 'da_DK' => 'da',
	'de_AT' => 'de', 'de_CH' => 'de', 'de_DE' => 'de', 'de_DE_formal' => 'de', 'el' => 'el',
	'en_GB' => 'en', 'en_US' => 'en', 'es_ES' => 'es', 'et' => 'et', 'fa_IR' => 'fa', 'fi' => 'fi',
	'fr_FR' => 'fr', 'hr' => 'hr', 'hu_HU' => 'hu', 'id_ID' => 'id', 'it_IT' => 'it', 'ja' => 'ja',
	'lb_LU' => 'lb', 'lt_LT' => 'lt', 'lv_LV' => 'lv', 'mk_MK' => 'mk', 'nb_NO' => 'nb',
	'nl_NL' => 'nl', 'nn_NO' => 'nn', 'pl_PL' => 'pl', 'pt_BR' => 'pt_BR', 'pt_PT' => 'pt',
	'ro_RO' => 'ro', 'ru_RU' => 'ru', 'sk_SK' => 'sk', 'sl_SI' => 'sl', 'sr_RS' => 'sr',
	'sv_SE' => 'sv', 'th' => 'th', 'tr_TR' => 'tr', 'uk' => 'uk', 'zh_CN' => 'zh_Hans',
	'fr_CA' => 'fr', 'zh_TW' => 'zh_Hant', 'sr_Latn_RS' => 'sr_Latn',
);
foreach ( glob( $theme_dir . '/language/*.mo' ) as $file ) {
	check_same( true, isset( $keys[ basename( $file, '.mo' ) ] ), 'Every installed YOOtheme locale covered' );
}
foreach ( $keys as $locale => $key ) {
	$GLOBALS['locale'] = $locale;
	$catalog = new MO();
	if ( is_file( $theme_dir . '/language/' . $locale . '.mo' ) ) {
		check_same( true, $catalog->import_from_file( $theme_dir . '/language/' . $locale . '.mo' ), 'Real MO catalog' );
	}
	$GLOBALS['l10n']['yootheme'] = $catalog;
	foreach ( array( 'list', 'toggles', 'accordion' ) as $layout ) {
		$config->set( '~theme.consent.modal_layout', $layout );
		$before_config = $consent->getConfig();
		$before_scripts = $consent->getScripts( 'head' );
		$before_theme = serialize( $theme_config );
		remove_filter( 'gettext_yootheme', 'CCF\\YOOthemeConsentLanguage\\translate_consent', 20 );
		$before = $render();
		$expected = $before;
		$data = catalog_data();
		foreach ( $data['en'] as $index => $source ) {
			if ( $catalog->translate( $source ) === $source ) {
				$expected = str_replace( $source, $data[ $keys[ $locale ] ][ $index ], $expected );
			}
		}
		add_filter( 'gettext_yootheme', 'CCF\\YOOthemeConsentLanguage\\translate_consent', 20, 3 );
		$after = $render();
		check_same( true, strlen( $before ) > 1000 && false !== strpos( $before, 'consent-settings' ), 'Actual consent template rendered' );
		check_same( $expected, $after, "$locale/$layout: only the five texts changed in entire HTML" );
		check_same( $before_config, $consent->getConfig(), 'Consent JSON unchanged' );
		check_same( $before_scripts, $consent->getScripts( 'head' ), 'Tracking script markup unchanged' );
		check_same( $before_theme, serialize( $theme_config ), 'Theme settings unchanged' );
		foreach ( array( 'GA4', 'Google Ads', 'OpenAI Ads', 'name="statistics"', 'name="marketing"', 'checked disabled' ) as $marker ) {
			check_same( true, false !== strpos( $after, $marker ), 'Service and control preserved: ' . $marker );
		}
		foreach ( $data['en'] as $index => $source ) {
			$target = $catalog->translate( $source );
			if ( $target === $source ) {
				$target = $data[ $keys[ $locale ] ][ $index ];
			}
			check_same( true, false !== strpos( $after, $target ), 'Native or fallback translation rendered' );
		}

	}
}
echo "PASS real YOOtheme rendering: $checks checks\n";
