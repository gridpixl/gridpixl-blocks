<?php

namespace GridPixl\Blocks;


use GridPixl\Blocks\Admin\Dashboard;
use GridPixl\Blocks\Core\AssetsManager;
use GridPixl\Blocks\Core\BlockManager;
use GridPixl\Blocks\Core\GlobalStyles;
use GridPixl\Blocks\Core\PresetManager;
use GridPixl\Blocks\Core\PostStyles;
use GridPixl\Blocks\Core\SvgUploads;
use GridPixl\Blocks\Patterns\Patterns;
use GridPixl\Blocks\Traits\Singleton;

defined( 'ABSPATH' ) || exit;

/**
 * Plugin bootstrap: checks requirements, boots the core services and handles activation.
 */
final class Plugin {

	use Singleton;

	/**
	 * Hooks the bootstrap and the activation/deactivation callbacks.
	 */
	public function init(): void {
		add_action( 'plugins_loaded', [ $this, 'bootstrap' ] );

		register_activation_hook( GRIDPIXL_BLOCKS_FILE, [ $this, 'activate' ] );
		register_deactivation_hook( GRIDPIXL_BLOCKS_FILE, [ $this, 'deactivate' ] );
	}

	/**
	 * Boots the core services, or shows an admin notice when PHP is too old.
	 */
	public function bootstrap(): void {
		if ( ! $this->is_php_compatible() ) {
			add_action( 'admin_notices', [ $this, 'incompatible_php_notice' ] );

			return;
		}

		BlockManager::instance();
		AssetsManager::instance();
		PostStyles::instance();
		GlobalStyles::instance();
		PresetManager::instance();
		SvgUploads::instance();
		Patterns::instance();

		if ( is_admin() ) {
			Dashboard::instance();
		}

		do_action( 'gridpixl_blocks_loaded' );
	}

	/**
	 * Checks whether the running PHP version meets the plugin minimum.
	 *
	 * @return bool True when PHP is at least GRIDPIXL_BLOCKS_MIN_PHP.
	 */
	public function is_php_compatible(): bool {
		return version_compare( PHP_VERSION, GRIDPIXL_BLOCKS_MIN_PHP, '>=' );
	}

	/**
	 * Prints an admin error notice about the unsupported PHP version.
	 */
	public function incompatible_php_notice(): void {
		printf(
			'<div class="notice notice-error"><p>%s</p></div>',
			sprintf(
			/* translators: 1: Plugin name, 2: Required PHP version, 3: Current PHP version */
				esc_html__(
					'%1$s requires PHP version %2$s or higher. Your current version is %3$s.',
					'gridpixl-blocks',
				),
				'<strong>' . esc_html__( 'GridPixl Blocks', 'gridpixl-blocks' ) . '</strong>',
				'<code>' . esc_html( GRIDPIXL_BLOCKS_MIN_PHP ) . '</code>',
				'<code>' . esc_html( PHP_VERSION ) . '</code>',
			),
		);
	}

	/**
	 * Activation callback: stops on an unsupported PHP version, otherwise stores activation data.
	 */
	public function activate(): void {
		if ( ! $this->is_php_compatible() ) {
			deactivate_plugins( GRIDPIXL_BLOCKS_BASENAME );
			wp_die(
				sprintf(
				/* translators: %s: Required PHP version */
					esc_html__( 'GridPixl Blocks requires PHP version %s or higher.', 'gridpixl-blocks' ),
					esc_html( GRIDPIXL_BLOCKS_MIN_PHP ),
				),
				esc_html__( 'Plugin Activation Error', 'gridpixl-blocks' ),
				[ 'back_link' => true ],
			);
		}

		$this->store_activation_data();

		do_action( 'gridpixl_blocks_activated' );
	}

	/**
	 * Deactivation callback: fires the `gridpixl_blocks_deactivated` action.
	 */
	public function deactivate(): void {
		do_action( 'gridpixl_blocks_deactivated' );
	}

	/**
	 * Saves the first activation time and the current version to the plugin option.
	 */
	public function store_activation_data(): void {
		$data = get_option( 'gridpixl_blocks_data', [] );

		$data[ 'activated_at' ] = $data[ 'activated_at' ] ?? time();
		$data[ 'version' ]      = GRIDPIXL_BLOCKS_VERSION;

		update_option( 'gridpixl_blocks_data', $data );
	}
}
