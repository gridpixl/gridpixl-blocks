<?php

namespace GridPixl\Blocks\Core;

use GridPixl\Blocks\Assets\BlockParser;
use GridPixl\Blocks\Assets\CssCompiler;
use GridPixl\Blocks\Assets\JsCompiler;
use GridPixl\Blocks\Contracts\HasHooks;
use GridPixl\Blocks\Files\PostAssetsStorage;
use WP_Block_Patterns_Registry;
use WP_Block_Template;
use WP_Post;

defined( 'ABSPATH' ) || exit;

/**
 * Compiles block CSS and scripts into one file each per content source and loads the files of every source shown on a page.
 * Sources: posts of any type (including synced patterns and site-editor templates), theme templates, theme patterns and block widgets.
 */
final class PostAssets implements HasHooks {

	/** Post meta set to `none` when a post has plugin blocks but they produced no CSS or script; absent otherwise. */
	public const META_KEY = '_gridpixl_blocks_assets';

	/** Option mapping source keys without a post to the hash of their content, with `-none` added when they produced no files. */
	public const SOURCES_OPTION = 'gridpixl_blocks_asset_sources';

	/** Marker of a plugin block in serialized content. */
	private const BLOCK_MARKER = '<!-- wp:gridpixl/';

	/** Stored value of a source that was compiled and produced no CSS or script. */
	private const NO_FILES = 'none';

	/** Priority of loading files in <head>: after theme styles, whose rules of equal specificity would win otherwise. */
	private const ENQUEUE_PRIORITY = 100;

	/** Sources already handled in this request, keyed by handle. */
	private array $handled = [];

	/** Callbacks that load the files of blocks rendered before ENQUEUE_PRIORITY, as in block themes; null once it has run. */
	private ?array $waiting = [];

	/**
	 * Creates the post assets service.
	 *
	 * @param PostAssetsStorage $storage Generated files.
	 * @param PresetManager     $presets Owner of the shared stylesheet, which loads before a source's own files.
	 */
	public function __construct(
		private readonly PostAssetsStorage $storage,
		private readonly PresetManager $presets,
	) {}

	/**
	 * Hooks compiling on save and loading on the front end.
	 */
	public function register_hooks(): void {
		add_action( 'save_post', [ $this, 'compile_on_save' ], 20, 2 );
		add_action( 'after_delete_post', [ $this, 'delete_post_css' ], 10, 1 );
		add_action( 'rest_api_init', [ $this, 'register_routes' ] );

		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_page_sources' ], self::ENQUEUE_PRIORITY );
		add_filter( 'render_block_data', [ $this, 'enqueue_rendered_source' ] );
		add_filter( 'the_content', [ $this, 'enqueue_current_post' ], 1 );
	}

	/**
	 * Registers the REST route of the Settings page.
	 */
	public function register_routes(): void {
		register_rest_route(
			'gridpixl-blocks/v1',
			'/regenerate',
			[
				'methods'             => 'POST',
				'callback'            => [ $this, 'regenerate' ],
				'permission_callback' => static fn(): bool => current_user_can( 'manage_options' ),
			],
		);
	}

	/**
	 * REST callback: regenerates all assets.
	 *
	 * @return array Result, e.g. [ 'success' => true ].
	 */
	public function regenerate(): array {
		$this->regenerate_all();

		return [ 'success' => true ];
	}

	/**
	 * Deletes every generated CSS and script file and the build records of posts and other sources, so pages and
	 * the presets file are built again the next time they are needed and always match the installed plugin code.
	 */
	public function regenerate_all(): void {
		$this->storage->delete_all();

		delete_post_meta_by_key( self::META_KEY );
		delete_option( self::SOURCES_OPTION );
	}

	/**
	 * Compiles a saved post's CSS, or removes it when no plugin blocks remain.
	 *
	 * @param int     $post_id Post ID.
	 * @param WP_Post $post    Saved post.
	 */
	public function compile_on_save( int $post_id, WP_Post $post ): void {
		if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
			return;
		}

		$this->compile_post( $post_id, (string) $post->post_content );
	}

	/**
	 * Deletes the CSS file of a deleted post.
	 *
	 * @param int $post_id Post ID.
	 */
	public function delete_post_css( int $post_id ): void {
		$this->storage->delete( $post_id, 'css' );
		$this->storage->delete( $post_id, 'js' );
	}

	/**
	 * Loads the CSS of sources known before the page renders: the main query's posts and the synced
	 * patterns they use, the current block template, block widgets, and blocks that already rendered.
	 */
	public function enqueue_page_sources(): void {
		global $wp_query, $_wp_current_template_id;

		foreach ( (array) ( $wp_query->posts ?? [] ) as $post ) {
			if ( $post instanceof WP_Post ) {
				$this->enqueue_post( $post->ID );
				$this->enqueue_synced_patterns( (string) $post->post_content );
			}
		}

		if ( is_string( $_wp_current_template_id ) && '' !== $_wp_current_template_id ) {
			$this->enqueue_template( get_block_template( $_wp_current_template_id, 'wp_template' ) );
		}

		$this->enqueue_widgets();

		$waiting       = $this->waiting ?? [];
		$this->waiting = null;

		foreach ( $waiting as $enqueue ) {
			$enqueue();
		}
	}

	/**
	 * Runs a callback that loads files once the theme's styles are enqueued: right away, or later in enqueue_page_sources().
	 *
	 * @param callable $enqueue Callback without arguments.
	 */
	private function after_theme_styles( callable $enqueue ): void {
		if ( null === $this->waiting ) {
			$enqueue();
		} else {
			$this->waiting[] = $enqueue;
		}
	}

	/**
	 * Loads the CSS of a synced pattern, template part or theme pattern as it renders.
	 *
	 * @param array $block Parsed block about to render.
	 * @return array The block, unchanged.
	 */
	public function enqueue_rendered_source( array $block ): array {
		$attrs = $block[ 'attrs' ] ?? [];

		switch ( $block[ 'blockName' ] ?? '' ) {
			case 'core/block':
				$this->enqueue_post( absint( $attrs[ 'ref' ] ?? 0 ) );
				break;

			case 'core/template-part':
				if ( ! empty( $attrs[ 'slug' ] ) ) {
					$theme = ! empty( $attrs[ 'theme' ] ) ? $attrs[ 'theme' ] : get_stylesheet();
					$this->enqueue_template( get_block_template( $theme . '//' . $attrs[ 'slug' ], 'wp_template_part' ) );
				}
				break;

			case 'core/pattern':
				$pattern = ! empty( $attrs[ 'slug' ] ) ? WP_Block_Patterns_Registry::get_instance()->get_registered( $attrs[ 'slug' ] ) : null;

				if ( is_array( $pattern ) && is_string( $pattern[ 'content' ] ?? null ) ) {
					$this->enqueue_content( 'pattern-' . substr( md5( $attrs[ 'slug' ] ), 0, 12 ), $pattern[ 'content' ] );
				}
				break;
		}

		return $block;
	}

	/**
	 * Loads the CSS of the post whose content is being rendered, e.g. in a query loop.
	 *
	 * @param string $content Post content.
	 * @return string The content, unchanged.
	 */
	public function enqueue_current_post( $content ) {
		$post_id = get_the_ID();

		if ( $post_id ) {
			$this->enqueue_post( (int) $post_id );
		}

		return $content;
	}

	/**
	 * Builds a post's CSS file when it is missing or outdated, and loads it. A preview gets the CSS of its unsaved content instead.
	 *
	 * @param int $post_id Post ID.
	 */
	private function enqueue_post( int $post_id ): void {
		if ( $post_id <= 0 || isset( $this->handled[ 'post-' . $post_id ] ) ) {
			return;
		}

		$this->handled[ 'post-' . $post_id ] = true;

		$preview = $this->preview_content( $post_id );

		if ( null !== $preview ) {
			$this->after_theme_styles( fn() => $this->enqueue_preview( $post_id, $preview ) );

			return;
		}

		$content = (string) get_post_field( 'post_content', $post_id );

		if ( ! str_contains( $content, self::BLOCK_MARKER ) ) {
			return;
		}

		$stored = (string) get_post_meta( $post_id, self::META_KEY, true );

		if ( ! $this->is_current( $stored, $post_id ) ) {
			$this->compile_post( $post_id, $content );
		}

		$this->after_theme_styles( fn() => $this->enqueue_file( $post_id ) );
	}

	/**
	 * Returns the content shown for a post in its preview, which can hold unsaved changes.
	 *
	 * @param int $post_id Post ID.
	 * @return string|null Block markup, or null when the request is not a preview of this post.
	 */
	private function preview_content( int $post_id ): ?string {
		global $wp_query;

		if ( ! is_preview() ) {
			return null;
		}

		// WordPress puts the autosaved content into the main query's post only.
		$post = $wp_query->posts[0] ?? null;

		return $post instanceof WP_Post && $post->ID === $post_id ? (string) $post->post_content : null;
	}

	/**
	 * Prints the CSS and script of previewed content in the page. No file is written, so the live post keeps its own.
	 *
	 * @param int    $post_id Post ID.
	 * @param string $content Block markup.
	 */
	private function enqueue_preview( int $post_id, string $content ): void {
		if ( ! str_contains( $content, self::BLOCK_MARKER ) ) {
			return;
		}

		$this->enqueue_shared_style();

		$blocks = BlockParser::parse( $content );
		$handle = 'gridpixl-blocks-post-' . $post_id;
		$css    = ( new CssCompiler( $blocks ) )->compile();
		$js     = ( new JsCompiler( $blocks ) )->compile();

		if ( '' !== $css ) {
			wp_register_style( $handle, false, [], GRIDPIXL_BLOCKS_VERSION );
			wp_enqueue_style( $handle );
			wp_add_inline_style( $handle, $css );
		}

		if ( '' !== $js ) {
			wp_register_script( $handle, false, [], GRIDPIXL_BLOCKS_VERSION, [ 'in_footer' => true ] );
			wp_enqueue_script( $handle );
			wp_add_inline_script( $handle, $js );
		}
	}

	/**
	 * Loads the CSS of a block template or template part: its post when customized, else the theme file content.
	 *
	 * @param WP_Block_Template|null $template Template, or null when not found.
	 */
	private function enqueue_template( $template ): void {
		if ( ! $template instanceof WP_Block_Template ) {
			return;
		}

		if ( ! empty( $template->wp_id ) ) {
			$this->enqueue_post( (int) $template->wp_id );

			return;
		}

		if ( is_string( $template->content ) ) {
			$this->enqueue_content( 'template-' . substr( md5( $template->id ), 0, 12 ), $template->content );
		}
	}

	/**
	 * Loads the CSS of block widgets, compiled together as one source.
	 */
	private function enqueue_widgets(): void {
		$content = '';

		foreach ( (array) get_option( 'widget_block', [] ) as $widget ) {
			if ( is_array( $widget ) && is_string( $widget[ 'content' ] ?? null ) ) {
				$content .= $widget[ 'content' ];
			}
		}

		$this->enqueue_content( 'widgets', $content );
	}

	/**
	 * Loads the CSS of the synced patterns referenced in block content.
	 *
	 * @param string $content Block markup.
	 */
	private function enqueue_synced_patterns( string $content ): void {
		if ( ! str_contains( $content, '<!-- wp:block ' ) ) {
			return;
		}

		foreach ( parse_blocks( $content ) as $block ) {
			$this->enqueue_synced_patterns_in( $block );
		}
	}

	/**
	 * Walks a parsed block tree and loads the CSS of every synced pattern it references.
	 *
	 * @param array $block Parsed block.
	 */
	private function enqueue_synced_patterns_in( array $block ): void {
		if ( 'core/block' === ( $block[ 'blockName' ] ?? '' ) ) {
			$this->enqueue_post( absint( $block[ 'attrs' ][ 'ref' ] ?? 0 ) );
		}

		foreach ( $block[ 'innerBlocks' ] ?? [] as $inner ) {
			$this->enqueue_synced_patterns_in( $inner );
		}
	}

	/**
	 * Builds the files of a source without a post when its content changed, and loads them.
	 *
	 * @param string $key     Source key, e.g. template-ab12cd.
	 * @param string $content Block markup of the source.
	 */
	private function enqueue_content( string $key, string $content ): void {
		if ( isset( $this->handled[ $key ] ) ) {
			return;
		}

		$this->handled[ $key ] = true;

		if ( ! str_contains( $content, self::BLOCK_MARKER ) ) {
			return;
		}

		$sources = (array) get_option( self::SOURCES_OPTION, [] );
		$hash    = substr( md5( $content ), 0, 12 );
		$stored  = (string) ( $sources[ $key ] ?? '' );

		if ( $stored !== $hash . '-' . self::NO_FILES && ! ( $stored === $hash && $this->has_files( $key ) ) ) {
			$has_files        = $this->compile( $key, $content );
			$sources[ $key ] = $has_files ? $hash : $hash . '-' . self::NO_FILES;
			update_option( self::SOURCES_OPTION, $sources, false );
		}

		$this->after_theme_styles( fn() => $this->enqueue_file( $key ) );
	}

	/**
	 * Compiles a post's files, and marks the post when its blocks produced none.
	 *
	 * @param int    $post_id Post ID.
	 * @param string $content Post content.
	 */
	private function compile_post( int $post_id, string $content ): void {
		if ( ! str_contains( $content, self::BLOCK_MARKER ) ) {
			$this->storage->delete( $post_id, 'css' );
			$this->storage->delete( $post_id, 'js' );
			delete_post_meta( $post_id, self::META_KEY );

			return;
		}

		if ( $this->compile( $post_id, $content ) ) {
			delete_post_meta( $post_id, self::META_KEY );
		} else {
			update_post_meta( $post_id, self::META_KEY, self::NO_FILES );
		}
	}

	/**
	 * Compiles the CSS and script files of a source.
	 *
	 * @param int|string $source  Post ID or source key.
	 * @param string     $content Block markup.
	 * @return bool True when a CSS or script file was written.
	 */
	private function compile( int|string $source, string $content ): bool {
		$blocks = BlockParser::parse( $content );

		$this->storage->save_or_delete( $source, 'css', ( new CssCompiler( $blocks ) )->compile() );
		$this->storage->save_or_delete( $source, 'js', ( new JsCompiler( $blocks ) )->compile() );

		return $this->has_files( $source );
	}

	/**
	 * Checks whether a post needs no rebuild: it has files, or it was compiled and produced none.
	 *
	 * @param string $stored  Stored meta value.
	 * @param int    $post_id Post ID.
	 * @return bool True when no rebuild is needed.
	 */
	private function is_current( string $stored, int $post_id ): bool {
		return self::NO_FILES === $stored || $this->has_files( $post_id );
	}

	/**
	 * Enqueues the shared stylesheet: base styles, global variables and presets. It must come before a source's own CSS.
	 */
	private function enqueue_shared_style(): void {
		$handle = $this->presets->handle();

		if ( '' !== $handle ) {
			wp_enqueue_style( $handle );
		}
	}

	/**
	 * Enqueues the shared stylesheet and, when they exist, a source's CSS and script files.
	 * Enqueued after <head> was printed, WordPress prints it in the footer.
	 *
	 * @param int|string $source Post ID or source key.
	 */
	private function enqueue_file( int|string $source ): void {
		$this->enqueue_shared_style();

		$handle = 'gridpixl-blocks-' . ( is_int( $source ) ? 'post-' . $source : $source );

		if ( $this->storage->exists( $source, 'css' ) ) {
			wp_enqueue_style( $handle, $this->storage->url( $source, 'css' ), [], (string) $this->storage->mtime( $source, 'css' ) );
		}

		if ( $this->storage->exists( $source, 'js' ) ) {
			wp_enqueue_script(
				$handle,
				$this->storage->url( $source, 'js' ),
				[],
				(string) $this->storage->mtime( $source, 'js' ),
				[
					'in_footer' => true,
					'strategy'  => 'defer',
				],
			);
		}
	}

	/**
	 * Checks whether a source has a CSS or script file.
	 *
	 * @param int|string $source Post ID or source key.
	 * @return bool True when at least one file exists.
	 */
	private function has_files( int|string $source ): bool {
		return $this->storage->exists( $source, 'css' ) || $this->storage->exists( $source, 'js' );
	}
}
