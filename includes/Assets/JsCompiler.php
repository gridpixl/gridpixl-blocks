<?php

namespace GridPixl\Blocks\Assets;

defined( 'ABSPATH' ) || exit;

/**
 * Gathers the front-end scripts (view.js) of a list of blocks into one script.
 * The build minifies each script, so they are only joined.
 */
class JsCompiler {

	/** Blocks as [ 'name' => string, 'attrs' => array ] entries. */
	private array $blocks;

	/**
	 * Creates a compiler for a list of blocks.
	 *
	 * @param array $blocks Blocks as [ 'name' => string, 'attrs' => array ] entries.
	 */
	public function __construct( array $blocks ) {
		$this->blocks = $blocks;
	}

	/**
	 * Joins the scripts of the blocks in use.
	 *
	 * @return string Script, or '' when no block has one.
	 */
	public function compile(): string {
		$scripts = [];

		foreach ( $this->script_paths() as $path ) {
			$scripts[] = (string) file_get_contents( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local plugin file.
		}

		// A leading semicolon keeps one script's last statement from running into the next script.
		return implode( "\n;", $scripts );
	}

	/**
	 * Lists the built view.js file of each block type in use that has one, once each.
	 *
	 * @return string[] File paths.
	 */
	private function script_paths(): array {
		$paths = [];

		foreach ( $this->blocks as $block ) {
			$slug = BlockParser::slug( $block['name'] );
			$path = GRIDPIXL_BLOCKS_ASSETS_PATH . 'blocks/' . $slug . '/view.js';

			if ( '' !== $slug && file_exists( $path ) ) {
				$paths[ $path ] = $path;
			}
		}

		return array_values( $paths );
	}
}
