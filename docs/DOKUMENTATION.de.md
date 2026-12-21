# Oikode ChurchTools Suite – Beaver Builder: Dokumentation

Module für die [Oikode ChurchTools Integration Suite](https://github.com/Oikode/oikode-ct-suite) –
Termine, Kalender, Countdown und Gruppen direkt in Beaver Builder.

> **Status:** Beta (v0.1.x). Die Module rendern intern die `okcts_*`-Shortcodes der Suite –
> gleiche Daten, gleiche Darstellung wie die Gutenberg-Blöcke.

---

## Inhalt

1. [Voraussetzungen](#voraussetzungen)
2. [Installation](#installation)
3. [Die Module](#die-module)
4. [Einstellungen im Detail](#einstellungen-im-detail)
5. [Fehlersuche](#fehlersuche)
6. [Updates](#updates)
7. [Technischer Aufbau](#technischer-aufbau)

---

## Voraussetzungen

| Komponente | Anforderung |
|---|---|
| WordPress | ≥ 6.4 |
| PHP | ≥ 8.2 |
| Builder | Beaver Builder Plugin (Lite oder Pro) |
| Hauptplugin | **Oikode ChurchTools Integration Suite** (installiert + aktiv, Daten synchronisiert) |

Das Addon ist ohne die Suite nutzlos: Es registriert nur Module – gerendert wird über die
Shortcodes und Daten der Suite.

## Installation

1. ZIP aus den Releases herunterladen (`oikode-ct-beaver-builder.zip`)
2. WordPress-Admin → *Plugins → Installieren → Plugin hochladen* → ZIP wählen → aktivieren
3. Im Beaver Builder: *Module* → Gruppe **Oikode ChurchTools**
4. Beim Bearbeiten einer Seite erscheinen die Module in der Kategorie **„Oikode ChurchTools"**

Wenn die Suite fehlt oder deaktiviert ist, erscheint ein Admin-Hinweis; die Module
werden dann nicht registriert.

## Die Module

| Modul | Kennung | Beschreibung |
|---|---|---|
| **CT Termine** | `okctbv_events` | Kommende Termine als Liste, Raster oder Karussell |
| **CT Kalender** | `okctbv_calendar` | Monats-, Wochen- oder Tagesansicht |
| **CT Countdown** | `okctbv_countdown` | Countdown zum nächsten Termin (6 Stile) |
| **CT Gruppen** | `okctbv_groups` | ChurchTools-Gruppen als Raster oder Liste |

Alle Einstellungen sind in vier Gruppen gegliedert: **Inhalt, Filter, Anzeige, Design**.

## Einstellungen im Detail

### CT Termine (okctbv_events)

**Inhalt**

| Einstellung | Typ | Standard | Beschreibung |
|---|---|---|---|
| Layout | Auswahl | `list` | `list` Liste · `grid` Raster · `carousel` Karussell |
| Anzahl Termine | Zahl | `5` | Max. 100 |

**Filter**

| Einstellung | Typ | Standard | Beschreibung |
|---|---|---|---|
| Kalender-IDs | Text | *(alle)* | Kommagetrennt, z. B. `1,4,7` |
| Tags | Text | *(alle)* | ODER-Filter, kommagetrennt |
| Sortierung | Auswahl | `asc` | Aufsteigend / absteigend |
| Nur vergangene Termine | Ja/Nein | `0` | Archiv-Modus |
| Datums-Modus | Auswahl | `now` | `now` ab jetzt · `day` ab heute 0:00 |
| Von (Datum) | Datum | — | `Y-m-d`, übersteuert Datums-Modus |
| Bis (Datum) | Datum | — | `Y-m-d`, inkl. Tagesende |

**Anzeige**

| Einstellung | Typ | Standard | Beschreibung |
|---|---|---|---|
| Listen-Stil | Auswahl | `modern` | modern / compact / minimal |
| Raster-Stil | Auswahl | `modern` | modern / compact / minimal |
| Karussell-Variante | Auswahl | `cards` | cards / full / peek / minimal |
| Autoplay | Zahl | `0` | Sekunden, `0` = aus |
| Spalten | Auswahl | `3` | 1–4 (Raster/Karussell) |
| Monats-Trenner | Ja/Nein | `1` | Monats-Überschriften in der Liste |
| Termin-Info / Klick-Aktion | Auswahl | Standard | Inline / Info-Icon / Tooltip / Modal / Keine |
| Standort / Karte / Uhrzeit | Ja/Nein | `1` | Meta-Zeile |
| Zeitspanne (von – bis) | Ja/Nein | `0` | Endzeit anzeigen (`18:00 – 20:00`) |
| Kalendername | Ja/Nein | `1` | Quell-Kalender anzeigen |
| Dienste | Ja/Nein | `0` | ChurchTools-Dienste anzeigen |
| Bild | Ja/Nein | `0`* | *Raster/Karussell: implizit an |
| Tags anzeigen | Ja/Nein | `0` | Event-Tags als Badges |
| Beschreibung | Ja/Nein | `1` | Terminbeschreibung |
| Beschreibungsquelle | Auswahl | `appointment` | Termin / Veranstaltung / Beide / Auto |
| Max. Zeichen | Zahl | `0` | `0` = 20 Wörter |

**Design**

| Einstellung | Typ | Standard | Beschreibung |
|---|---|---|---|
| Farbmodus | Auswahl | Auto | Kalenderfarben / Theme / Eigen |
| Akzentfarbe | Farbe | — | Datumsbox, Punkte (nur bei „Eigen") |
| Textfarbe / Hintergrundfarbe | Farbe | — | (nur bei „Eigen") |
| Eckenradius | Zahl | — | px |
| Abstand | Zahl | — | px zwischen Einträgen |
| Eigenes CSS | Text | — | auf dieses Element begrenzt |
| CSS-Klasse | Text | — | zusätzliche Klasse am Wrapper |

### CT Kalender (okctbv_calendar)

| Einstellung | Standard | Beschreibung |
|---|---|---|
| Ansicht | `month` | `month` / `week` / `day` |
| Anker-Datum | heute | `Y-m-d` |
| Termin-Info | Tooltip | Tooltip / Modal / Icon / Keine |

Plus: alle **Filter**-, **Anzeige**- und **Design**-Einstellungen wie bei CT Termine.

### CT Countdown (okctbv_countdown)

| Einstellung | Standard | Beschreibung |
|---|---|---|
| Stil | `hero` | hero / card / minimal / ring / banner / split |
| Termin-ID | `0` | `0` = nächster Termin |

Plus: alle **Filter**-, **Anzeige**- und **Design**-Einstellungen.

### CT Gruppen (okctbv_groups)

| Einstellung | Standard | Beschreibung |
|---|---|---|
| Gruppen-IDs | alle | kommagetrennt, leer = alle freigegebenen |
| Layout | `grid` | `grid` / `list` |
| Spalten | `3` | 1–4 |
| Bild / Beschreibung / Treffzeit | an | Schalter |
| Leiter | aus | erfordert Personen-Sync in den Suite-Einstellungen |

## Fehlersuche

| Problem | Lösung |
|---|---|
| Module tauchen im Editor nicht auf | Suite aktiv? Builder läuft? Admin-Hinweis beachten. |
| Element rendert nichts (leer) | Keine Termine synchronisiert → Suite: *Kalender & Termine → Sync*. Filter zu eng? |
| Warnung „Hauptplugin nicht aktiv" | Suite installieren/aktivieren |
| Alte `churchtools-suite` parallel aktiv | Funktioniert, aber beide Plugins syncen getrennt – Migrations-Assistent der Suite nutzen |

## Updates

Das Addon nutzt den GitHub-Updater der Suite: Neue Releases erscheinen als reguläres
WordPress-Update (Dashboard → Aktualisierungen). Voraussetzung: Suite ≥ 0.13.5.

## Technischer Aufbau

```
includes/
├── class-okctbv-fields.php    Neutrale Felddefinitionen (4 Elemente, alle Settings)
├── class-okctbv-renderer.php  Settings → okcts_*-Shortcode-String → do_shortcode()
├── class-okctbv-plugin.php    Bootstrap, Builder-Registrierung, Admin-Hinweise
├── class-okctbv-*-module.php  FLBuilderModule-Klassen<br>└── modules/<key>/frontend.php  Ausgabe-Templates
```

**Neue Einstellung hinzufügen:** In `class-okctbv-fields.php` ein Feld ergänzen
(Typ: `select|yesno|text|number|date|color|textarea`, Gruppe: `Content|Filter|Display|Style`).
Der Adapter übersetzt es automatisch ins Builder-Format – sofern die Suite den
Shortcode-Parameter kennt, funktioniert er sofort.
