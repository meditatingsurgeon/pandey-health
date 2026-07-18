# pandey.healthcare rebuild — PROJECT TRACKER

This is the canonical spine for the pandey-health rebuild under `sa.protocol.multisession_continuation` (hybrid adoption, locked 2026-07-18). The detailed method stays in the SpiritMCP bridge under the `pandey-healthcare` site scope (`site.rebuild_plan`, `site.staging`, `site.child_theme_repo`, `site.design_kit`, `cc.conventions`) — this file is not a replacement for those, it is the fast orientation point that tells a new session where things actually stand and where to read next.

Session trigger: **"Pandey Healthcare Session"**. Fast summary bridge key: `pandey_healthcare.tracker`. Routing: `pandey_healthcare.session_routing`.

## Current status: FOUNDATION ONLY. Nothing deployed to staging yet.

- Theme repo (`meditatingsurgeon/pandey-health`) has a v0.1.0 foundation commit (8b773fac, 2026-05-23): child theme header, three-layer CSS (tokens/primitives/layout-stub), brand tokens transcribed from the Design Kit, font scaffolding. See CHANGELOG.md.
- **The theme has never actually been pulled onto the staging box.** `wp-content/themes/` on staging.pandey.healthcare currently holds only `blocksy-child` (stock, unstyled) plus the legacy `rosaleen`/`rosaleen-child`. The `pandey-health` directory does not exist there yet, despite `site.staging` describing it as the deploy target — that step was never done.
- No phase of the rebuild plan (Phase 0 recon onward) has demonstrable evidence of being started, as far as this tracker's sources go. This should be confirmed, not assumed, at the next session's start.
- This project has been dormant since 2026-05-23 (~8 weeks) while other estate workstreams moved forward.

## Plan reference (full detail lives in `site.rebuild_plan`)

Locked 2026-05-22 by Vikas: Blocksy + GreenShift Pro rebuild, in place, **modernise not clone**. Off rosaleen-child (ThemeREX) + Elementor Pro + Slider Revolution, onto Blocksy + bespoke `pandey-health` child theme + GreenShift Pro. Method: Duplicator clone of live onto a standalone staging install (not estate multisite) at staging.pandey.healthcare (Threadripper/xCloud, OpenLiteSpeed, matching live's caching engine).

Named phases as referenced in the plan text (numbering as written there — 0, 1, 3, 6, 7; the plan does not currently spell out 2/4/5 as discrete phases, which is itself worth doing early in the next session):

- **Phase 0 — Recon.** Read-only against LIVE, before any clone (activating Blocksy makes Elementor's `_elementor_data` dormant). Must capture: which post types/REST endpoints the AppMySite iOS app currently consumes (it hits the REST API directly, not a WebView — so this matters for real), and what's currently holding the `/podcast/` slug (reclaim is an explicit goal, `/podcast-2/` gets a 301 once resolved).
- **Phase 1 — Service CPT / REST.** The six service pages become a `service` CPT (rewrite base `services`, `has_archive` false, **`show_in_rest=true` is a hard requirement** for the app). Registered in theme code, not ACPT. Migrated from the dormant `cpt_services` post type via Post Type Switcher (preserves ID/slug/content).
- **Hero bake-off** (not numbered in the plan): two staging pages built and judged side by side — `/home` (GreenShift multi-image crossfade hero on the existing slider images) vs `/home-video` (Bunny background-video hero). Winner becomes the front page at cutover; loser is deleted before promote.
- **Phase 3 — Hero video + media.** Encoding spec pinned (resolution/bitrate/poster), Bunny CDN pull zone created in front of Storage zone 84007 (currently raw, no pull zone) to serve the hero video; optionally re-point AudioIgniter's meditation library through the same zone as a low-priority bonus.
- **Phase 6 — pre-cutover check** (referenced only as "so Phase 1 and Phase 6 don't silently break an app screen" — scope not otherwise defined yet).
- **Phase 7 — Cutover.** Duplicator Pro promotes staging to live (Enhance, pandey-healthcare VPS, 77.74.199.38). Known cutover item: the `site.cloudflare_caching_gotcha` (LiteSpeed's 7-day edge-cache header stranding stale HTML behind Cloudflare) applies on OpenLiteSpeed staging too.

Hard constraints throughout: zero permalink drift (nav URLs canonical, homepage short aliases 301 correctly), content/media/podcast episodes travel inside the Duplicator clone (no re-import), non-headless eyes-on judgement at every page checkpoint — "is this the page we want," not "does it match the old one."

## Handoff — next session starts here

1. Confirm ground truth before doing anything else: has Phase 0 recon actually happened (check for any recon notes/output that this tracker's sources don't show)? Has the Duplicator clone onto staging happened? The theme directory being absent from `wp-content/themes/` on staging suggests no, but confirm directly rather than trusting this document.
2. If nothing has moved since 23 May: the concrete next step is deploying the existing v0.1.0 theme foundation onto staging (`git clone` into `wp-content/themes/pandey-health` via `sudo -u staging`, per `site.staging.access.theme_dir_write`) so there's something to look at, then Phase 0 recon.
3. Break Phases 2/4/5 out explicitly if they're needed, or confirm the plan's phase numbering is intentionally non-contiguous.
4. A live-site incident touched this domain's *production* Enhance VPS on 2026-07-18 (WP Defender fatal error, unrelated to this rebuild — see `site.incident.wp_defender_20260718`). Worth a glance in case it affects recon assumptions about the live site's current plugin state.

## Related bridge keys

`pandey_healthcare.tracker`, `pandey_healthcare.session_routing`, `site.rebuild_plan`, `site.staging`, `site.child_theme_repo`, `site.design_kit`, `site.hosting`, `site.tech_debt`, `cc.conventions`, `workflow.no_patch_ground_up`, `sa.protocol.multisession_continuation`.
