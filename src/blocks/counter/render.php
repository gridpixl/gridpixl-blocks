<?php
/**
 * Renders the Counter block: a div holding at most one of each part, in their saved order. Neighboring Text parts
 * (prefix, number, suffix) share a flex wrapper, and the title sits outside it. Inner blocks are matched by their
 * `part` attribute. The number keeps digits only, and nothing is printed without one.
 *
 * @var array    $attributes Block attributes.
 * @var WP_Block $block      Block instance, for its inner blocks.
 */

use GridPixl\Blocks\Render\Helpers;

defined( 'ABSPATH' ) || exit;

// Block type each part must have.
$gridpixl_types = [
	'counter-prefix' => 'gridpixl/text',
	'counter-number' => 'gridpixl/text',
	'counter-suffix' => 'gridpixl/text',
	'counter-title'  => 'gridpixl/heading',
];

$gridpixl_inner = '';
$gridpixl_row   = '';
$gridpixl_seen  = [];

foreach ( $block->inner_blocks as $gridpixl_child ) {
	$gridpixl_part = $gridpixl_child->attributes['part'] ?? '';

	// The limit is enforced here too, since content can be written outside the editor.
	if ( ! is_string( $gridpixl_part ) || isset( $gridpixl_seen[ $gridpixl_part ] ) || ( $gridpixl_types[ $gridpixl_part ] ?? '' ) !== $gridpixl_child->name ) {
		continue;
	}

	if ( 'counter-number' === $gridpixl_part ) {
		$gridpixl_child->attributes['content'] = preg_replace( '/\D+/', '', wp_strip_all_tags( (string) ( $gridpixl_child->attributes['content'] ?? '' ) ) );
	}

	$gridpixl_html = $gridpixl_child->render();

	if ( '' === $gridpixl_html ) {
		continue;
	}

	$gridpixl_seen[ $gridpixl_part ] = true;

	if ( 'counter-title' !== $gridpixl_part ) {
		$gridpixl_row .= $gridpixl_html;
		continue;
	}

	// The title ends the current row.
	$gridpixl_inner .= ( '' === $gridpixl_row ? '' : '<div class="counter-number-wrapper">' . $gridpixl_row . '</div>' ) . $gridpixl_html;
	$gridpixl_row    = '';
}

if ( ! isset( $gridpixl_seen['counter-number'] ) ) {
	return;
}

if ( '' !== $gridpixl_row ) {
	$gridpixl_inner .= '<div class="counter-number-wrapper">' . $gridpixl_row . '</div>';
}

// The animation time in milliseconds, between 0 and 30 seconds.
$gridpixl_duration = (int) round( max( 0, min( 30, (float) ( $attributes['duration'] ?? 2 ) ) ) * 1000 );

echo Helpers::with_block_attributes( '<div>' . $gridpixl_inner . '</div>', $attributes, [ 'data-duration' => (string) $gridpixl_duration ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
