<?php

namespace GridPixl\Blocks\Assets\Css;

use GridPixl\Blocks\Files\PostAssetsStorage;
use MatthiasMullie\Minify\CSS as CssMinifier;

defined( 'ABSPATH' ) || exit;

/**
 * Compiles the block CSS of one source (a post, template, pattern…) from the style schemas into one minified file.
 */
class Compiler {

	/** Post ID, or a key for sources without a post (see PostAssetsStorage). */
	private int|string $source;

	/** Blocks as [ 'name' => string, 'attrs' => array ] entries. */
	private array $blocks;

	/** Paths of static block stylesheets to include, as keys. */
	private array $static_files = [];

	private string $generated_css = '';

	/** Cached result of version(). */
	private static ?string $version = null;

	/**
	 * Creates a compiler for one source's blocks.
	 *
	 * @param int|string $source Post ID, or a source key such as template-ab12cd.
	 * @param array      $blocks Blocks as [ 'name' => string, 'attrs' => array ] entries.
	 */
	public function __construct( int|string $source, array $blocks ) {
		$this->source = $source;
		$this->blocks  = $blocks;
	}

	/**
	 * Identifies the current CSS output: changes whenever the style schema or a CSS generator file changes.
	 * Compiled files built with another version are outdated.
	 *
	 * @return string Short hash.
	 */
	public static function version(): string {
		if ( null !== self::$version ) {
			return self::$version;
		}

		$files = array_merge(
			[ GRIDPIXL_BLOCKS_ASSETS_PATH . 'blocks/style-schema.php' ],
			glob( __DIR__ . '/*.php' ) ?: [],
			glob( __DIR__ . '/*/*.php' ) ?: [],
			glob( GRIDPIXL_BLOCKS_ASSETS_PATH . 'blocks/*/index.css' ) ?: [],
			[ GRIDPIXL_BLOCKS_ASSETS_PATH . 'css/global.min.css' ],
		);

		$stamp = '';

		foreach ( $files as $file ) {
			$stamp .= basename( $file ) . ':' . ( file_exists( $file ) ? filemtime( $file ) : 0 ) . ';';
		}

		self::$version = substr( md5( $stamp ), 0, 10 );

		return self::$version;
	}

	/**
	 * Lists the plugin blocks in serialized block content, including nested inner blocks.
	 *
	 * @param string $content Block markup.
	 * @return array Blocks as [ 'name' => string, 'attrs' => array ] entries.
	 */
	public static function blocks_from_content( string $content ): array {
		return self::collect_blocks( parse_blocks( $content ) );
	}

	/**
	 * Flattens parsed blocks to the plugin's own, depth first.
	 *
	 * @param array $blocks Parsed blocks.
	 * @return array Blocks as [ 'name' => string, 'attrs' => array ] entries.
	 */
	private static function collect_blocks( array $blocks ): array {
		$result = [];

		foreach ( $blocks as $block ) {
			if ( ! empty( $block[ 'blockName' ] ) && str_starts_with( $block[ 'blockName' ], 'gridpixl/' ) ) {
				$result[] = [
					'name'  => $block[ 'blockName' ],
					'attrs' => $block[ 'attrs' ] ?? [],
				];
			}

			if ( ! empty( $block[ 'innerBlocks' ] ) ) {
				$result = array_merge( $result, self::collect_blocks( $block[ 'innerBlocks' ] ) );
			}
		}

		return $result;
	}

	/**
	 * Generates CSS for every block and saves the source's stylesheet.
	 *
	 * @return bool True when the file was saved or deleted successfully.
	 */
	public function compile(): bool {
		foreach ( $this->blocks as $block ) {
			$this->process_block( $block );
		}

		return $this->save();
	}

	/**
	 * Adds a block's static stylesheet and generated CSS.
	 *
	 * @param array $block Block with `name` and `attrs`.
	 */
	private function process_block( array $block ): void {
		$slug = self::block_slug( $block[ 'name' ] );

		if ( empty( $slug ) ) {
			return;
		}

		$this->collect_static_file( $slug );
		$this->generated_css .= $this->generate_block_css( $slug, $block[ 'attrs' ] ?? [] );
	}

	/**
	 * Strips the plugin namespace from a block name.
	 *
	 * @param string $block_name Full block name, e.g. gridpixl/button.
	 * @return string Block slug, or '' when it is not a plain lowercase name.
	 */
	public static function block_slug( string $block_name ): string {
		$slug = str_replace( 'gridpixl/', '', $block_name );

		return 1 === preg_match( '/^[a-z0-9-]+$/', $slug ) ? $slug : '';
	}

	/**
	 * Queues the block's built index.css, when it exists.
	 *
	 * @param string $slug Block slug.
	 */
	private function collect_static_file( string $slug ): void {
		$path = GRIDPIXL_BLOCKS_ASSETS_PATH . 'blocks/' . $slug . '/index.css';

		if ( file_exists( $path ) ) {
			$this->static_files[ $path ] = true;
		}
	}

	/**
	 * Generates a block's CSS from its schema and attributes.
	 *
	 * @param string $slug  Block slug.
	 * @param array  $attrs Block attributes.
	 * @return string CSS, or '' without a usable uniqueId.
	 */
	private function generate_block_css( string $slug, array $attrs ): string {
		// The ID goes into selectors, so only the sanitized form is ever used.
		$unique_id           = $attrs[ 'uniqueId' ] ?? '';
		$attrs[ 'uniqueId' ] = is_string( $unique_id ) ? (string) preg_replace( '/[^A-Za-z0-9_-]/', '', $unique_id ) : '';

		if ( '' === $attrs[ 'uniqueId' ] ) {
			return '';
		}

		return ( new RuleGenerator() )->generate( StyleSchema::for_block( $slug ), $attrs );
	}

	/**
	 * Saves the minified CSS, or deletes the file when there is none.
	 *
	 * @return bool True on success.
	 */
	private function save(): bool {
		$css = $this->merge_and_minify();

		// Delete a stale file, or it would keep being loaded.
		if ( '' === trim( $css ) ) {
			return PostAssetsStorage::delete( $this->source, 'css' );
		}

		return PostAssetsStorage::save( $this->source, 'css', $css );
	}

	/**
	 * Combines static stylesheets and optimized generated CSS, then minifies.
	 *
	 * @return string Minified CSS.
	 */
	private function merge_and_minify(): string {
		$minifier      = new CssMinifier();
		$generated_css = ( new Optimizer() )->optimize( $this->generated_css );

		foreach ( array_keys( $this->static_files ) as $path ) {
			$minifier->add( $path );
		}

		if ( ! empty( $generated_css ) ) {
			$minifier->add( $generated_css );
		}

		return $minifier->minify();
	}
}
