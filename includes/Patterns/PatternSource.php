<?php

namespace GridPixl\Blocks\Patterns;

defined( 'ABSPATH' ) || exit;

/**
 * A place patterns come from: the JSON files shipped with the plugin, or later a remote API. Every source returns the
 * same shapes, so the REST controller and the editor do not care which one is used.
 */
interface PatternSource {

	/**
	 * Returns the pattern categories.
	 *
	 * @return array[] Categories as `[ 'slug' => string, 'name' => string ]`.
	 */
	public function categories(): array;

	/**
	 * Returns every pattern without its content.
	 *
	 * @return array[] Patterns as `[ 'id' => string, 'title' => string, 'type' => 'section'|'page', 'categories' => string[],
	 *                 'keywords' => string[] ]`.
	 */
	public function patterns(): array;

	/**
	 * Returns the block markup of one pattern.
	 *
	 * @param string $id Pattern ID.
	 * @return string|null Block markup, or null when the pattern does not exist.
	 */
	public function content( string $id ): ?string;
}
