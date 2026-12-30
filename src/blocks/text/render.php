<?php
/**
 * Renders the Text block: a p, div or span carrying the block attributes, or nothing without text.
 * With a link, the text is wrapped in an <a> inside the element. Inside a Button or Counter there are no links.
 * Inside a Button, List Item or Counter the element is always a span.
 *
 * @var array    $attributes Block attributes.
 * @var WP_Block $block      Block instance, for its context.
 */

use GridPixl\Blocks\Render\Helpers;

defined( 'ABSPATH' ) || exit;

$gridpixl_content    = Helpers::rich_text( $attributes[ 'content' ] ?? '' );
$gridpixl_in_button  = array_key_exists( 'gridpixl/button', $block->context ?? [] );
$gridpixl_in_item    = array_key_exists( 'gridpixl/list-item', $block->context ?? [] );
$gridpixl_in_counter = array_key_exists( 'gridpixl/counter', $block->context ?? [] );

if ( $gridpixl_in_button || $gridpixl_in_counter ) {
	$gridpixl_content = Helpers::rich_text( Helpers::strip_links( $gridpixl_content ) );
}

if ( '' === $gridpixl_content ) {
	return;
}

// Inside a Button, List Item or Counter the text is always a span, whatever tag was saved.
$gridpixl_tag = $gridpixl_in_button || $gridpixl_in_item || $gridpixl_in_counter ? 'span' : Helpers::tag( $attributes[ 'tag' ] ?? '', [ 'p', 'div', 'span' ], 'p' );

if ( ! $gridpixl_in_button && ! $gridpixl_in_counter ) {
	$gridpixl_content = Helpers::inner_link( $gridpixl_content, $attributes[ 'link' ] ?? [] );
}

$gridpixl_html = sprintf( '<%1$s>%2$s</%1$s>', $gridpixl_tag, $gridpixl_content );

echo Helpers::with_block_attributes( $gridpixl_html, $attributes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
