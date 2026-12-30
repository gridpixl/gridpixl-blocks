<?php

namespace GridPixl\Blocks\Core;

use GridPixl\Blocks\Contracts\HasHooks;

defined( 'ABSPATH' ) || exit;

/**
 * Detects a plugin update, which WordPress does not announce to the updated plugin, by comparing the stored
 * version with the installed one, and then rebuilds the generated files.
 */
final class Upgrader implements HasHooks {

	/** Option holding the plugin version the site last ran as. */
	public const VERSION_OPTION = 'gridpixl_blocks_version';

	/**
	 * Creates the upgrader.
	 *
	 * @param PostAssets $post_assets Generated files to rebuild after an update.
	 */
	public function __construct( private readonly PostAssets $post_assets ) {}

	/**
	 * Hooks the check early on `init`, before the presets file is registered.
	 */
	public function register_hooks(): void {
		add_action( 'init', [ $this, 'maybe_upgrade' ], 5 );
	}

	/**
	 * Regenerates the assets when the installed version differs from the stored one, then stores the installed version.
	 */
	public function maybe_upgrade(): void {
		if ( get_option( self::VERSION_OPTION, '' ) === GRIDPIXL_BLOCKS_VERSION ) {
			return;
		}

		$this->post_assets->regenerate_all();

		update_option( self::VERSION_OPTION, GRIDPIXL_BLOCKS_VERSION );
	}
}
