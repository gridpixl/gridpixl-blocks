<?php

namespace GridPixl\Blocks;

use GridPixl\Blocks\Admin\Dashboard;
use GridPixl\Blocks\Contracts\HasHooks;
use GridPixl\Blocks\Core\BlockManager;
use GridPixl\Blocks\Core\GlobalStyles;
use GridPixl\Blocks\Core\PostAssets;
use GridPixl\Blocks\Core\PresetManager;
use GridPixl\Blocks\Core\SvgUploads;
use GridPixl\Blocks\Core\Upgrader;
use GridPixl\Blocks\Files\PostAssetsStorage;
use GridPixl\Blocks\Patterns\LocalPatternSource;
use GridPixl\Blocks\Patterns\Patterns;

defined( 'ABSPATH' ) || exit;

/**
 * Plugin bootstrap: checks requirements, creates the services with their dependencies and handles activation.
 * No other class creates a service or looks one up.
 */
final class Plugin implements HasHooks {

	/**
	 * Hooks the bootstrap and the activation/deactivation callbacks.
	 */
	public function register_hooks(): void {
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

		foreach ( $this->create_services() as $service ) {
			$service->register_hooks();
		}

		do_action( 'gridpixl_blocks_loaded' );
	}

	/**
	 * Creates every service once and passes each the services it depends on.
	 *
	 * @return HasHooks[] Services, in the order their hooks are added.
	 */
	private function create_services(): array {
		$storage       = new PostAssetsStorage();
		$global_styles = new GlobalStyles();
		$presets       = new PresetManager( $storage, $global_styles );
		$blocks        = new BlockManager( $presets, $global_styles );
		$post_assets   = new PostAssets( $storage, $presets );

		$services = [
			new Upgrader( $post_assets ),
			$blocks,
			$post_assets,
			$global_styles,
			$presets,
			new SvgUploads(),
			new Patterns( new LocalPatternSource() ),
		];

		if ( is_admin() ) {
			$services[] = new Dashboard( $blocks, $presets, $global_styles );
		}

		return $services;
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
	 * Activation callback: stops on an unsupported PHP version, otherwise fires the `gridpixl_blocks_activated` action.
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

		do_action( 'gridpixl_blocks_activated' );
	}

	/**
	 * Deactivation callback: fires the `gridpixl_blocks_deactivated` action.
	 */
	public function deactivate(): void {
		do_action( 'gridpixl_blocks_deactivated' );
	}
}
