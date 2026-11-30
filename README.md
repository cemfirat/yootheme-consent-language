# YOOtheme Consent Language

[![Plugin tests](https://github.com/cemfirat/yootheme-consent-language/actions/workflows/tests.yml/badge.svg)](https://github.com/cemfirat/yootheme-consent-language/actions/workflows/tests.yml)

Ergänzt fehlende Übersetzungen von fünf Standardtexten im **YOOtheme Pro 5 Consent Manager** passend zur **aktuellen Sprache der Website bzw. aufgerufenen Seite**. Unterstützt 38 Sprachen mit 41 Katalogen einschließlich regionaler und Schriftvarianten. Keine Konfiguration erforderlich.

**[Installierbare ZIP herunterladen](https://github.com/cemfirat/yootheme-consent-language/releases/latest)** · [Prüfbericht](docs/verification.md) · [GitHub-Einstellungen](docs/github-settings.md)

## Wie die Sprache gewählt wird

1. Eine vorhandene YOOtheme-, WordPress- oder eigene Übersetzung bleibt erhalten.
2. Fehlt sie, liest das Plugin die aktuelle WordPress-Locale mit `get_locale()`.
3. Es ergänzt den Text aus dem passenden mitgelieferten Katalog, beispielsweise `fr_FR`/`fr_CA` → Französisch und `de_AT` → Deutsch.
4. Bei einer nicht unterstützten Sprache bleibt der vorhandene englische Originaltext stehen. Es wird niemals ersatzweise Deutsch für eine fremde Sprache angezeigt.

| Aktuelle Seitensprache | Verhalten bei fehlender Übersetzung |
| --- | --- |
| Deutsch / Deutsch (Österreich) | Technisch notwendig, Statistik und deutsche Beschreibungen |
| Französisch / Französisch (Kanada) | Fonctionnels, Statistiques und französische Beschreibungen |
| Englisch | Englische Originaltexte |
| Portugiesisch (Brasilien) | Brasilianisches Portugiesisch |
| Chinesisch (Taiwan/Hongkong/Macau) | Traditionelle Schrift |
| Chinesisch (China/Singapur) | Vereinfachte Schrift |
| Serbisch, lateinische Schrift | Lateinischer Katalog statt kyrillischer Texte |

Bei einer mehrsprachigen Website muss das Sprachplugin die aktuelle WordPress-Locale korrekt setzen. Die Sprache wird bei jedem passenden Übersetzungsaufruf erneut geprüft; sie wird weder aus der Browser-Sprache noch aus einer festen Domain oder der Sprache des angemeldeten Administrators abgeleitet. Keine automatische Übersetzung über einen externen Dienst.

## Installation

1. Aus den [Releases](https://github.com/cemfirat/yootheme-consent-language/releases/latest) **`yootheme-consent-language-1.1.0.zip`** laden. Die von GitHub automatisch angebotene Quellcode-ZIP ist nicht das getestete Installationspaket.
2. Falls vorhanden: das ältere Plugin **YOOtheme Consent DE** deaktivieren. Beide Versionen sollten nicht gleichzeitig aktiv sein.
3. WordPress → **Plugins → Installieren → Plugin hochladen** → ZIP auswählen → installieren → aktivieren.
4. Seiten-/CDN-Cache leeren und die Cookie-Einstellungen auf den jeweiligen Sprachseiten öffnen.

Voraussetzungen: WordPress ab 6.1, PHP ab 7.4, YOOtheme Pro 5 direkt oder mit Child-Theme. Der originale Consent-Ausgabepfad wurde mit **YOOtheme Pro 5.0.56** geprüft. Das Plugin stellt die Website-Sprache nicht selbst um.

## Übersetzungsumfang

Es werden ausschließlich diese fünf exakten englischen Originaltexte in der Textdomain `yootheme` ergänzt:

- `Functional`
- `Statistics`
- `These technologies are required to activate the core functionality of our website.`
- `These technologies enable us to analyse the use of our website in order to measure and improve performance.`
- `These technologies are used by our marketing partners to show you personalized advertisements relevant to your interests.`

Alle Texte stehen übersichtlich in [languages/consent.json](languages/consent.json). Enthalten sind Arabisch, Belarussisch, Bengalisch, Katalanisch, Chinesisch, Dänisch, Deutsch, Englisch, Estnisch, Finnisch, Französisch, Griechisch, Indonesisch, Italienisch, Japanisch, Kroatisch, Lettisch, Litauisch, Luxemburgisch, Mazedonisch, Niederländisch, Norwegisch Bokmål, Norwegisch Nynorsk, Persisch, Polnisch, Portugiesisch, Rumänisch, Russisch, Schwedisch, Serbisch, Slowakisch, Slowenisch, Spanisch, Thai, Tschechisch, Türkisch, Ukrainisch und Ungarisch.

Die Kataloge decken die Sprachen sämtlicher 43 Sprachdateien der geprüften YOOtheme-Version ab. Hinzu kommen Serbisch in lateinischer und Chinesisch in traditioneller Schrift. Die Texte sind eigene Ergänzungen dieses Projekts, keine mitgelieferten YOOtheme-Sprachdateien. Eine unabhängige muttersprachliche Prüfung aller Texte steht noch aus. Beiträge zur sprachlichen Verbesserung sind willkommen; siehe [CONTRIBUTING.md](CONTRIBUTING.md).

## Technischer Nachweis

Die [offizielle YOOtheme-Dokumentation](https://yootheme.com/docs/wordpress/settings#consent-manager) verweist auf [Sprachüberschreibungen](https://yootheme.com/docs/wordpress/multilingual-sites#override-language-strings). Zusätzlich wurde der tatsächliche Theme-Code geprüft:

- `templates/consent.php` ruft für diese fünf Texte `__( ..., 'yootheme' )` auf und erzeugt das HTML-Template `consent-settings`.
- `assets/site/js/consent.js` übernimmt dieses bereits serverseitig übersetzte HTML beim Öffnen des Dialogs.
- Die JavaScript-Consent-Konfiguration mit Kategorien und Diensten ist nicht die Quelle dieser fünf Standardtexte.
- Im geprüften Theme fehlen diese fünf Übersetzungen sowohl in `de_AT.mo` als auch in `fr_FR.mo`. Ein bloßes Laden derselben Sprachdatei behebt das daher nicht.

Das Plugin verwendet den offiziellen [WordPress-Filter `gettext_{$domain}`](https://developer.wordpress.org/reference/hooks/gettext_domain/), beschränkt auf `gettext_yootheme`. Vorhandene Übersetzungen haben Vorrang; nur ein noch unveränderter Originaltext wird ergänzt. Der mitgelieferte JSON-Katalog ist lokale Plugin-Datengrundlage und wird in PHP gelesen. Es wird kein JavaScript-JSON auf der Website umgeschrieben.

## Sicherheit, Updates und Grenzen

- Keine Datenbankänderungen, externen Verbindungen, Telemetrie, eigenen Cookies, Browser-Speichereinträge oder zusätzlichen Scripts.
- Keine Änderung von Consent-Kategorien, Diensten, Einwilligungen, Tracking-Tags oder Ladebedingungen.
- Keine Theme-Edits, Admin-Einstellungen, REST-/AJAX-Endpunkte oder Cron-Jobs.
- Admin-, AJAX-, REST-, Cron- und WP-CLI-Ausgaben bleiben unverändert. Kontextübersetzungen über `_x()` sind nicht betroffen.
- Locale-Werte werden geprüft und ausschließlich als Katalogschlüssel benutzt, niemals als Dateipfad. Das Plugin liest nur seine feste lokale Katalogdatei.
- Deaktivieren stellt das ursprüngliche Verhalten wieder her; danach gegebenenfalls den Seiten-Cache leeren. Es bleiben keine Plugin-Einstellungen zurück.
- Die mit dem Repository vorgegebene **MIT-Lizenz** bleibt bestehen. Kein fremder Theme-Code wird verteilt.

**Reichweite:** WordPress liefert dem Filter Domain und Originaltext, aber keine Information über das konkrete Dialogelement. Derselbe exakte Text in einer anderen öffentlichen YOOtheme-Ausgabe wird deshalb ebenfalls ergänzt. Ein eigener Dienst namens `Functional` oder `Statistics` kann ebenfalls betroffen sein. Andere Dienstnamen und Textdomains bleiben unverändert.

**Updates:** Die Plugin-Dateien überstehen Theme-Updates. Vorhandene neue YOOtheme-Übersetzungen gewinnen automatisch. Ändert YOOtheme die englischen Texte, die Textdomain oder den Ausgabepfad, muss die Zuordnung angepasst werden. Es gibt keinen universellen Übersetzer für beliebige Texte oder alle Sprachen der Welt. Eigene Templates, die gettext umgehen, werden nicht verändert.

**Mehrsprachiger Cache:** Jede Sprache muss eine eigene Cache-Version erhalten. Das Plugin verändert keine Cache-Konfiguration. Es verändert ebenfalls nicht die Laufrichtung des Themes bei Sprachen mit Rechts-nach-links-Schrift.

**Plugin-Updates:** `Update URI` verhindert eine zufällige Namenskollision bei WordPress.org. Neue Versionen werden als ZIP installiert; es gibt keinen versteckten GitHub-Updater.

## Tests und ZIP-Build

```sh
export WP_CORE_DIR=/pfad/zu/wordpress
for context in frontend admin rest ajax cron cli; do
  php tests/run.php "$context" || exit 1
done
php -l yootheme-consent-language.php
php yootheme-consent-language.php
python3 scripts/build.py --output-dir dist
```

Optional mit einem separat lizenzierten lokalen Parent-Theme:

```sh
export YOOTHEME_DIR=/pfad/zu/wordpress/wp-content/themes/yootheme
php tests/yootheme-render.php
```

Die Tests verwenden echte WordPress-Hooks, gettext und MO-Kataloge. Der optionale Test rendert das unveränderte YOOtheme-Template in allen drei Dialoglayouts und vergleicht HTML, Consent-Konfiguration, Script-Markup und Dienste. Es wird keine `wp-config.php` geladen, keine Datenbank verwendet und kein produktives Tracking ausgeführt. Ein vollständiger WordPress-/Browser-Test ist dadurch nicht ersetzt.

Der ZIP-Build nutzt eine feste Dateiliste, reproduzierbare Zeitstempel und eine SHA-256-Prüfsumme. Tests, Entwicklungsdateien und Theme-Code werden nicht in die Installations-ZIP gepackt.
