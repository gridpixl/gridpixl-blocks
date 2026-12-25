<?php

namespace GridPixl\Blocks\Core;

use GridPixl\Blocks\Traits\Singleton;

/**
 * Registers the plugin's blocks and their block inserter category.
 */
final class BlockManager {

	use Singleton;

	/**
	 * Block folder names in inserter order. Blocks not listed here are registered after these.
	 */
	public const BLOCK_ORDER = [ 'container', 'heading', 'text', 'icon', 'image', 'button', 'list', 'list-item' ];

	/**
	 * Hooks category and block registration.
	 */
	public function init(): void {
		add_filter( 'block_categories_all', [ $this, 'register_category' ], 10 );
		add_action( 'init', [ $this, 'register_blocks' ], 10 );
	}

	/**
	 * Prepends the plugin's block category.
	 *
	 * @param  array  $categories  Registered block categories.
	 *
	 * @return array Categories with the plugin category first.
	 */
	public function register_category( array $categories ): array {
		return array_merge(
			[
				[
					'slug'  => 'gridpixl-blocks',
					'title' => __( 'GridPixl Blocks', 'gridpixl-blocks' ),
				],
			],
			$categories,
		);
	}

	/**
	 * Registers every built block from the generated blocks manifest, in the order of BLOCK_ORDER.
	 * The inserter lists blocks of a category in registration order, and the manifest itself is alphabetical.
	 */
	public function register_blocks(): void {
		$path = GRIDPIXL_BLOCKS_ASSETS_PATH . 'blocks/';

		wp_register_block_metadata_collection( $path, $path . 'blocks-manifest.php' );
		$files = \WP_Block_Metadata_Registry::get_collection_block_metadata_files( $path );
		$order = array_flip( self::BLOCK_ORDER );

		// Listed blocks first, in list order; any other block keeps its manifest order after them.
		usort(
			$files,
			static fn( string $a, string $b ): int
				=> ( $order[ basename( dirname( $a ) ) ] ?? PHP_INT_MAX ) <=> ( $order[ basename( dirname( $b ) ) ] ?? PHP_INT_MAX ),
		);

		foreach ( $files as $file ) {
			register_block_type_from_metadata( $file );
		}
	}
}
