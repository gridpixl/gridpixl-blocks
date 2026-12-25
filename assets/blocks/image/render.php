<?php
/**
 * Renders the Image block: the <img> itself carrying the block attributes, optionally wrapped in a link.
 *
 * @var array $attributes Block attributes.
 */

use GridPixl\Blocks\Render\Helpers;

defined( 'ABSPATH' ) || exit;

$gridpixl_image = $attributes[ 'image' ] ?? [];
$gridpixl_img   = Helpers::image( $gridpixl_image );

if ( '' === $gridpixl_img ) {
	return;
}

$gridpixl_img = Helpers::with_block_attributes( $gridpixl_img, $attributes );

$gridpixl_link = match ( $attributes[ 'imgLink' ] ?? 'none' ) {
	'media'  => [ 'url' => Helpers::image_full_url( $gridpixl_image ) ],
	'custom' => $attributes[ 'imgCustomLink' ] ?? [],
	default  => null,
};

echo null === $gridpixl_link ? $gridpixl_img : Helpers::link( $gridpixl_img, $gridpixl_link ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
