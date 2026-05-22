# Changelog

All notable changes to the pandey-health child theme are recorded here.
The format follows Keep a Changelog; this project uses semantic versioning.

## [0.1.0] - 2026-05-23

### Added
- Repository initialised as the git artifact for the pandey-health Blocksy
  child theme.
- Child theme header (style.css) declaring Blocksy as the parent template.
- Theme bootstrap (functions.php): the PANDEY_HEALTH_VERSION constant and the
  cascade-ordered enqueue of the self-hosted fonts plus the three CSS layers.
- Three-layer CSS structure: 01-tokens.css, 02-primitives.css, 03-layouts.css.
- Layer 1, brand tokens: the full --ph- token set transcribed from the locked
  pandey.healthcare Design Kit (colour, gradients, type scale, spacing, radius,
  layout). The kit's single "deep" gradient is exposed in its two forms as
  --ph-grad-deep-radial and --ph-grad-deep-linear, since CSS custom properties
  cannot share a name.
- Layer 2, theme primitives: opt-in, class-based primitives (.ph- prefix) for
  the type scale, surfaces, cards, buttons with by-surface inversion, the
  Ascent spectrum rule and the photography radius.
- Layer 3, layouts: an intentional stub; per-page composition is authored in
  the staged rebuild phases.
- Self-hosted font scaffolding (assets/css/fonts.css and assets/fonts/): the
  @font-face declarations for Schibsted Grotesk and IBM Plex Sans.

### Pending
- The .woff2 font binaries for Schibsted Grotesk (500, 700) and IBM Plex Sans
  (400, 500).
- clamp() fluid headline scaling (Design Kit section 4).
- The 'service' custom post type; the registration mechanism is to be
  confirmed (theme code versus the ACPT plugin).
