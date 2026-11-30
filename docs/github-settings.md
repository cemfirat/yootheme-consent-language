# GitHub-Einstellungen geprüft

Repository: [cemfirat/yootheme-consent-language](https://github.com/cemfirat/yootheme-consent-language). Stand: 30. November 2026, nach Aktivierung der ausdrücklich beauftragten Schutzmaßnahmen. Die Einstellungen wurden nach dem Speichern erneut über die GitHub-API gelesen und geprüft. Dieser Bericht beschreibt eine Momentaufnahme.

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
| Branch-Schutz für `main` | Aktiv, einschließlich Administratoren; Pull Request, aktueller Branch und drei erfolgreiche GitHub-Actions-Tests erforderlich |
| Repository-Regelsätze | Keine zusätzlichen Rulesets; Schutz über klassische Branch Protection |
| Dependabot-Sicherheitswarnungen | Aktiviert und bestätigt |
| Automatische Dependabot-Sicherheitskorrekturen | Deaktiviert |
| Private Meldung von Sicherheitslücken | Aktiviert und bestätigt |
| Issues / Wiki / Projects | Aktiv / aktiv / aktiv |
| Discussions | Deaktiviert |
| GitHub Pages | Kein eingerichteter Pages-Auftritt gefunden |
| Zusammenführen | Merge-Commit, Squash und Rebase erlaubt; Auto-Merge aus |
| Branch nach Merge automatisch löschen | Aus |
| Lizenz des vorhandenen Repositorys | MIT; beibehalten |

## Einordnung

Das Repository ist für die gewünschte öffentliche Veröffentlichung verwendbar. Lesende Actions-Berechtigungen, Secret Scanning und Push Protection sind bereits sinnvoll eingestellt. Der mitgelieferte Workflow fordert selbst nur `contents: read` an und bindet seine Checkout-Action an einen festen Commit. Tests laufen ohne Netzwerk innerhalb des PHP-Containers; Downloads erfolgen vorher vom offiziellen WordPress-Server.

Für `main` sind folgende Prüfungen verpflichtend, jeweils an die GitHub-Actions-App (ID 15368) gebunden:

- `wordpress-api (6.1, 7.4)`
- `wordpress-api (6.1, 8.4)`
- `wordpress-api (latest, 8.4)`

Pull Requests müssen gegenüber `main` aktuell sein. Erzwungenes Überschreiben und Löschen von `main` sind gesperrt; offene Review-Diskussionen müssen aufgelöst sein. Der Schutz gilt auch für Administratoren. Die erforderliche Zahl zusätzlicher Review-Freigaben ist null, damit der Repository-Eigentümer eigene Pull Requests nach erfolgreichen Tests selbst zusammenführen kann.

Dependabot-Sicherheitswarnungen und private Sicherheitsmeldungen sind aktiviert. Automatische Dependabot-Sicherheitskorrekturen bleiben eine separate, weiterhin deaktivierte Einstellung. Es gibt keine Composer-/npm-Laufzeitabhängigkeiten im Plugin.

Die Schutzmaßnahmen wurden auf ausdrücklichen Auftrag eingerichtet. Die Live-Website, Plugin-Dateien und veröffentlichte Installations-ZIP wurden dabei nicht verändert. Der Bericht in der ZIP von Version 1.1.0 dokumentiert den früheren Stand; dieser Bericht auf `main` enthält den aktualisierten Stand. Eine Live-Website-Veröffentlichung ist nicht Bestandteil des Repository-Workflows.
