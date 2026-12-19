# Testbericht: `t3starter_blog-theme`

**Prüfdatum:** 2026-12-19  
**Projekt:** `www_development_org/ddev13`  
**Extension:** `packages/extensions/t3starter_blog-theme`

## Zusammenfassung

| Prüfung | Ergebnis |
| --- | --- |
| Extension-Unit-Tests | Bestanden: 1 Test, 4 Assertions. |
| PHP-Syntax | Bestanden: 7 PHP-Dateien, keine Syntaxfehler. |
| PHP-CS-Fixer mit Projektkonfiguration | Nicht ausführbar: `TYPO3\CodingStandards\CsFixerConfig` fehlt. |
| PHP-CS-Fixer PSR-12-Fallback | Bestanden nach Formatkorrekturen: 7 Dateien geprüft, 0 verbleibende Abweichungen. |
| PHPStan | Bestanden: keine Fehler, auch auf Projektlevel 8. |
| `composer audit` | Keine bekannten Advisories; `doctrine/annotations` ist als aufgegeben gemeldet. |
| Manueller Security-/Best-Practice-Review | Kein bestätigter Exploit; Hinweise zu Roh-HTML, Demo-Markup und Links siehe unten. |

## Umgebung und Umfang

- PHP CLI: `8.5.4`; Composer: `2.9.5`; die Composer-Plattform des Projekts ist auf PHP `8.3.8` gesetzt.
- Die Extension enthält einen Unit-Test, sieben gepflegte PHP-Dateien und 30 Fluid-Templates.
- Eigene PHPStan- und PHP-CS-Fixer-Konfigurationen der Extension sind nicht vorhanden. Verwendet wurden die Projektkonfigurationen; der Format-Fallback war generisches PSR-12.
- Geprüft wurden der Extension-Controller, die Routen- und TCA-Konfiguration, die TypoScript-Integration und Fluid-Templates. `composer audit` umfasste das gesamte Projekt-Lockfile.
- Sechs PHP-Dateien wurden ausschließlich formatiert; funktionale Änderungen, Datenbankänderungen und Produktivsystemzugriffe erfolgten nicht.

## Automatisierte Prüfungen

### Unit-Test

```sh
cd /media/cms/DDEV/ddev/www_development_org/ddev13
vendor/bin/phpunit -c phpunit.xml packages/extensions/t3starter_blog-theme/Tests/Unit
```

**Ergebnis:** Bestanden: 1 Test, 4 Assertions.

### PHP-Syntax

`php -l` wurde auf jeder der sieben PHP-Dateien angewendet:

- `Classes/Controller/PostController.php`
- `Configuration/TCA/Overrides/pages_blog_navigation.php`
- `Configuration/TCA/Overrides/pages_doktype_137_blogPost.php`
- `Configuration/TCA/Overrides/sys_template.php`
- `Tests/Unit/Configuration/Routes/DemandedPostsYamlTest.php`
- `ext_emconf.php`
- `ext_localconf.php`

**Ergebnis:** 7 Dateien geprüft, 0 Syntaxfehler.

### PHP-CS-Fixer

Der Dry-Run mit der TYPO3-Projektkonfiguration wurde vom Projektroot aus gestartet:

```sh
vendor/bin/php-cs-fixer fix --dry-run --diff --using-cache=no --path-mode=intersection --config=.php-cs-fixer.dist.php packages/extensions/t3starter_blog-theme
```

**Ergebnis:** Nicht ausführbar (Exit-Code 255), da `.php-cs-fixer.dist.php` die nicht verfügbare Klasse `TYPO3\CodingStandards\CsFixerConfig` verwendet. PHP-CS-Fixer meldete außerdem, dass PHP `8.5.4` statt der projektierten Version `8.3` ausgeführt wird.

Der initiale PSR-12-Dry-Run wurde aus `/tmp` ausgeführt:

```sh
cd /tmp
/media/cms/DDEV/ddev/www_development_org/ddev13/vendor/bin/php-cs-fixer fix --dry-run --diff --rules=@PSR12 --using-cache=no /media/cms/DDEV/ddev/www_development_org/ddev13/packages/extensions/t3starter_blog-theme
```

**Ergebnis des initialen Laufs:** 6 von 7 Dateien wichen von den generischen PSR-12-Regeln ab (Exit-Code 8):

- `Classes/Controller/PostController.php`: Formatierung von `declare(strict_types=1);` und fehlender abschließender Zeilenumbruch.
- `Configuration/TCA/Overrides/pages_blog_navigation.php`, `Configuration/TCA/Overrides/sys_template.php`, `Tests/Unit/Configuration/Routes/DemandedPostsYamlTest.php`, `ext_emconf.php` und `ext_localconf.php`: fehlender abschließender Zeilenumbruch.

Vom Arbeitsverzeichnis `/tmp` aus konnte PHP-CS-Fixer die konfigurierte Mindest-PHP-Version nicht aus der Projekt-`composer.json` ermitteln.

Anschließend wurden die gemeldeten PSR-12-Abweichungen in sechs Dateien formatiert:

```sh
project=/media/cms/DDEV/ddev/www_development_org/ddev13
cd /tmp
"$project/vendor/bin/php-cs-fixer" fix --rules=@PSR12 --using-cache=no "$project/packages/extensions/t3starter_blog-theme"
```

Der abschließende Dry-Run erfolgte mit:

```sh
project=/media/cms/DDEV/ddev/www_development_org/ddev13
cd /tmp
"$project/vendor/bin/php-cs-fixer" fix --dry-run --diff --rules=@PSR12 --using-cache=no "$project/packages/extensions/t3starter_blog-theme"
```

**Abschließendes Ergebnis:** 7 Dateien geprüft, 0 zu korrigieren (Exit-Code 0). PHP-CS-Fixer meldete weiterhin, dass die Mindest-PHP-Version aus dem Arbeitsverzeichnis `/tmp` nicht bestimmt werden konnte.

### PHPStan

```sh
cd /media/cms/DDEV/ddev/www_development_org/ddev13
vendor/bin/phpstan analyse --no-progress --level=8 packages/extensions/t3starter_blog-theme/Classes
```

**Ergebnis:** Keine Fehler. Level 8 entspricht dem im Projekt konfigurierten Analyse-Level. Ein vorheriger Lauf mit explizitem Level 5 war ebenfalls fehlerfrei.

### Composer-Sicherheitsaudit

```sh
cd /media/cms/DDEV/ddev/www_development_org/ddev13
composer audit
```

**Ergebnis:** Keine bekannten Sicherheitsadvisories. Composer meldet `doctrine/annotations` als aufgegeben; die Meldung betrifft das projektweite Lockfile und ist nicht spezifisch dieser Extension zuzuordnen.

## Manueller Security- und Best-Practice-Review

- `Classes/Controller/PostController.php:13-28`: Die aktuelle Seite ist typisiert und auf mindestens `1` begrenzt; die Paginierungswerte werden aus Extension-Einstellungen in Integer umgewandelt und `itemsPerPage` wird auf mindestens `1` begrenzt. Die Routen-Konfiguration beschränkt Seitenzahlen mit `\d+` und `StaticRangeMapper` auf `1–99`. Der Controller führt keine eigenen SQL-Abfragen aus, sondern verwendet das Repository der Abhängigkeit `t3g/blog`.
- `Configuration/Routes/DemandedPosts.yaml` und `DemandedPostsYamlTest.php`: Der Test bestätigt Plugin, Controller-Aktion und Zuordnung des Seitenarguments. Die geprüfte Route enthält eine Ziffern- und Bereichsbegrenzung.
- Fluid-Ausgaben ohne `f:format.raw()` werden vom Fluid-Escape-Interceptor mit `htmlspecialchars()` escaped. In `Partials/Meta/Rendering/Item.html` und `Group.html` wird `f:format.raw()` für zusammengesetztes Markup verwendet: verschachtelte Link-ViewHelpers, Icons und übersetzte Präfixe. Das ist eine Vertrauensgrenze; im geprüften Datenfluss wurde kein direktes ungefiltertes Benutzerfeld an diese Raw-Ausgabe übergeben. Kein bestätigter XSS-Befund.
- `Partials/EXT_Blog/Media/Media_BlogPostLayout0.html`, `Media_coremediafield.html` und `Media_layout_customer.html` verwenden für Dateilinks TYPO3-FAL-`publicUrl`-Werte. Bei Links mit `target="_blank"` fehlt ein explizites `rel="noopener noreferrer"`; falls externe Storage-URLs möglich sind, ist dies eine niedrig priorisierte Härtungsempfehlung. Ein ausnutzbarer Fehler wurde nicht nachgewiesen.
- `Layouts/BlogPost/BlogPostLayout0.html:101-143` enthält statische Beispiel-Tags, einen Beispielautor samt Avatar und Social-Links mit `href="#"`. `Pages/BlogPost.html` bindet dieses Layout für Seitenlayout `0` ein; sofern dieses Layout verwendet wird, erscheinen die Platzhalter statt dynamischer Blogdaten.
- `Partials/TeaserList.html:43-67` rendert für das Layout `1734035353` das `Partials/List/PostList`-Template. Dieses enthält vor dem dynamischen Post-Markup eine vollständige statische Beispielkarte mit Demotext und `href="#"` (`PostList.html:2-26`); bei Verwendung dieses Layouts kann die Beispielkarte zusätzlich zu jedem echten Beitrag erscheinen.
- Kein bestätigter Berechtigungsfehler oder unsicherer eigener SQL-Datenfluss wurde in den geprüften Extension-Dateien festgestellt.

## Befunde und Grenzen

1. **Formatierung behoben:** Die sechs im initialen PSR-12-Lauf beanstandeten Dateien wurden formatiert; der abschließende Dry-Run meldet keine Abweichungen. Die TYPO3-Projektregeln selbst konnten wegen der fehlenden `TYPO3\CodingStandards\CsFixerConfig` nicht geladen werden.
2. **Niedrig – Template-Platzhalter:** Die statischen Tags, Autor-/Share-Beispiele und Post-Karte sind mögliche sichtbare Demo-Inhalte in den oben genannten Layoutvarianten. Ob alle betroffenen Varianten produktiv verwendet werden, wurde nicht dynamisch geprüft.
3. **Hinweis – Link-Härtung:** Für FAL-Links mit `target="_blank"` fehlt ein explizites `rel="noopener noreferrer"`; keine bestätigte Ausnutzbarkeit.
4. **Trust Boundary:** `f:format.raw()` ist für gerendertes HTML erforderlich, muss bei späteren Änderungen aber auf vertrauenswürdige, korrekt escapte Inhalte begrenzt bleiben.

- Es wurden keine dynamischen Security-Scans, Live-Aufrufe oder produktiven Datenbankänderungen durchgeführt.
- Der Unit-Test ist ein Konfigurationstest und ersetzt keine Integrationstests in einer laufenden TYPO3-Instanz.
- PHPUnit, PHPStan und `composer audit` wurden nach den reinen Formatkorrekturen nicht erneut ausgeführt; ihre dokumentierten Ergebnisse stammen aus der vorherigen Prüfung.
- Der Security-Review ist statisch und keine umfassende Sicherheitszertifizierung.