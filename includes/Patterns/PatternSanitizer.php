<?php

namespace GridPixl\Blocks\Patterns;

use WP_Block_Type_Registry;

defined( 'ABSPATH' ) || exit;

/**
 * Cleans pattern data before it reaches the editor, whichever source it came from: the category and pattern lists, and
 * the block markup.
 */
final class PatternSanitizer {

	/** Pattern ID format; it is also the local file name, so it never holds a path. */
	public const ID_PATTERN = '/^[a-z0-9]+(?:-[a-z0-9]+)*$/';

	/**
	 * Keeps the well-formed categories and cleans their text.
	 *
	 * @param mixed $categories Categories from a source.
	 * @return array[] Categories as `[ 'slug' => string, 'name' => string ]`.
	 */
	public static function categories( $categories ): array {
		$clean = [];

		foreach ( (array) $categories as $category ) {
			if ( ! is_array( $category ) || ! is_string( $category[ 'slug' ] ?? null ) || ! is_string( $category[ 'name' ] ?? null ) ) {
				continue;
			}

			$clean[] = [
				'slug' => sanitize_key( $category[ 'slug' ] ),
				'name' => sanitize_text_field( $category[ 'name' ] ),
			];
		}

		return $clean;
	}

	/**
	 * Keeps the well-formed patterns and cleans their data.
	 *
	 * @param mixed $patterns Patterns from a source, without content.
	 * @return array[] Patterns as `[ 'id', 'title', 'type', 'categories', 'keywords' ]`.
	 */
	public static function patterns( $patterns ): array {
		$clean = [];

		foreach ( (array) $patterns as $pattern ) {
			if ( ! is_array( $pattern ) || 1 !== preg_match( self::ID_PATTERN, (string) ( $pattern[ 'id' ] ?? '' ) ) ) {
				continue;
			}

			$clean[] = [
				'id'         => $pattern[ 'id' ],
				'title'      => sanitize_text_field( (string) ( $pattern[ 'title' ] ?? $pattern[ 'id' ] ) ),
				'type'       => 'page' === ( $pattern[ 'type' ] ?? '' ) ? 'page' : 'section',
				'categories' => array_values( array_map( 'sanitize_key', array_filter( (array) ( $pattern[ 'categories' ] ?? [] ), 'is_string' ) ) ),
				'keywords'   => array_values( array_map( 'sanitize_text_field', array_filter( (array) ( $pattern[ 'keywords' ] ?? [] ), 'is_string' ) ) ),
			];
		}

		return $clean;
	}

	/**
	 * Keeps only GridPixl blocks. A block that is not one, with everything inside it, is dropped, and markup outside
	 * block comments is not kept.
	 *
	 * @param string $content Block markup.
	 * @return string Serialized markup of the allowed blocks.
	 */
	public static function clean( string $content ): string {
		$registry = WP_Block_Type_Registry::get_instance();
		$blocks   = self::filter( parse_blocks( $content ), $registry );

		return serialize_blocks( $blocks );
	}

	/**
	 * Filters a list of parsed blocks, going into the inner blocks of the ones kept.
	 *
	 * @param array[]                 $blocks   Parsed blocks.
	 * @param WP_Block_Type_Registry $registry Block type registry.
	 * @return array[] Allowed blocks.
	 */
	private static function filter( array $blocks, WP_Block_Type_Registry $registry ): array {
		$kept = [];

		foreach ( $blocks as $block ) {
			$name = (string) ( $block[ 'blockName' ] ?? '' );

			if ( ! str_starts_with( $name, 'gridpixl/' ) || ! $registry->is_registered( $name ) ) {
				continue;
			}

			$block[ 'innerBlocks' ] = self::filter( (array) $block[ 'innerBlocks' ], $registry );

			// Free text between inner blocks is not part of a GridPixl block, so only the block comments stay.
			$block[ 'innerContent' ] = array_fill( 0, count( $block[ 'innerBlocks' ] ), null );
			$kept[]                  = $block;
		}

		return $kept;
	}
}
