<?php

namespace GridPixl\Blocks\Core;

use GridPixl\Blocks\Assets\Css\Compiler;
use GridPixl\Blocks\Files\PostAssetsStorage;
use GridPixl\Blocks\Traits\Singleton;
use WP_Block_Patterns_Registry;
use WP_Block_Template;
use WP_Post;

/**
 * Compiles block CSS into one file per content source and loads the files of every source shown on a page.
 * Sources: posts of any type (including synced patterns and site-editor templates), theme templates, theme patterns and block widgets.
 */
final class PostStyles {

	use Singleton;

	/** Post meta holding the CSS version a post was compiled with, plus `-none` when it produced no CSS. */
	public const META_KEY = '_gridpixl_blocks_css';

	/** Option mapping source keys without a post to the hash of their content and CSS version. */
	public const SOURCES_OPTION = 'gridpixl_blocks_css_sources';

	/** Marker of a plugin block in serialized content. */
	private const BLOCK_MARKER = '<!-- wp:gridpixl/';

	/** Suffix of a stored version when the source produced no CSS. */
	private const NO_CSS = '-none';

	/** Sources already handled in this request, keyed by handle. */
	private array $handled = [];

	/**
	 * Hooks compiling on save and loading on the front end.
	 */
	public function init(): void {
		add_action( 'init', [ $this, 'register_frontend_style' ] );

		add_action( 'save_post', [ $this, 'compile_on_save' ], 20, 2 );
		add_action( 'after_delete_post', [ $this, 'delete_post_css' ], 10, 1 );

		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_page_sources' ] );
		add_filter( 'render_block_data', [ $this, 'enqueue_rendered_source' ] );
		add_filter( 'the_content', [ $this, 'enqueue_current_post' ], 1 );
	}

	/**
	 * Registers the base front-end stylesheet; block editor styles and source files depend on it.
	 */
	public function register_frontend_style(): void {
		wp_register_style(
			'gridpixl-blocks-frontend',
			GRIDPIXL_BLOCKS_ASSETS . 'css/frontend.min.css',
			[],
			GRIDPIXL_BLOCKS_VERSION,
		);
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
		PostAssetsStorage::delete( $post_id, 'css' );
	}

	/**
	 * Loads the CSS of sources known before the page renders: the main query's posts and the synced
	 * patterns they use, the current block template, and block widgets.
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
	 * Builds a post's CSS file when it is missing or outdated, and loads it.
	 *
	 * @param int $post_id Post ID.
	 */
	private function enqueue_post( int $post_id ): void {
		if ( $post_id <= 0 || isset( $this->handled[ 'post-' . $post_id ] ) ) {
			return;
		}

		$this->handled[ 'post-' . $post_id ] = true;

		$content = (string) get_post_field( 'post_content', $post_id );

		if ( ! str_contains( $content, self::BLOCK_MARKER ) ) {
			return;
		}

		$stored = (string) get_post_meta( $post_id, self::META_KEY, true );

		if ( ! $this->is_current( $stored, $post_id ) ) {
			$this->compile_post( $post_id, $content );
		}

		$this->enqueue_file( $post_id );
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
	 * Builds the CSS file of a source without a post when its content or the CSS version changed, and loads it.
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
		$hash    = substr( md5( $content . Compiler::version() ), 0, 12 );
		$stored  = (string) ( $sources[ $key ] ?? '' );

		if ( $stored !== $hash . self::NO_CSS && ! ( $stored === $hash && PostAssetsStorage::exists( $key, 'css' ) ) ) {
			$has_css          = $this->compile( $key, $content );
			$sources[ $key ] = $has_css ? $hash : $hash . self::NO_CSS;
			update_option( self::SOURCES_OPTION, $sources, false );
		}

		$this->enqueue_file( $key );
	}

	/**
	 * Compiles a post's CSS and records the version it was built with.
	 *
	 * @param int    $post_id Post ID.
	 * @param string $content Post content.
	 */
	private function compile_post( int $post_id, string $content ): void {
		if ( ! str_contains( $content, self::BLOCK_MARKER ) ) {
			PostAssetsStorage::delete( $post_id, 'css' );
			delete_post_meta( $post_id, self::META_KEY );

			return;
		}

		$has_css = $this->compile( $post_id, $content );

		update_post_meta( $post_id, self::META_KEY, Compiler::version() . ( $has_css ? '' : self::NO_CSS ) );
	}

	/**
	 * Compiles the CSS file of a source.
	 *
	 * @param int|string $source  Post ID or source key.
	 * @param string     $content Block markup.
	 * @return bool True when a CSS file was written.
	 */
	private function compile( int|string $source, string $content ): bool {
		( new Compiler( $source, Compiler::blocks_from_content( $content ) ) )->compile();

		return PostAssetsStorage::exists( $source, 'css' );
	}

	/**
	 * Checks whether a post's stored CSS version is current and its file, if any, exists.
	 *
	 * @param string $stored  Stored version.
	 * @param int    $post_id Post ID.
	 * @return bool True when no rebuild is needed.
	 */
	private function is_current( string $stored, int $post_id ): bool {
		$version = Compiler::version();

		return $stored === $version . self::NO_CSS || ( $stored === $version && PostAssetsStorage::exists( $post_id, 'css' ) );
	}

	/**
	 * Enqueues the base stylesheet, the preset data and, when it exists, a source's CSS file.
	 * Enqueued after <head> was printed, WordPress prints it in the footer.
	 *
	 * @param int|string $source Post ID or source key.
	 */
	private function enqueue_file( int|string $source ): void {
		wp_enqueue_style( 'gridpixl-blocks-frontend' );

		// The preset data sits between the base styles and every source file.
		$base = PresetManager::handle();

		if ( '' !== $base ) {
			wp_enqueue_style( $base );
		}

		if ( ! PostAssetsStorage::exists( $source, 'css' ) ) {
			return;
		}

		wp_enqueue_style(
			'gridpixl-blocks-' . ( is_int( $source ) ? 'post-' . $source : $source ),
			PostAssetsStorage::url( $source, 'css' ),
			[ '' !== $base ? $base : 'gridpixl-blocks-frontend' ],
			(string) PostAssetsStorage::mtime( $source, 'css' ),
		);
	}
}
