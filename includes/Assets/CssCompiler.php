<?php

namespace GridPixl\Blocks\Assets;

use GridPixl\Blocks\Assets\Css\Optimizer;
use GridPixl\Blocks\Assets\Css\RuleGenerator;
use GridPixl\Blocks\Assets\Css\StyleSchema;
use MatthiasMullie\Minify\CSS as CssMinifier;

defined( 'ABSPATH' ) || exit;

/**
 * Compiles the CSS of a list of blocks from the style schemas into one minified stylesheet.
 */
class CssCompiler {

	/** Blocks as [ 'name' => string, 'attrs' => array ] entries. */
	private array $blocks;

	private string $generated_css = '';

	/**
	 * Creates a compiler for a list of blocks.
	 *
	 * @param array $blocks Blocks as [ 'name' => string, 'attrs' => array ] entries.
	 */
	public function __construct( array $blocks ) {
		$this->blocks = $blocks;
	}

	/**
	 * Generates the CSS of every block.
	 *
	 * @return string Minified CSS, or '' when the blocks have none.
	 */
	public function compile(): string {
		foreach ( $this->blocks as $block ) {
			$this->process_block( $block );
		}

		return $this->merge_and_minify();
	}

	/**
	 * Adds a block's generated CSS.
	 *
	 * @param array $block Block with `name` and `attrs`.
	 */
	private function process_block( array $block ): void {
		$slug = BlockParser::slug( $block[ 'name' ] );

		if ( empty( $slug ) ) {
			return;
		}

		$this->generated_css .= $this->generate_block_css( $slug, $block[ 'attrs' ] ?? [] );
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
	 * Merges repeated selectors of the generated CSS, then minifies it.
	 *
	 * @return string Minified CSS.
	 */
	private function merge_and_minify(): string {
		$css = ( new Optimizer() )->optimize( $this->generated_css );

		return '' === $css ? '' : ( new CssMinifier( $css ) )->minify();
	}
}
