<?php
/**
 * Renders the List block: a <ul> holding its List Item blocks, or nothing when it has none.
 * Other inner blocks are skipped, since content can be written outside the editor.
 *
 * @var array    $attributes Block attributes.
 * @var WP_Block $block      Block instance, for its inner blocks.
 */

use GridPixl\Blocks\Render\Helpers;

defined( 'ABSPATH' ) || exit;

$gridpixl_inner = '';

foreach ( $block->inner_blocks as $gridpixl_child ) {
	if ( 'gridpixl/list-item' === $gridpixl_child->name ) {
		$gridpixl_inner .= $gridpixl_child->render();
	}
}

if ( '' === trim( $gridpixl_inner ) ) {
	return;
}

echo Helpers::with_block_attributes( '<ul>' . $gridpixl_inner . '</ul>', $attributes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
