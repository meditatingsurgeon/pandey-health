# pandey-health

Bespoke Blocksy child theme for **pandey.healthcare**, the practice of Vikas
Pandey, consultant surgeon and meditation teacher, Harley Street, London.
Brand thesis: 21st Century Meditation.

This repository is the git artifact for the child theme only. WordPress core,
plugins and uploads stay outside git, the same model as the Vivid Frequency
child theme repos.

## Stack

- Parent theme: Blocksy
- Page building: GreenShift Pro, with the Blocksy Pro Companion
- Identity: the locked pandey.healthcare Design Kit, a distinct brand. The
  estate Vivid Frequency design system is not applied here; the kit only
  mirrors its structure.

## Layout

```
pandey-health/
  style.css                 WordPress theme header (Template: blocksy)
  functions.php             bootstrap: version constant, asset enqueue
  assets/
    css/
      fonts.css             @font-face for the two self-hosted families
      01-tokens.css         Layer 1: brand tokens, the --ph- custom properties
      02-primitives.css     Layer 2: type, surfaces, cards, buttons
      03-layouts.css        Layer 3: page and section composition
    fonts/                  self-hosted .woff2 files
  CHANGELOG.md
```

The three CSS layers are enqueued in cascade order from `functions.php`, each
declared as a dependency of the previous one.

## Source of truth

The pandey.healthcare Design Kit governs every token and rule. It is held in
the SpiritMCP bridge at `site.design_kit` (site scope `pandey-healthcare`) and
as a human-readable markdown spec. The kit governs; this theme follows it.

## Deploy

The theme is built and version-controlled here, then deployed to the staging
install at `staging.pandey.healthcare` (xCloud, agency.spiritual.cloud) into
`wp-content/themes/pandey-health/`. When the rebuild is complete the site
migrates to live `pandey.healthcare` (Enhance) via Duplicator Pro.

## Status

Initialised 2026-05-23. Foundation in place: theme structure, brand tokens and
class-based primitives. Per-page layouts and templates are authored in the
staged rebuild phases.
