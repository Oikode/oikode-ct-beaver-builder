# Oikode ChurchTools Suite – Beaver Builder: Documentation

Modules for the [Oikode ChurchTools Integration Suite](https://github.com/Oikode/oikode-ct-suite) –
events, calendar, countdown and groups right inside Beaver Builder.

> **Status:** Beta (v0.1.x). The Modules render the suite's `okcts_*` shortcodes internally –
> same data, same output as the Gutenberg blocks.

---

## Contents

1. [Requirements](#requirements)
2. [Installation](#installation)
3. [The Modules](#the-modules)
4. [Settings in detail](#settings-in-detail)
5. [Troubleshooting](#troubleshooting)
6. [Updates](#updates)
7. [Architecture](#architecture)

---

## Requirements

| Component | Requirement |
|---|---|
| WordPress | ≥ 6.4 |
| PHP | ≥ 8.2 |
| Builder | Beaver Builder plugin (Lite or Pro) |
| Main plugin | **Oikode ChurchTools Integration Suite** (installed + active, data synced) |

The addon is useless without the suite: it only registers Modules – rendering happens
through the suite's shortcodes and data.

## Installation

1. Download the ZIP from the releases (`oikode-ct-beaver-builder.zip`)
2. WP Admin → *Plugins → Add New → Upload Plugin* → choose ZIP → activate
3. In Beaver Builder: *Modules* → group **Oikode ChurchTools**
4. When editing a page, the Modules appear in the **"Oikode ChurchTools"** category

If the suite is missing or deactivated, an admin notice appears and the Modules
are not registered.

## The Modules

| Module | Identifier | Description |
|---|---|---|
| **CT Events** | `okctbv_events` | Upcoming events as list, grid or carousel |
| **CT Calendar** | `okctbv_calendar` | Month, week or day view |
| **CT Countdown** | `okctbv_countdown` | Countdown to the next event (6 styles) |
| **CT Groups** | `okctbv_groups` | ChurchTools groups as grid or list |

All settings are organized in four groups: **Content, Filter, Display, Style**.

## Settings in detail

### CT Events (okctbv_events)

**Content**

| Setting | Type | Default | Description |
|---|---|---|---|
| Layout | select | `list` | `list` · `grid` · `carousel` |
| Number of events | number | `5` | Max. 100 |

**Filter**

| Setting | Type | Default | Description |
|---|---|---|---|
| Calendar IDs | text | *(all)* | Comma separated, e.g. `1,4,7` |
| Tags | text | *(all)* | OR filter, comma separated |
| Sort order | select | `asc` | Ascending / descending |
| Past events only | yes/no | `0` | Archive mode |
| Date mode | select | `now` | `now` from now · `day` from today |
| From (date) | date | — | `Y-m-d`, overrides date mode |
| To (date) | date | — | `Y-m-d`, incl. end of day |

**Display**

| Setting | Type | Default | Description |
|---|---|---|---|
| List style | select | `modern` | modern / compact / minimal |
| Grid style | select | `modern` | modern / compact / minimal |
| Carousel variant | select | `cards` | cards / full / peek / minimal |
| Autoplay | number | `0` | Seconds, `0` = off |
| Columns | select | `3` | 1–4 (grid/carousel) |
| Month separators | yes/no | `1` | Month headings in list |
| Event info / click action | select | default | Inline / info icon / tooltip / modal / none |
| Location / map / time | yes/no | `1` | Meta row |
| Time range (from – to) | yes/no | `0` | Show end time (`6:00 – 8:00 pm`) |
| Calendar name | yes/no | `1` | Show source calendar |
| Services | yes/no | `0` | Show ChurchTools services |
| Image | yes/no | `0`* | *grid/carousel: implicitly on |
| Show tags | yes/no | `0` | Event tags as badges |
| Description | yes/no | `1` | Event description |
| Description source | select | `appointment` | appointment / event / both / auto |
| Max. characters | number | `0` | `0` = 20 words |

**Style**

| Setting | Type | Default | Description |
|---|---|---|---|
| Color mode | select | auto | calendar / theme / custom |
| Accent color | color | — | Date box, dots (custom only) |
| Text / background color | color | — | (custom only) |
| Corner radius | number | — | px |
| Gap | number | — | px between items |
| Custom CSS | text | — | Scoped to this element |
| CSS class | text | — | Extra class on the wrapper |

### CT Calendar (okctbv_calendar)

| Setting | Default | Description |
|---|---|---|
| View | `month` | `month` / `week` / `day` |
| Anchor date | today | `Y-m-d` |
| Event info | tooltip | Tooltip / modal / icon / none |

Plus: all **Filter**, **Display** and **Style** settings like CT Events.

### CT Countdown (okctbv_countdown)

| Setting | Default | Description |
|---|---|---|
| Style | `hero` | hero / card / minimal / ring / banner / split |
| Event ID | `0` | `0` = next event |

Plus: all **Filter**, **Display** and **Style** settings.

### CT Groups (okctbv_groups)

| Setting | Default | Description |
|---|---|---|
| Group IDs | all | Comma separated, empty = all published |
| Layout | `grid` | `grid` / `list` |
| Columns | `3` | 1–4 |
| Image / description / meeting time | on | Toggles |
| Leaders | off | Requires people sync in the suite settings |

## Troubleshooting

| Problem | Solution |
|---|---|
| Modules don't appear in the editor | Suite active? Builder running? Check the admin notice. |
| Element renders nothing (empty) | No synced events → Suite: *Calendar & Events → Sync*. Filter too narrow? |
| Warning "main plugin not active" | Install/activate the suite |
| Old `churchtools-suite` active in parallel | Works, but both plugins sync separately – use the suite's migration wizard |

## Updates

The addon uses the suite's GitHub updater: new releases appear as regular WordPress
updates (Dashboard → Updates). Requires suite ≥ 0.13.5.

## Architecture

```
includes/
├── class-okctbv-fields.php    Neutral field definitions (4 elements, all settings)
├── class-okctbv-renderer.php  Settings → okcts_* shortcode string → do_shortcode()
├── class-okctbv-plugin.php    Bootstrap, builder registration, admin notices
├── class-okctbv-*-module.php  FLBuilderModule classes<br>└── modules/<key>/frontend.php  output templates
```

**Adding a new setting:** Add a field in `class-okctbv-fields.php`
(type: `select|yesno|text|number|date|color|textarea`, group: `Content|Filter|Display|Style`).
The adapter translates it into the builder's format automatically – as long as the
suite knows the shortcode attribute, it works immediately.
