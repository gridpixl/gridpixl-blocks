<?php

namespace GridPixl\Blocks\Core;

use GridPixl\Blocks\Admin\AdminPage;
use GridPixl\Blocks\Assets\Css\StyleSchema;
use GridPixl\Blocks\Assets\PresetCompiler;
use GridPixl\Blocks\Contracts\HasHooks;
use GridPixl\Blocks\Files\PostAssetsStorage;
use WP_Block_Type_Registry;

defined( 'ABSPATH' ) || exit;

/**
 * Stores the preset data, which is the default Style tab values of each block type plus named presets, and compiles it
 * with the global color and font variables and the shared base stylesheet, which has the default styles of every block, to one CSS file. Its rules weigh one class
 * and the file loads before every block's own CSS, so a block's own Style tab values win.
 */
final class PresetManager implements HasHooks {

	/** Most presets one block type can have. */
	private const MAX_PRESETS = 30;

	/**
	 * Option holding the preset data, keyed by block slug:
	 * [ 'style' => default values, 'children' => [ child slug => values ], 'presets' => [ [ 'id' => …, 'name' => …, 'style' => values, 'children' => … ] ] ].
	 * Values are in the same shape as block attributes.
	 */
	public const OPTION = 'gridpixl_preset_data';

	/** Source key of the generated stylesheet (global.min.css in the uploads folder): base styles, global variables and presets. */
	public const SOURCE = 'global';

	/** Style handle of the generated stylesheet. */
	public const HANDLE = 'gridpixl-blocks-global';

	/** Style handle of the base stylesheet alone. */
	private const BASE_HANDLE = 'gridpixl-blocks-base';

	/** Base stylesheet shipped with the plugin: shared rules and the default styles of every block. */
	private const BASE_FILE = 'css/base.min.css';

	/**
	 * Creates the preset manager.
	 *
	 * @param PostAssetsStorage $storage       Generated files.
	 * @param GlobalStyles      $global_styles Global colors and fonts, compiled into the same file.
	 */
	public function __construct(
		private readonly PostAssetsStorage $storage,
		private readonly GlobalStyles $global_styles,
	) {}

	/**
	 * Registers the setting and the stylesheet, and rebuilds the stylesheet when the preset data changes.
	 */
	public function register_hooks(): void {
		add_action( 'init', [ $this, 'register_setting' ] );
		add_action( 'init', [ $this, 'register_style' ], 20 );
		add_action( 'enqueue_block_assets', [ $this, 'enqueue_in_editors' ] );

		add_action( 'update_option_' . self::OPTION, [ $this, 'build_css' ] );
		add_action( 'add_option_' . self::OPTION, [ $this, 'build_css' ] );
		add_action( 'update_option_' . GlobalStyles::OPTION, [ $this, 'build_css' ] );
		add_action( 'add_option_' . GlobalStyles::OPTION, [ $this, 'build_css' ] );
		add_action( 'deleted_option', [ $this, 'on_option_deleted' ] );
	}

	/**
	 * Registers the option for the REST API (/wp/v2/settings), editable by users who can manage options.
	 */
	public function register_setting(): void {
		register_setting(
			'options',
			self::OPTION,
			[
				'type'              => 'object',
				'default'           => [],
				'sanitize_callback' => [ $this, 'sanitize' ],
				'show_in_rest'      => [
					'schema' => [
						'type'                 => 'object',
						'additionalProperties' => [ 'type' => 'object' ],
					],
				],
			],
		);
	}

	/**
	 * Registers the stylesheet, building it first when missing.
	 */
	public function register_style(): void {
		if ( ! $this->storage->exists( self::SOURCE, 'css' ) ) {
			$this->build_css();
		}

		if ( ! $this->storage->exists( self::SOURCE, 'css' ) ) {
			return;
		}

		wp_register_style(
			self::HANDLE,
			$this->storage->url( self::SOURCE, 'css' ),
			[],
			(string) $this->storage->mtime( self::SOURCE, 'css' ),
		);
	}

	/**
	 * Loads the stylesheet in the block editors. The GridPixl admin page gets the base styles only, because the Design screens
	 * preview their own, unsaved values.
	 * On the front end PostAssets loads it only on pages that use plugin blocks.
	 */
	public function enqueue_in_editors(): void {
		if ( ! is_admin() ) {
			return;
		}

		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

		if ( $screen && AdminPage::SCREEN_ID === $screen->id ) {
			wp_enqueue_style( self::BASE_HANDLE, GRIDPIXL_BLOCKS_ASSETS . self::BASE_FILE, [], GRIDPIXL_BLOCKS_VERSION );

			return;
		}

		if ( '' !== $this->handle() ) {
			wp_enqueue_style( self::HANDLE );
		}
	}

	/**
	 * Returns the style handle to depend on, or '' when the stylesheet could not be built.
	 *
	 * @return string Registered style handle, or ''.
	 */
	public function handle(): string {
		return wp_style_is( self::HANDLE, 'registered' ) ? self::HANDLE : '';
	}

	/**
	 * Returns the saved preset data.
	 *
	 * @return array Style values keyed by block slug.
	 */
	public function get(): array {
		$value = get_option( self::OPTION, [] );

		return is_array( $value ) ? $value : [];
	}

	/**
	 * Lists the presets of each block type for the block editor's preset picker.
	 *
	 * @return object Lists of [ 'id' => …, 'name' => … ] keyed by block slug; block types without presets are left out.
	 */
	public function preset_options(): object {
		$options = [];

		foreach ( $this->get() as $slug => $entry ) {
			foreach ( (array) ( $entry[ 'presets' ] ?? [] ) as $preset ) {
				if ( is_array( $preset ) && isset( $preset[ 'id' ], $preset[ 'name' ] ) ) {
					$options[ $slug ][] = [
						'id'   => (string) $preset[ 'id' ],
						'name' => (string) $preset[ 'name' ],
					];
				}
			}
		}

		return (object) $options;
	}

	/**
	 * Keeps values of registered plugin blocks only, limited to attributes the style schema can output.
	 * Values are validated when the CSS is generated.
	 *
	 * @param mixed $value Submitted preset data.
	 * @return array Sanitized preset data keyed by block slug; blocks without a style or presets are dropped.
	 */
	public function sanitize( $value ): array {
		if ( ! is_array( $value ) ) {
			return [];
		}

		$clean = [];

		foreach ( $value as $slug => $entry ) {
			$slug = (string) $slug;

			if ( 1 !== preg_match( '/^[a-z0-9-]+$/', $slug )
			     || ! WP_Block_Type_Registry::get_instance()->is_registered( 'gridpixl/' . $slug )
			     || ! is_array( $entry ) ) {
				continue;
			}

			$style    = $this->sanitize_style( $slug, $entry[ 'style' ] ?? [] );
			$children = $this->sanitize_children( $entry[ 'children' ] ?? [] );
			$presets  = $this->sanitize_presets( $slug, $entry[ 'presets' ] ?? [] );

			if ( ! empty( $style ) || ! empty( $children ) || ! empty( $presets ) ) {
				$clean[ $slug ] = array_filter(
					[
						'style'    => $style,
						'children' => $children,
						'presets'  => $presets,
					],
				);
			}
		}

		return $clean;
	}

	/**
	 * Keeps the style values, normal and hover, that a block's style schema can output.
	 *
	 * @param string $slug   Block slug.
	 * @param mixed  $values Submitted style values.
	 * @return array Allowed style values.
	 */
	private function sanitize_style( string $slug, $values ): array {
		if ( ! is_array( $values ) ) {
			return [];
		}

		$keys    = array_flip( StyleSchema::attribute_keys( $slug ) );
		$allowed = array_intersect_key( $values, $keys );
		$hover   = is_array( $values[ 'hover' ] ?? null ) ? array_intersect_key( $values[ 'hover' ], $keys ) : [];

		if ( ! empty( $hover ) ) {
			$allowed[ 'hover' ] = $hover;
		}

		return $allowed;
	}

	/**
	 * Keeps the style values of child blocks, such as the Text and Icon inside a Button.
	 *
	 * @param mixed $children Submitted values keyed by child block slug, or by slug and part (`{slug}.{part}`).
	 * @return array Allowed style values of registered plugin blocks, with the same keys; empty ones are dropped.
	 */
	private function sanitize_children( $children ): array {
		if ( ! is_array( $children ) ) {
			return [];
		}

		$clean = [];

		foreach ( $children as $key => $values ) {
			$key  = (string) $key;
			$slug = PresetCompiler::child_slug( $key );

			if ( '' === $slug || ! WP_Block_Type_Registry::get_instance()->is_registered( 'gridpixl/' . $slug ) ) {
				continue;
			}

			$style = $this->sanitize_style( $slug, $values );

			if ( ! empty( $style ) ) {
				$clean[ $key ] = $style;
			}
		}

		return $clean;
	}

	/**
	 * Keeps valid presets: a unique id, a name and style values. A preset may have no style values yet.
	 *
	 * @param string $slug    Block slug.
	 * @param mixed  $presets Submitted presets.
	 * @return array Presets as [ 'id' => …, 'name' => …, 'style' => … ] entries, in the submitted order.
	 */
	private function sanitize_presets( string $slug, $presets ): array {
		if ( ! is_array( $presets ) ) {
			return [];
		}

		$clean = [];

		foreach ( $presets as $preset ) {
			if ( ! is_array( $preset ) || count( $clean ) >= self::MAX_PRESETS ) {
				continue;
			}

			$id = is_string( $preset[ 'id' ] ?? null ) ? $preset[ 'id' ] : '';

			if ( '' === PresetCompiler::preset_class( $id ) || isset( $clean[ $id ] ) ) {
				continue;
			}

			$name = trim( mb_substr( sanitize_text_field( is_string( $preset[ 'name' ] ?? null ) ? $preset[ 'name' ] : '' ), 0, 60 ) );

			$clean[ $id ] = array_filter(
				[
					'id'    => $id,
					'name'  => '' !== $name ? $name : __( 'Style', 'gridpixl-blocks' ),
					'style'    => $this->sanitize_style( $slug, $preset[ 'style' ] ?? [] ),
					'children' => $this->sanitize_children( $preset[ 'children' ] ?? [] ),
				],
				static fn( $field ) => [] !== $field,
			);
		}

		return array_values( $clean );
	}

	/**
	 * Rebuilds the CSS file when the preset data or the global styles option is deleted.
	 *
	 * @param string $option Name of the deleted option.
	 */
	public function on_option_deleted( string $option ): void {
		if ( self::OPTION === $option || GlobalStyles::OPTION === $option ) {
			$this->build_css();
		}
	}

	/**
	 * Compiles the base styles, global variables and preset data to the CSS file, or deletes the file when there is no CSS.
	 */
	public function build_css(): void {
		$preset_data = $this->get();
		$css         = $this->base_css() . $this->global_styles->css() . ( empty( $preset_data ) ? '' : PresetCompiler::compile( $preset_data ) );

		$this->storage->save_or_delete( self::SOURCE, 'css', $css );
	}

	/**
	 * Reads the base stylesheet.
	 *
	 * @return string CSS, or '' when the file is missing.
	 */
	private function base_css(): string {
		$file = GRIDPIXL_BLOCKS_ASSETS_PATH . self::BASE_FILE;

		return file_exists( $file ) ? (string) file_get_contents( $file ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local plugin file.
	}
}
