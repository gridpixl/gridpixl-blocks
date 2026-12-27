<?php

namespace GridPixl\Blocks\Files;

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
	public static function save( int|string $source, string $type, string $content ): bool {
		if ( ! self::is_valid_source( $source ) ) {
			return false;
		}

		if ( ! self::is_allowed_type( $type ) ) {
			return false;
		}

		if ( empty( trim( $content ) ) ) {
			return false;
		}

		if ( ! wp_mkdir_p( GRIDPIXL_BLOCKS_UPLOAD_DIR ) ) {
			return false;
		}

		return file_put_contents( self::path( $source, $type ), $content ) !== false;
	}

	/**
	 * Deletes a post's asset file.
	 *
	 * @param int|string $source Post ID, or a source key such as template-ab12cd.
	 * @param string $type    File type.
	 * @return bool True when the file is gone or never existed; false for an invalid type or when the file could not be deleted.
	 */
	public static function delete( int|string $source, string $type ): bool {
		if ( ! self::is_valid_source( $source ) || ! self::is_allowed_type( $type ) ) {
			return false;
		}

		$path = self::path( $source, $type );

		if ( ! file_exists( $path ) ) {
			return true;
		}

		wp_delete_file( $path );

		return ! file_exists( $path );
	}

	/**
	 * Checks whether a post's asset file exists.
	 *
	 * @param int|string $source Post ID, or a source key such as template-ab12cd.
	 * @param string $type    File type.
	 * @return bool True when the type is allowed and the file exists.
	 */
	public static function exists( int|string $source, string $type ): bool {
		if ( ! self::is_valid_source( $source ) || ! self::is_allowed_type( $type ) ) {
			return false;
		}

		return file_exists( self::path( $source, $type ) );
	}

	/**
	 * Returns the modification time of a post's asset file.
	 *
	 * @param int|string $source Post ID, or a source key such as template-ab12cd.
	 * @param string $type    File type.
	 * @return int Unix timestamp, or 0 when the file does not exist.
	 */
	public static function mtime( int|string $source, string $type ): int {
		if ( ! self::exists( $source, $type ) ) {
			return 0;
		}

		return (int) filemtime( self::path( $source, $type ) );
	}

	/**
	 * Returns the absolute file path of a post's asset file.
	 *
	 * @param int|string $source Post ID, or a source key such as template-ab12cd.
	 * @param string $type    File type.
	 * @return string File path.
	 */
	public static function path( int|string $source, string $type ): string {
		return GRIDPIXL_BLOCKS_UPLOAD_DIR . self::filename( $source, $type );
	}

	/**
	 * Returns the public URL of a post's asset file.
	 *
	 * @param int|string $source Post ID, or a source key such as template-ab12cd.
	 * @param string $type    File type.
	 * @return string File URL.
	 */
	public static function url( int|string $source, string $type ): string {
		return GRIDPIXL_BLOCKS_UPLOAD_URL . self::filename( $source, $type );
	}

	/**
	 * Builds the file name of a post's asset file.
	 *
	 * @param int|string $source Post ID, or a source key such as template-ab12cd.
	 * @param string $type    File type.
	 * @return string File name, e.g. post-12.min.css or template-ab12cd.min.css; other types keep a plain extension.
	 */
	public static function filename( int|string $source, string $type ): string {
		$extension = 'css' === $type ? 'min.css' : $type;

		return ( is_int( $source ) ? 'post-' . $source : $source ) . '.' . $extension;
	}

	/**
	 * Checks whether a file type is allowed.
	 *
	 * @param string $type File type.
	 * @return bool True when the type is allowed.
	 */
	private static function is_allowed_type( string $type ): bool {
		return isset( self::$allowed_types[ $type ] );
	}

	/**
	 * Checks whether a source is a positive post ID or a safe key (lowercase letters, digits, hyphens).
	 *
	 * @param int|string $source Post ID or source key.
	 * @return bool True when the source can name a file.
	 */
	private static function is_valid_source( $source ): bool {
		return is_int( $source ) ? $source > 0 : 1 === preg_match( '/^[a-z0-9][a-z0-9-]{0,80}$/', $source );
	}
}
