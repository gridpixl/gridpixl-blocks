<?php

namespace GridPixl\Blocks\Admin;

use GridPixl\Blocks\Contracts\HasHooks;
use GridPixl\Blocks\Core\BlockManager;
use GridPixl\Blocks\Core\GlobalStyles;
use GridPixl\Blocks\Core\PresetManager;
use WP_Block_Editor_Context;
use WP_Block_Type_Registry;

defined( 'ABSPATH' ) || exit;

/**
 * The GridPixl admin menu and its single admin page. The page is one React app, built into `assets/dashboard/`; its
 * screens (Welcome, Design and the presets) are routes after the `#` in the URL, so this class only mounts the app
 * and hands it its data.
 */
final class Dashboard implements HasHooks {

	/** Script and style handle of the admin app. */
	private const HANDLE = 'gridpixl-dashboard';

	/**
	 * Creates the dashboard.
	 *
	 * @param BlockManager  $blocks        Owner of the shared editor assets.
	 * @param PresetManager $presets       Preset data the app edits.
	 * @param GlobalStyles  $global_styles Global colors and fonts the app edits.
	 */
	public function __construct(
		private readonly BlockManager $blocks,
		private readonly PresetManager $presets,
		private readonly GlobalStyles $global_styles,
	) {}

	/**
	 * Hooks the menu and the page assets.
	 */
	public function register_hooks(): void {
		add_action( 'admin_menu', [ $this, 'register_menu' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue' ] );
	}

	/**
	 * Adds the GridPixl top-level menu. Its submenu items are links to routes of the same page.
	 */
	public function register_menu(): void {
		add_menu_page(
			__( 'GridPixl', 'gridpixl-blocks' ),
			__( 'GridPixl', 'gridpixl-blocks' ),
			'manage_options',
			AdminPage::SLUG,
			[ $this, 'render' ],
			'dashicons-layout',
			58,
		);

		// Names the automatic first submenu item; the app opens its Home route.
		add_submenu_page(
			AdminPage::SLUG,
			__( 'GridPixl', 'gridpixl-blocks' ),
			__( 'Home', 'gridpixl-blocks' ),
			'manage_options',
			AdminPage::SLUG,
			[ $this, 'render' ],
		);

		// A slug that is a URL is used as the link as it is, so these items open routes of the app.
		add_submenu_page(
			AdminPage::SLUG,
			__( 'Design', 'gridpixl-blocks' ),
			__( 'Design', 'gridpixl-blocks' ),
			'manage_options',
			'admin.php?page=' . AdminPage::SLUG . '#/design',
			'',
		);

		add_submenu_page(
			AdminPage::SLUG,
			__( 'Settings', 'gridpixl-blocks' ),
			__( 'Settings', 'gridpixl-blocks' ),
			'manage_options',
			'admin.php?page=' . AdminPage::SLUG . '#/settings',
			'',
		);
	}

	/**
	 * Prints the mount point of the app. Its class carries the base styles of the app.
	 */
	public function render(): void {
		echo '<div id="gridpixl-dashboard" class="gpb-dashboard-app"></div>';
	}

	/**
	 * Loads the block editor scripts and styles the Design screens need, the app and its data.
	 *
	 * @param string $hook Current admin page hook suffix.
	 */
	public function enqueue( string $hook ): void {
		if ( AdminPage::SCREEN_ID !== $hook ) {
			return;
		}

		$this->blocks->register_editor_assets();

		wp_enqueue_media();

		foreach ( [ 'wp-components', 'wp-block-editor', 'wp-edit-blocks', 'wp-editor', 'gridpixl-blocks-shared' ] as $style ) {
			wp_enqueue_style( $style );
		}

		// The editor scripts of the plugin's blocks must register the blocks before the app runs.
		$block_names = [];
		$script_deps = [ 'wp-editor' ];

		foreach ( WP_Block_Type_Registry::get_instance()->get_all_registered() as $name => $block_type ) {
			if ( ! str_starts_with( $name, 'gridpixl/' ) ) {
				continue;
			}

			$block_names[] = $name;

			foreach ( (array) $block_type->editor_script_handles as $script_handle ) {
				wp_enqueue_script( $script_handle );
				$script_deps[] = $script_handle;
			}
		}

		$asset_file = GRIDPIXL_BLOCKS_ASSETS_PATH . 'dashboard/index.asset.php';

		if ( ! file_exists( $asset_file ) ) {
			return;
		}

		$asset = require $asset_file;

		wp_enqueue_script(
			self::HANDLE,
			GRIDPIXL_BLOCKS_ASSETS . 'dashboard/index.js',
			array_values( array_unique( array_merge( $asset[ 'dependencies' ], $script_deps ) ) ),
			$asset[ 'version' ],
			true,
		);
		wp_set_script_translations( self::HANDLE, 'gridpixl-blocks' );

		wp_enqueue_style(
			self::HANDLE,
			GRIDPIXL_BLOCKS_ASSETS . 'dashboard/index.css',
			[ 'wp-components', 'wp-block-editor', 'gridpixl-blocks-shared' ],
			$asset[ 'version' ],
		);

		// Inter, bundled in assets/fonts (Latin, variable weight). The family has its own name so it never clashes with
		// a font the user adds from the font library.
		wp_add_inline_style(
			self::HANDLE,
			sprintf(
				'@font-face{font-display:swap;font-family:"GridPixl Inter";font-style:normal;font-weight:100 900;src:url("%s") format("woff2")}',
				esc_url( GRIDPIXL_BLOCKS_ASSETS . 'fonts/Inter-Variable.woff2' ),
			),
		);

		$settings = get_block_editor_settings(
			[
				'allowedBlockTypes' => $block_names,
				'hasFixedToolbar'   => true,
			],
			new WP_Block_Editor_Context( [ 'name' => 'gridpixl/dashboard' ] ),
		);

		// Block definitions from block.json, which the block scripts register against, and the block categories.
		wp_add_inline_script(
			'wp-blocks',
			'wp.blocks.unstable__bootstrapServerSideBlockDefinitions(' . wp_json_encode( get_block_editor_server_block_settings(), JSON_HEX_TAG | JSON_UNESCAPED_SLASHES ) . ');'
			. sprintf( 'wp.blocks.setCategories( %s );', wp_json_encode( $settings[ 'blockCategories' ] ?? [], JSON_HEX_TAG | JSON_UNESCAPED_SLASHES ) ),
		);

		wp_add_inline_script(
			self::HANDLE,
			'window.gridpixlDashboard = ' . wp_json_encode(
				[
					'settings'   => $settings,
					'presetData' => (object) $this->presets->get(),
					'globals'    => $this->global_styles->editor_config(),
					'blockOrder' => BlockManager::BLOCK_ORDER,
					'version'    => GRIDPIXL_BLOCKS_VERSION,
					'newPageUrl' => admin_url( 'post-new.php?post_type=page' ),
				],
			) . ';',
			'before',
		);
	}
}
