<?php
/**
 * Renders the Container block: one element holding its inner blocks; an <a> when linked, else the chosen tag.
 * Inside the link, unlinked Buttons become <span>s; the link is dropped when an inner block has its own link.
 *
 * @var array  $attributes Block attributes.
 * @var string $content    Rendered inner blocks.
 */

use GridPixl\Blocks\Render\Helpers;

defined( 'ABSPATH' ) || exit;

$gridpixl_link   = $attributes[ 'link' ] ?? [];
$gridpixl_inside = Helpers::has_link( $gridpixl_link ) ? Helpers::buttons_to_spans( $content ) : $content;

if ( Helpers::has_link( $gridpixl_link ) && ! Helpers::has_interactive_content( $gridpixl_inside ) ) {
	$gridpixl_html = Helpers::with_link_attributes( '<a>' . $gridpixl_inside . '</a>', $gridpixl_link );
} else {
	$gridpixl_tag  = Helpers::tag( $attributes[ 'tag' ] ?? 'div', [ 'div', 'section', 'article', 'aside', 'header', 'footer', 'main', 'nav' ], 'div' );
	$gridpixl_html = '<' . $gridpixl_tag . '>' . $content . '</' . $gridpixl_tag . '>';
}

echo Helpers::with_block_attributes( $gridpixl_html, $attributes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
