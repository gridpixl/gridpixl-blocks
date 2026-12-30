<?php

namespace GridPixl\Blocks\Files;

defined( 'ABSPATH' ) || exit;

/**
 * Reads and writes asset files in the plugin upload directory: post-{id}.{type} for posts,
 * {key}.{type} for sources without a post (theme templates, patterns, widgets).
 */
class PostAssetsStorage {

	/** Allowed file extensions mapped to their MIME types. */
	private static array $allowed_types = [
		'css'  => 'text/css',
		'js'   => 'application/javascript',
		'json' => 'application/json',
	];

	/**
	 * Writes a post's asset file, creating the upload directory if needed.
	 *
	 * @param int|string $source Post ID, or a source key such as template-ab12cd.
	 * @param string $type    File type: css, js or json.
	 * @param string $content File content.
	 * @return bool True on success; false for an invalid post, type, empty content or write failure.
	 */
	public function save( int|string $source, string $type, string $content ): bool {
		if ( ! $this->is_valid_source( $source ) ) {
			return false;
		}

		if ( ! $this->is_allowed_type( $type ) ) {
			return false;
		}

		if ( empty( trim( $content ) ) ) {
			return false;
		}

		if ( ! wp_mkdir_p( GRIDPIXL_BLOCKS_UPLOAD_DIR ) ) {
			return false;
		}

		return file_put_contents( $this->path( $source, $type ), $content ) !== false;
	}

	/**
	 * Writes a source's asset file, or deletes it when there is no content, so a stale file is never loaded.
	 *
	 * @param int|string $source  Post ID, or a source key such as template-ab12cd.
	 * @param string     $type    File type: css, js or json.
	 * @param string     $content File content.
	 * @return bool True when the file was saved or deleted successfully.
	 */
	public function save_or_delete( int|string $source, string $type, string $content ): bool {
		return '' === trim( $content ) ? $this->delete( $source, $type ) : $this->save( $source, $type, $content );
	}

	/**
	 * Deletes a post's asset file.
	 *
	 * @param int|string $source Post ID, or a source key such as template-ab12cd.
	 * @param string $type    File type.
	 * @return bool True when the file is gone or never existed; false for an invalid type or when the file could not be deleted.
	 */
	public function delete( int|string $source, string $type ): bool {
		if ( ! $this->is_valid_source( $source ) || ! $this->is_allowed_type( $type ) ) {
			return false;
		}

		$path = $this->path( $source, $type );

		if ( ! file_exists( $path ) ) {
			return true;
		}

		wp_delete_file( $path );

		return ! file_exists( $path );
	}

	/**
	 * Deletes every generated CSS and script file in the upload directory.
	 */
	public function delete_all(): void {
		foreach ( [ 'css', 'js' ] as $type ) {
			foreach ( glob( GRIDPIXL_BLOCKS_UPLOAD_DIR . '*.min.' . $type ) ?: [] as $file ) {
				wp_delete_file( $file );
			}
		}
	}

	/**
	 * Checks whether a post's asset file exists.
	 *
	 * @param int|string $source Post ID, or a source key such as template-ab12cd.
	 * @param string $type    File type.
	 * @return bool True when the type is allowed and the file exists.
	 */
	public function exists( int|string $source, string $type ): bool {
		if ( ! $this->is_valid_source( $source ) || ! $this->is_allowed_type( $type ) ) {
			return false;
		}

		return file_exists( $this->path( $source, $type ) );
	}

	/**
	 * Returns the modification time of a post's asset file.
	 *
	 * @param int|string $source Post ID, or a source key such as template-ab12cd.
	 * @param string $type    File type.
	 * @return int Unix timestamp, or 0 when the file does not exist.
	 */
	public function mtime( int|string $source, string $type ): int {
		if ( ! $this->exists( $source, $type ) ) {
			return 0;
		}

		return (int) filemtime( $this->path( $source, $type ) );
	}

	/**
	 * Returns the absolute file path of a post's asset file.
	 *
	 * @param int|string $source Post ID, or a source key such as template-ab12cd.
	 * @param string $type    File type.
	 * @return string File path.
	 */
	public function path( int|string $source, string $type ): string {
		return GRIDPIXL_BLOCKS_UPLOAD_DIR . $this->filename( $source, $type );
	}

	/**
	 * Returns the public URL of a post's asset file.
	 *
	 * @param int|string $source Post ID, or a source key such as template-ab12cd.
	 * @param string $type    File type.
	 * @return string File URL.
	 */
	public function url( int|string $source, string $type ): string {
		return GRIDPIXL_BLOCKS_UPLOAD_URL . $this->filename( $source, $type );
	}

	/**
	 * Builds the file name of a post's asset file.
	 *
	 * @param int|string $source Post ID, or a source key such as template-ab12cd.
	 * @param string $type    File type.
	 * @return string File name, e.g. post-12.min.css, post-12.min.js or template-ab12cd.min.css; json keeps a plain extension.
	 */
	public function filename( int|string $source, string $type ): string {
		$extension = in_array( $type, [ 'css', 'js' ], true ) ? 'min.' . $type : $type;

		return ( is_int( $source ) ? 'post-' . $source : $source ) . '.' . $extension;
	}

	/**
	 * Checks whether a file type is allowed.
	 *
	 * @param string $type File type.
	 * @return bool True when the type is allowed.
	 */
	private function is_allowed_type( string $type ): bool {
		return isset( self::$allowed_types[ $type ] );
	}

	/**
	 * Checks whether a source is a positive post ID or a safe key (lowercase letters, digits, hyphens).
	 *
	 * @param int|string $source Post ID or source key.
	 * @return bool True when the source can name a file.
	 */
	private function is_valid_source( $source ): bool {
		return is_int( $source ) ? $source > 0 : 1 === preg_match( '/^[a-z0-9][a-z0-9-]{0,80}$/', $source );
	}
}
