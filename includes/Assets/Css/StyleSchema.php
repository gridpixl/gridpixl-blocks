<?php

namespace GridPixl\Blocks\Assets\Css;

defined( 'ABSPATH' ) || exit;

/**
 * Reads the built style schemas: the common schema and each block's own.
 */
class StyleSchema {

	/** Cached style schemas keyed by block slug, or null until loaded. */
	private static ?array $all_schemas = null;

	/**
	 * Returns a block's schema merged over the common schema.
	 *
	 * @param string $slug Block slug.
	 * @return array Style schema keyed by attribute.
	 */
	public static function for_block( string $slug ): array {
		$all = self::load();

		return array_merge( $all[ 'common' ] ?? [], $all[ $slug ] ?? [] );
	}

	/**
	 * Lists the attribute keys a block's style schema can turn into CSS.
	 *
	 * @param string $slug Block slug.
	 * @return string[] Attribute names, without schema settings.
	 */
	public static function attribute_keys( string $slug ): array {
		return array_values(
			array_filter(
				array_keys( self::for_block( $slug ) ),
				static fn( $key ): bool => ! str_starts_with( (string) $key, '$' ),
			),
		);
	}

	/**
	 * Loads the built style-schema.php once and caches it.
	 *
	 * @return array Schemas keyed by block slug, or [] when the file is missing.
	 */
	private static function load(): array {
		if ( null !== self::$all_schemas ) {
			return self::$all_schemas;
		}

		$path = GRIDPIXL_BLOCKS_ASSETS_PATH . 'blocks/style-schema.php';

		if ( ! file_exists( $path ) ) {
			self::$all_schemas = [];

			return self::$all_schemas;
		}

		$data              = include $path;
		self::$all_schemas = is_array( $data ) ? $data : [];

		return self::$all_schemas;
	}
}
