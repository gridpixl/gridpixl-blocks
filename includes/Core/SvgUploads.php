<?php

namespace GridPixl\Blocks\Core;

use enshrined\svgSanitize\Sanitizer;
use GridPixl\Blocks\Contracts\HasHooks;

defined( 'ABSPATH' ) || exit;

/**
 * Allows SVG uploads to the media library for users who can upload files, sanitizing each file.
 */
final class SvgUploads implements HasHooks {

	private const MIME = 'image/svg+xml';

	/**
	 * Hooks the MIME, file type, sanitize and media modal filters.
	 */
	public function register_hooks(): void {
		add_filter( 'upload_mimes', [ $this, 'allow_svg' ] );
		add_filter( 'wp_check_filetype_and_ext', [ $this, 'check_filetype' ], 10, 4 );
		add_filter( 'wp_handle_upload_prefilter', [ $this, 'sanitize_upload' ] );
		add_filter( 'wp_handle_sideload_prefilter', [ $this, 'sanitize_upload' ] );
		add_filter( 'wp_prepare_attachment_for_js', [ $this, 'prepare_for_js' ], 10, 2 );
	}

	/**
	 * Adds the SVG MIME type for users who can upload files.
	 *
	 * @param array $mimes Allowed MIME types keyed by extension.
	 * @return array Allowed MIME types.
	 */
	public function allow_svg( array $mimes ): array {
		if ( current_user_can( 'upload_files' ) ) {
			$mimes[ 'svg' ] = self::MIME;
		}

		return $mimes;
	}

	/**
	 * Accepts a .svg file whose detected type is any SVG-like MIME type.
	 * fileinfo reports SVGs as several XML/text types that WordPress would reject as a mismatch.
	 *
	 * @param array      $data     File data: ext, type, proper_filename.
	 * @param string     $file     Full path to the file.
	 * @param string     $filename File name.
	 * @param array|null $mimes    Allowed MIME types keyed by extension.
	 * @return array File data.
	 */
	public function check_filetype( array $data, $file, $filename, $mimes ): array {
		if ( ! empty( $data[ 'ext' ] ) || 'svg' !== strtolower( pathinfo( (string) $filename, PATHINFO_EXTENSION ) ) ) {
			return $data;
		}

		if ( ! current_user_can( 'upload_files' ) ) {
			return $data;
		}

		$real = is_string( $file ) && is_readable( $file ) && function_exists( 'finfo_open' )
			? (string) finfo_file( finfo_open( FILEINFO_MIME_TYPE ), $file )
			: '';

		if ( '' === $real || in_array( $real, [ self::MIME, 'image/svg', 'text/xml', 'application/xml', 'text/plain', 'text/html' ], true ) ) {
			$data[ 'ext' ]  = 'svg';
			$data[ 'type' ] = self::MIME;
		}

		return $data;
	}

	/**
	 * Sanitizes an uploaded SVG in place before WordPress moves it, failing the upload if it cannot.
	 *
	 * @param array $file Uploaded file data from $_FILES.
	 * @return array File data, with `error` set when sanitizing failed.
	 */
	public function sanitize_upload( array $file ): array {
		if ( ! empty( $file[ 'error' ] ) || empty( $file[ 'tmp_name' ] ) ) {
			return $file;
		}

		$is_svg = self::MIME === ( $file[ 'type' ] ?? '' ) || 'svg' === strtolower( pathinfo( (string) ( $file[ 'name' ] ?? '' ), PATHINFO_EXTENSION ) );

		if ( ! $is_svg ) {
			return $file;
		}

		$dirty = file_get_contents( $file[ 'tmp_name' ] );
		$clean = is_string( $dirty ) ? $this->sanitize( $dirty ) : '';

		if ( '' === $clean || false === file_put_contents( $file[ 'tmp_name' ], $clean ) ) {
			$file[ 'error' ] = __( 'This SVG file could not be sanitized and was not uploaded.', 'gridpixl-blocks' );
		}

		return $file;
	}

	/**
	 * Sanitizes SVG markup, removing scripts and remote references.
	 *
	 * @param string $svg SVG markup.
	 * @return string Clean SVG, or '' when it could not be sanitized.
	 */
	public function sanitize( string $svg ): string {
		$sanitizer = new Sanitizer();
		$sanitizer->removeRemoteReferences( true );

		$clean = $sanitizer->sanitize( $svg );

		return is_string( $clean ) ? trim( $clean ) : '';
	}

	/**
	 * Uses the SVG file itself as the media modal preview, since SVGs have no generated sizes.
	 *
	 * @param array    $response   Attachment data for JS.
	 * @param \WP_Post $attachment Attachment post.
	 * @return array Attachment data.
	 */
	public function prepare_for_js( array $response, $attachment ): array {
		if ( self::MIME !== ( $response[ 'mime' ] ?? '' ) || empty( $response[ 'url' ] ) ) {
			return $response;
		}

		$size = [ 'url' => $response[ 'url' ], 'width' => 150, 'height' => 150, 'orientation' => 'landscape' ];

		$response[ 'image' ] = [ 'src' => $response[ 'url' ], 'width' => 150, 'height' => 150 ];
		$response[ 'sizes' ] = [ 'full' => $size, 'medium' => $size, 'thumbnail' => $size ];

		return $response;
	}
}
