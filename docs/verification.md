# Prüfung von YOOtheme Consent Language 1.1.0

Stand: 30. November 2026. Prüfung am originalen YOOtheme Pro 5.0.56 und mit echten WordPress-Übersetzungsfunktionen. Es wurde kein Code auf einer Live-Website installiert oder aktiviert.

## Recherche und überprüfter Ausgabepfad

Offizielle Quellen:

- [YOOtheme: Consent Manager](https://yootheme.com/docs/wordpress/settings#consent-manager)
- [YOOtheme: WordPress-Sprachüberschreibungen](https://yootheme.com/docs/wordpress/multilingual-sites#override-language-strings)
- [YOOtheme: Changelog](https://yootheme.com/changelog)
- [WordPress: gettext_{$domain}](https://developer.wordpress.org/reference/hooks/gettext_domain/)
- [WordPress: get_locale](https://developer.wordpress.org/reference/functions/get_locale/)
- [WordPress: MO::import_from_file](https://developer.wordpress.org/reference/classes/mo/import_from_file/)
- [WordPress: JavaScript-Internationalisierung](https://developer.wordpress.org/apis/internationalization/)

Das Theme-Template `templates/consent.php` verwendet an den Zeilen 362, 366, 385, 389 und 391 die fünf englischen Originaltexte in `__( ..., 'yootheme' )`. Das übersetzte HTML wird im Template `consent-settings` ausgegeben. `assets/site/js/consent.js` klont es beim Öffnen des Dialogs. Die Standardtexte kommen somit aus **PHP-gettext**, nicht aus einem getrennten JavaScript-Übersetzungskatalog.

`packages/theme-wordpress/supports.php` lädt die Textdomain `yootheme`. Der Body-Listener in `packages/theme-wordpress/src/Listener/LoadConsent.php` rendert das Template. `ConsentHelper::getConfig()` stellt die davon getrennten Consent-Kategorie-/Dienst-Daten für JavaScript bereit.

Die Sprachkatalogprüfung zeigte: `de_AT.mo` und `fr_FR.mo` enthalten keine Übersetzung der fünf Zieltexte. `de_DE.mo` enthält alle fünf. Daher reicht ein Nachladen der vorhandenen französischen Sprachdatei nicht aus. Das neue Plugin ergänzt lokale projektseitige Übersetzungen, wenn WordPress noch den englischen Originaltext liefert. Eine vorhandene Übersetzung wird nicht überschrieben.

SHA-256 der untersuchten Originaldateien:

```text
72586a19c8994953694d6fdadaa537212d62af7dd4ead7362a5cba6add0fc085  style.css
a5c52e89d87d5fffeb02a869c4a3d9c58a54b7a8e2d08156912f75969f2fc933  templates/consent.php
fc60bb02afb8d39ba5c7aa992b03a24aeb83000ef386323de5a7fb6c46ce1de5  assets/site/js/consent.js
5542cdb844f8e29ae5d5f40bf6d39d11d3812ff9b0c998f9bf77b1045de03d26  language/de_AT.mo
c57348fda04390776a126d1937f0249a09bb08cf7e796e3d1bd7cdb21068f95e  language/de_DE.mo
```

Der Theme-Code und seine Sprachkataloge bleiben außerhalb dieses Repositorys und der Plugin-ZIP. Die vorhandene MIT-Lizenz des Zielrepositorys wurde beibehalten.

## Automatisierte Prüfungen

- Alle 41 mitgelieferten Kataloge: vollständige Zuordnung der fünf Texte, nicht leere Klartexte, keine HTML-Tags oder Steuerzeichen.
- Echte WordPress-Hooks und gettext-Funktionen: Frontend, Admin, REST, AJAX, Cron und WP-CLI; je 1.449 Prüfungen.
- Regionale Varianten, Französisch einschließlich `fr_CA`, österreichisches Deutsch, Portugiesisch/Brasilien, chinesische Schriftvarianten und serbische Schriftvarianten.
- Sprachwechsel über den WordPress-Locale-Filter innerhalb derselben Anfrage.
- Unbekannte/ungültige Locales bleiben unverändert; Locale-Werte werden nie als Dateipfade verwendet.
- Vorhandene MO-Übersetzungen, frühere eigene Übersetzungsfilter und absichtlich leere Texte bleiben erhalten.
- Fremde Textdomains, Kontextübersetzungen, sonstige Texte und normale Dienstnamen bleiben unverändert.
- Optionaler Originaltemplate-Test: alle 43 im geprüften Theme vorhandenen Locales plus `fr_CA`, `zh_TW` und `sr_Latn_RS`, jeweils mit `list`, `toggles` und `accordion`.
- Gesamte HTML-Ausgabe vorher/nachher: nur fehlende Übersetzungen der fünf Zieltexte dürfen sich ändern. Consent-Konfiguration, Script-Markup, Theme-Einstellungen, Checkboxen und Dienstnamen müssen identisch bleiben.
- PHP-Syntaxprüfung, direkter PHP-Aufruf ohne WordPress, reproduzierbare Installations-ZIP und SHA-256-Prüfsumme.

Die lokalen API-Tests wurden unter PHP 8.4.7 gegen WordPress 6.1 und 7.1.5 ausgeführt. Der GitHub-Workflow prüft zusätzlich PHP 7.4 mit WordPress 6.1 sowie PHP 8.4 mit WordPress 6.1 und der jeweils aktuellen offiziellen WordPress-Download-Version. Aktuelle Ergebnisse stehen unter [Actions](https://github.com/cemfirat/yootheme-consent-language/actions).

## Grenzen

Die Tests laden echte WordPress-Bibliotheken und echte YOOtheme-Templates, aber keine `wp-config.php`, keine Datenbank und keine vollständige produktive Plugin-Konfiguration. Es handelt sich nicht um einen vollständigen WordPress-/Browser-End-to-End-Test. Die produktive Website blieb unverändert.

38 Sprachen bedeuten nicht, dass jede weltweit existierende Sprache oder jede Schriftvariante unterstützt wird. Bei nicht unterstützten Locales bleibt die vorhandene Ausgabe erhalten. Die ergänzten Übersetzungen wurden nicht für alle Sprachen unabhängig muttersprachlich geprüft. Native YOOtheme-Übersetzungen bleiben maßgeblich.

Die öffentliche Website lieferte beim vorherigen direkten Abruf eine Wartungsseite; daraus wurde kein erfolgreicher Live-Test abgeleitet. Nach Installation müssen insbesondere die tatsächlichen Sprachseiten und ihr Seiten-Cache geprüft werden.
