<?php
/**
 * Renders the Heading block: an h1–h6 element carrying the block attributes, or nothing without text.
 * With a link, the text is wrapped in an <a> inside the heading.
 *
 * @var array $attributes Block attributes.
 */

use GridPixl\Blocks\Render\Helpers;

defined( 'ABSPATH' ) || exit;

$gridpixl_content = Helpers::rich_text( $attributes[ 'content' ] ?? '' );

if ( '' === $gridpixl_content ) {
	return;
}

$gridpixl_tag     = Helpers::tag( $attributes[ 'tag' ] ?? '', [ 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' ], 'h2' );
$gridpixl_content = Helpers::inner_link( $gridpixl_content, $attributes[ 'link' ] ?? [] );

$gridpixl_html = sprintf( '<%1$s>%2$s</%1$s>', $gridpixl_tag, $gridpixl_content );

echo Helpers::with_block_attributes( $gridpixl_html, $attributes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
