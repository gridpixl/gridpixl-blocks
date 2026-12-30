<?php

namespace GridPixl\Blocks\Assets;

defined( 'ABSPATH' ) || exit;

/**
 * Finds the plugin's blocks in block markup.
 */
final class BlockParser {

	/**
	 * Lists the plugin blocks in serialized block content, including nested inner blocks.
	 *
	 * @param string $content Block markup.
	 * @return array Blocks as [ 'name' => string, 'attrs' => array ] entries.
	 */
	public static function parse( string $content ): array {
		return self::collect_blocks( parse_blocks( $content ) );
	}

	/**
	 * Flattens parsed blocks to the plugin's own, depth first.
	 *
	 * @param array $blocks Parsed blocks.
	 * @return array Blocks as [ 'name' => string, 'attrs' => array ] entries.
	 */
	private static function collect_blocks( array $blocks ): array {
		$result = [];

		foreach ( $blocks as $block ) {
			if ( ! empty( $block[ 'blockName' ] ) && str_starts_with( $block[ 'blockName' ], 'gridpixl/' ) ) {
				$result[] = [
					'name'  => $block[ 'blockName' ],
					'attrs' => $block[ 'attrs' ] ?? [],
				];
			}

			if ( ! empty( $block[ 'innerBlocks' ] ) ) {
				$result = array_merge( $result, self::collect_blocks( $block[ 'innerBlocks' ] ) );
			}
		}

		return $result;
	}

	/**
	 * Strips the plugin namespace from a block name.
	 *
	 * @param string $block_name Full block name, e.g. gridpixl/button.
	 * @return string Block slug, or '' when it is not a plain lowercase name.
	 */
	public static function slug( string $block_name ): string {
		$slug = str_replace( 'gridpixl/', '', $block_name );

		return 1 === preg_match( '/^[a-z0-9-]+$/', $slug ) ? $slug : '';
	}
}
