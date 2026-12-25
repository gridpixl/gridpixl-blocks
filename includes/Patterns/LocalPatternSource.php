<?php

namespace GridPixl\Blocks\Patterns;

defined( 'ABSPATH' ) || exit;

/**
 * Reads the patterns shipped in `assets/patterns/library/`: an
 * `index.json` with the categories and the pattern list, and one `{id}.json` per pattern with its block markup. Patterns
 * use the shipped placeholder images in `images/` through the `{{library-images}}` token.
 */
final class LocalPatternSource implements PatternSource {

	/**
	 * Returns the pattern categories.
	 *
	 * @return array[] Categories as `[ 'slug', 'name' ]`.
	 */
	public function categories(): array {
		return (array) ( $this->read( 'index.json' )[ 'categories' ] ?? [] );
	}

	/**
	 * Returns every pattern without its content.
	 *
	 * @return array[] Patterns as `[ 'id', 'title', 'type', 'categories', 'keywords' ]`.
	 */
	public function patterns(): array {
		return (array) ( $this->read( 'index.json' )[ 'patterns' ] ?? [] );
	}

	/**
	 * Returns the block markup of one pattern, with the image token replaced by the URL of the images folder.
	 *
	 * @param string $id Pattern ID.
	 * @return string|null Block markup, or null when the pattern does not exist.
	 */
	public function content( string $id ): ?string {
		if ( 1 !== preg_match( PatternSanitizer::ID_PATTERN, $id ) ) {
			return null;
		}

		$data = $this->read( $id . '.json' );

		if ( ! is_string( $data[ 'content' ] ?? null ) ) {
			return null;
		}

		return str_replace( '{{library-images}}', GRIDPIXL_BLOCKS_ASSETS . 'patterns/library/images/', $data[ 'content' ] );
	}

	/**
	 * Reads and decodes a JSON file of the patterns folder.
	 *
	 * @param string $file File name inside the patterns folder.
	 * @return array Decoded data, or an empty array when the file is missing or invalid.
	 */
	private function read( string $file ): array {
		$path = GRIDPIXL_BLOCKS_ASSETS_PATH . 'patterns/library/' . $file;

		if ( ! is_readable( $path ) ) {
			return [];
		}

		$data = json_decode( (string) file_get_contents( $path ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local plugin file.

		return is_array( $data ) ? $data : [];
	}
}
