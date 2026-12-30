<?php

namespace GridPixl\Blocks\Core;

use GridPixl\Blocks\Admin\AdminPage;
use GridPixl\Blocks\Contracts\HasHooks;

defined( 'ABSPATH' ) || exit;

/**
 * Registers the plugin's blocks and their block inserter category.
 */
final class BlockManager implements HasHooks {

	/**
	 * Block folder names in inserter order. Blocks not listed here are registered after these.
	 */
	public const BLOCK_ORDER = [ 'container', 'heading', 'text', 'icon', 'image', 'button', 'list', 'list-item', 'counter' ];

	/**
	 * Creates the block manager.
	 *
	 * @param PresetManager $presets       Presets offered in the editor.
	 * @param GlobalStyles  $global_styles Global colors and fonts offered in the editor.
	 */
	public function __construct(
		private readonly PresetManager $presets,
		private readonly GlobalStyles $global_styles,
	) {}

	/**
	 * Hooks category and block registration.
	 */
	public function register_hooks(): void {
		add_filter( 'block_categories_all', [ $this, 'register_category' ], 10 );
		add_action( 'init', [ $this, 'register_blocks' ], 10 );

		add_action( 'enqueue_block_editor_assets', [ $this, 'register_editor_assets' ] );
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

	/**
	 * Registers the shared editor script and stylesheet, and hands the presets and global styles to the script.
	 */
	public function register_editor_assets(): void {
		$shared_asset = require GRIDPIXL_BLOCKS_ASSETS_PATH . 'shared/index.asset.php';

		wp_register_style(
			'gridpixl-blocks-shared',
			GRIDPIXL_BLOCKS_ASSETS . 'shared/index.css',
			[],
			$shared_asset[ 'version' ],
		);

		wp_register_script(
			'gridpixl-blocks-shared',
			GRIDPIXL_BLOCKS_ASSETS . 'shared/index.js',
			$shared_asset[ 'dependencies' ],
			$shared_asset[ 'version' ],
			true,
		);

		// presets for the preset picker, the admin link to edit one, and the global colors and fonts for the
		// color and font controls.
		wp_add_inline_script(
			'gridpixl-blocks-shared',
			'window.gridpixlStylePresets = ' . wp_json_encode( $this->presets->preset_options(), JSON_HEX_TAG ) . ';'
			. 'window.gridpixlPresetUrl = ' . wp_json_encode( AdminPage::route_url( '/design/presets/' ), JSON_HEX_TAG | JSON_UNESCAPED_SLASHES ) . ';'
			. 'window.gridpixlGlobalStyles = ' . wp_json_encode( $this->global_styles->editor_config(), JSON_HEX_TAG ) . ';',
			'before',
		);
	}
}
