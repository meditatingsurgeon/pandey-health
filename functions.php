<?php
/**
 * pandey-health child theme bootstrap.
 *
 * A bespoke Blocksy child theme for pandey.healthcare, the practice of
 * Vikas Pandey, consultant surgeon and meditation teacher, Harley Street,
 * London. Brand thesis: 21st Century Meditation.
 *
 * CSS is delivered as three layers, enqueued in cascade order:
 *   1. brand tokens      assets/css/01-tokens.css      the --ph- custom properties
 *   2. theme primitives  assets/css/02-primitives.css  type, surfaces, cards, buttons
 *   3. layouts           assets/css/03-layouts.css     page and section composition
 *
 * Self-hosted fonts are declared in assets/css/fonts.css.
 *
 * WordPress core, plugins and uploads are intentionally outside this
 * repository, the same model as the Vivid Frequency child theme repos.
 *
 * @package pandey-health
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'PANDEY_HEALTH_VERSION' ) ) {
	define( 'PANDEY_HEALTH_VERSION', '0.1.0' );
}

/**
 * Enqueue the Blocksy parent stylesheet, the self-hosted fonts, then the
 * three child CSS layers in cascade order.
 *
 * Each stylesheet is registered as a dependency of the previous one, which
 * pins the cascade order regardless of how the browser schedules requests.
 */
function pandey_health_enqueue_assets() {
	wp_enqueue_style(
		'parent-style',
		get_template_directory_uri() . '/style.css',
		array(),
		wp_get_theme( get_template() )->get( 'Version' )
	);

	$child_uri = get_stylesheet_directory_uri();

	$sheets = array(
		'pandey-health-fonts'      => '/assets/css/fonts.css',
		'pandey-health-tokens'     => '/assets/css/01-tokens.css',
		'pandey-health-primitives' => '/assets/css/02-primitives.css',
		'pandey-health-layouts'    => '/assets/css/03-layouts.css',
	);

	$deps = array( 'parent-style' );

	foreach ( $sheets as $handle => $path ) {
		wp_enqueue_style( $handle, $child_uri . $path, $deps, PANDEY_HEALTH_VERSION );
		$deps[] = $handle;
	}
}
add_action( 'wp_enqueue_scripts', 'pandey_health_enqueue_assets', 20 );

/*
 * Rebuild-phase additions land below, or in an inc/ directory included here:
 *   - the 'service' custom post type (registration mechanism still to be
 *     confirmed: theme code versus the ACPT plugin; see the rebuild plan)
 *   - GreenShift and Blocksy glue
 *   - PHP templates
 * Kept intentionally minimal at initialisation.
 */
