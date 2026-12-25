<?php
/**
 * Renders the Button block: an <a> when linked, else a <button>, wrapping at most one Text and one Icon block.
 * The inner block limit is enforced here too, since content can be written outside the editor.
 *
 * @var array    $attributes Block attributes.
 * @var WP_Block $block      Block instance, for its inner blocks.
 */

use GridPixl\Blocks\Render\Helpers;

defined( 'ABSPATH' ) || exit;

$gridpixl_inner = '';
$gridpixl_seen  = [];

foreach ( $block->inner_blocks as $gridpixl_child ) {
	$gridpixl_name = $gridpixl_child->name;

	if ( ! in_array( $gridpixl_name, [ 'gridpixl/text', 'gridpixl/icon' ], true ) || isset( $gridpixl_seen[ $gridpixl_name ] ) ) {
		continue;
	}

	$gridpixl_seen[ $gridpixl_name ] = true;
	$gridpixl_inner                 .= $gridpixl_child->render();
}

if ( '' === trim( $gridpixl_inner ) ) {
	return;
}

$gridpixl_link = $attributes[ 'link' ] ?? [];

if ( Helpers::has_link( $gridpixl_link ) ) {
	$gridpixl_html = Helpers::with_link_attributes( '<a>' . $gridpixl_inner . '</a>', $gridpixl_link );
} else {
	$gridpixl_html = '<button type="button">' . $gridpixl_inner . '</button>';
}

echo Helpers::with_block_attributes( $gridpixl_html, $attributes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
