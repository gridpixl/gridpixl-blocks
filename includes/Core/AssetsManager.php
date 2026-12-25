<?php

namespace GridPixl\Blocks\Core;

use GridPixl\Blocks\Admin\Dashboard;
use GridPixl\Blocks\Traits\Singleton;

/**
 * Registers the block editor assets: the shared package script and stylesheet.
 * Front-end CSS is handled by PostStyles.
 */
final class AssetsManager {

	use Singleton;

	/**
	 * Hooks editor asset registration.
	 */
	public function init(): void {
		add_action( 'enqueue_block_editor_assets', [ $this, 'register_shared_assets' ] );
	}

	/**
	 * Registers the editor shared script and stylesheet.
	 */
	public function register_shared_assets(): void {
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
			'window.gridpixlStylePresets = ' . wp_json_encode( PresetManager::preset_options(), JSON_HEX_TAG ) . ';'
			. 'window.gridpixlPresetUrl = ' . wp_json_encode( Dashboard::route_url( '/design/presets/' ), JSON_HEX_TAG | JSON_UNESCAPED_SLASHES ) . ';'
			. 'window.gridpixlGlobalStyles = ' . wp_json_encode( GlobalStyles::editor_config(), JSON_HEX_TAG ) . ';',
			'before',
		);
	}
}
