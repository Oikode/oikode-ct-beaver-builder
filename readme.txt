=== Oikode ChurchTools Suite – Beaver Builder ===
Contributors: oikode
Tags: churchtools, beaver builder, events, calendar
Requires at least: 6.4
Requires PHP: 8.2
Stable tag: 0.3.0
License: GPLv3 or later

Beaver-Builder-Module für die Oikode ChurchTools Integration Suite – Termine, Kalender, Countdown und Gruppen direkt im Beaver Builder.

== Description ==

Vier Module in der Kategorie „Oikode ChurchTools":
CT Events (Liste/Raster/Karussell), CT Calendar (Monat/Woche/Tag), CT Countdown und CT Groups.
Die Ausgabe entspricht den Blöcken und Shortcodes der Suite (gleiche Daten, gleiche Darstellung).

Benötigt: Beaver Builder (Lite oder Pro) + Oikode ChurchTools Integration Suite (aktiv).

== Changelog ==

= 0.3.0 =
* Neu: CT-Preset-Modul (gespeicherte Suite-Presets einbinden)
* i18n: POT aktualisiert, de_DE/_formal vervollständigt, en_US neu


= 0.2.4 =
* Uebersetzungen vervollstaendigt (de_DE + de_DE_formal)

= 0.2.3 =

* Fix: JS-Patch an korrekte Script-Handles gehaengt.

= 0.2.2 =

* Fix: Einstellungs-Dialog oeffnete nicht (JS-Fehler im form-Feld-Template bei fehlenden Options-Werten).

= 0.2.1 =

* Fix: fatal error when form-list settings arrive as stdClass objects.

= 0.2.0 =
* Fix: Modul-Templates lagen im falschen Verzeichnis (include-Warnings im Builder)
* Bedingte Feld-Sichtbarkeit: Layout-abhaengige Felder nur bei passendem Layout; Farbfelder nur bei Custom
* Kalender-, Tag- und Gruppen-Filter als Liste mit einzeln loeschbaren Eintraegen (synchronisierte Optionen)

= 0.1.1 =
* Fix: Suite-Erkennung über OKCTS_VERSION-Konstante (Module wurden bei aktiver Suite nicht registriert)

= 0.1.0 =
* Erste Version: Beaver-Builder-Module für Events, Kalender, Countdown und Gruppen
