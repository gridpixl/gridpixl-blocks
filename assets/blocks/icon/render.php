<?php
/**
 * Renders the Icon block: a <div>, or an <a> when linked, carrying the block attributes with the sanitized <svg> filling it.
 * Inside a Button or List Item the icon is a <span> and never a link.
 *
 * @var array    $attributes Block attributes.
 * @var WP_Block $block      Block instance, for its context.
 */

use GridPixl\Blocks\Render\Helpers;

defined( 'ABSPATH' ) || exit;

$gridpixl_svg = Helpers::render_svg( $attributes[ 'icon' ] ?? null );

if ( '' === $gridpixl_svg ) {
	return;
}

$gridpixl_link = $attributes[ 'link' ] ?? [];

$gridpixl_in_part = array_key_exists( 'gridpixl/button', $block->context ?? [] ) || array_key_exists( 'gridpixl/list-item', $block->context ?? [] );

if ( ! $gridpixl_in_part && Helpers::has_link( $gridpixl_link ) ) {
	$gridpixl_html = Helpers::with_link_attributes( '<a>' . $gridpixl_svg . '</a>', $gridpixl_link );
} elseif ( $gridpixl_in_part ) {
	$gridpixl_html = '<span>' . $gridpixl_svg . '</span>';
} else {
	$gridpixl_html = '<div>' . $gridpixl_svg . '</div>';
}

echo Helpers::with_block_attributes( $gridpixl_html, $attributes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
