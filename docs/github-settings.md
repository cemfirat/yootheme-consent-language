# GitHub-Einstellungen geprüft

Repository: [cemfirat/yootheme-consent-language](https://github.com/cemfirat/yootheme-consent-language). Stand: 30. November 2026. Die Einstellungen wurden mit dem verbundenen GitHub-Zugang gelesen. Dieser Bericht beschreibt eine Momentaufnahme.

| Einstellung | Befund |
| --- | --- |
| Sichtbarkeit | Öffentlich; war bereits vor dem Upload öffentlich |
| Zugriffsrecht des verbundenen Kontos | Administrator |
| Standardbranch | `main` |
| Archiviert / deaktiviert | Nein / nein |
| Secret Scanning | Aktiv |
| Push Protection für Zugangsdaten | Aktiv |
| Erweiterte Nicht-Anbieter-Muster / Gültigkeitsprüfungen | Nicht aktiviert |
| GitHub Actions | Aktiv; derzeit alle Actions erlaubt; keine generelle Pflicht zu Commit-SHA-Pinning |
| Standardberechtigung des Actions-Tokens | Nur Lesen |
| Actions dürfen PR-Reviews genehmigen | Nein |
| Freigabe von Beitrags-Workflows | Für erstmalig Beitragende erforderlich |
| Branch-Schutz für `main` | Nicht eingerichtet |
| Repository-Regelsätze | Keine |
| Dependabot-Sicherheitswarnungen | Deaktiviert |
| Automatische Dependabot-Sicherheitskorrekturen | Deaktiviert |
| Private Meldung von Sicherheitslücken | Deaktiviert |
| Issues / Wiki / Projects | Aktiv / aktiv / aktiv |
| Discussions | Deaktiviert |
| GitHub Pages | Kein eingerichteter Pages-Auftritt gefunden |
| Zusammenführen | Merge-Commit, Squash und Rebase erlaubt; Auto-Merge aus |
| Branch nach Merge automatisch löschen | Aus |
| Lizenz des vorhandenen Repositorys | MIT; beibehalten |

## Einordnung

Das Repository ist für die gewünschte öffentliche Veröffentlichung verwendbar. Lesende Actions-Berechtigungen, Secret Scanning und Push Protection sind bereits sinnvoll eingestellt. Der mitgelieferte Workflow fordert selbst nur `contents: read` an und bindet seine Checkout-Action an einen festen Commit. Tests laufen ohne Netzwerk innerhalb des PHP-Containers; Downloads erfolgen vorher vom offiziellen WordPress-Server.

Für die weitere gemeinsame Pflege sind **Branch-Schutz mit erfolgreichen Tests**, **Dependabot-Sicherheitswarnungen** und **private Sicherheitsmeldungen** sinnvolle nächste Einstellungen. Es gibt keine Composer-/npm-Laufzeitabhängigkeiten im Plugin; die Actions-Abhängigkeit lässt sich trotzdem regelmäßig prüfen.

Die Anfrage lautete, die Einstellungen zu prüfen. Daher wurden Zugriffs-, Branch- und Sicherheitseinstellungen nicht ungefragt geändert. Code, Tests und Release-Dateien wurden im ausdrücklich gewünschten öffentlichen Repository veröffentlicht. Eine Live-Website-Veröffentlichung ist nicht Bestandteil des Repository-Workflows.
