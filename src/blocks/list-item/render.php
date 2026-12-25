<?php
/**
 * Renders the List Item block: an <li> wrapping at most one Icon and one Text block, in their saved order.
 * The inner block limit is enforced here too, since content can be written outside the editor.
 * Outside a List it renders nothing, as an <li> is only valid inside a list.
 *
 * @var array    $attributes Block attributes.
 * @var WP_Block $block      Block instance, for its inner blocks.
 */

use GridPixl\Blocks\Render\Helpers;

defined( 'ABSPATH' ) || exit;

if ( ! array_key_exists( 'gridpixl/list', $block->context ?? [] ) ) {
	return;
}

$gridpixl_inner = '';
$gridpixl_seen  = [];

foreach ( $block->inner_blocks as $gridpixl_child ) {
	$gridpixl_name = $gridpixl_child->name;

	if ( ! in_array( $gridpixl_name, [ 'gridpixl/icon', 'gridpixl/text' ], true ) || isset( $gridpixl_seen[ $gridpixl_name ] ) ) {
		continue;
	}

	$gridpixl_seen[ $gridpixl_name ] = true;
	$gridpixl_inner                 .= $gridpixl_child->render();
}

if ( '' === trim( $gridpixl_inner ) ) {
	return;
}

echo Helpers::with_block_attributes( '<li>' . $gridpixl_inner . '</li>', $attributes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
