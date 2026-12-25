<?php

namespace GridPixl\Blocks\Assets\Css\Controls;

use GridPixl\Blocks\Assets\Css\Support\AbstractControl;

/**
 * Generates background CSS: a color and image (classic) or a gradient.
 */
class Background extends AbstractControl {

	private const ALLOWED_POSITIONS = [
		'center center',
		'center left',
		'center right',
		'top center',
		'top left',
		'top right',
		'bottom center',
		'bottom left',
		'bottom right',
	];

	private const ALLOWED_ATTACHMENTS = [ 'scroll', 'fixed' ];

	private const ALLOWED_REPEATS = [ 'no-repeat', 'repeat', 'repeat-x', 'repeat-y' ];

	private const ALLOWED_SIZES = [ 'auto', 'cover', 'contain' ];

	/**
	 * Generates background CSS for a classic or gradient value.
	 *
	 * @param string $selector   Rule selector.
	 * @param string $property   Unused; background writes its own properties.
	 * @param mixed  $value      Background value ({ type, color, image, gradient }).
	 * @param bool   $responsive Unused; image options are always responsive.
	 * @return string CSS, or '' for an unknown type.
	 */
	public function generate( string $selector, string $property, $value, bool $responsive ): string {
		if ( ! $this->has_valid_target( $selector ) || ! is_array( $value ) ) {
			return '';
		}

		$type = $this->get_string( $value, 'type' );

		if ( 'classic' === $type ) {
			return $this->generate_classic( $selector, $this->get_array( $value, 'image' ), $this->get_string( $value, 'color' ) );
		}

		if ( 'gradient' === $type ) {
			return $this->generate_gradient( $selector, $this->get_string( $value, 'gradient' ) );
		}

		return '';
	}

	/**
	 * Generates the color, image and image options of a classic background.
	 *
	 * @param string $selector Rule selector.
	 * @param array  $image    Image value with position, repeat, size and attachment.
	 * @param string $color    Background color.
	 * @return string CSS.
	 */
	private function generate_classic( string $selector, array $image, string $color ): string {
		$css = '';

		if ( '' !== trim( $color ) ) {
			$css .= $this->build_declaration_rule( $selector, 'background-color', $this->sanitize_css_color( $color ) );
		}

		$css .= $this->generate_image_url( $selector, $this->get_image_url( $image ) );

		if ( empty( $image ) ) {
			return $css;
		}

		$attachment = $this->get_string( $image, 'attachment' );

		if ( in_array( $attachment, self::ALLOWED_ATTACHMENTS, true ) ) {
			$css .= $this->build_declaration_rule( $selector, 'background-attachment', $attachment );
		}

		$css .= $this->generate_responsive_declaration( $selector, 'background-position', $image, 'position', [ $this, 'build_position' ] );
		$css .= $this->generate_responsive_declaration( $selector, 'background-repeat', $image, 'repeat', [ $this, 'build_repeat' ] );
		$css .= $this->generate_responsive_declaration( $selector, 'background-size', $image, 'displaySize', [ $this, 'build_size' ] );

		return $css;
	}

	/**
	 * Generates a gradient background-image rule.
	 *
	 * @param string $selector Rule selector.
	 * @param string $gradient CSS gradient.
	 * @return string CSS, or '' when the gradient is empty.
	 */
	private function generate_gradient( string $selector, string $gradient ): string {
		$gradient = $this->sanitize_css_gradient( $gradient );

		if ( '' === $gradient ) {
			return '';
		}

		return $this->build_declaration_rule( $selector, 'background-image', $gradient );
	}

	/**
	 * Generates a background-image rule for an escaped image URL.
	 *
	 * @param string $selector Rule selector.
	 * @param string $url      Image URL.
	 * @return string CSS, or '' when the URL is empty.
	 */
	private function generate_image_url( string $selector, string $url ): string {
		$url = trim( $url );

		if ( '' === $url ) {
			return '';
		}

		return $this->build_declaration_rule( $selector, 'background-image', 'url("' . esc_url_raw( $url ) . '")' );
	}

	/**
	 * Returns the URL of an image value: the chosen attachment size when it exists, else the saved URL.
	 *
	 * @param array $image Image value ({ id, url, size }).
	 * @return string Image URL, or ''.
	 */
	private function get_image_url( array $image ): string {
		$id   = absint( $image[ 'id' ] ?? 0 );
		$size = $this->get_string( $image, 'size' );

		if ( $id ) {
			$url = wp_get_attachment_image_url( $id, '' !== $size ? $size : 'full' );

			if ( $url ) {
				return $url;
			}
		}

		return $this->get_string( $image, 'url' );
	}

	/**
	 * Generates per-breakpoint rules for one responsive image option.
	 *
	 * @param string   $selector Rule selector.
	 * @param string   $property CSS property.
	 * @param array    $image    Image value.
	 * @param string   $key      Image option key, e.g. 'position'.
	 * @param callable $builder  Called with ( value, image, breakpoint ); returns a CSS value.
	 * @return string CSS, or '' when the option is empty.
	 */
	private function generate_responsive_declaration( string $selector, string $property, array $image, string $key, callable $builder ): string {
		$value = $this->get_array( $image, $key );

		if ( empty( $value ) ) {
			return '';
		}

		return $this->generate_responsive_rules(
			$selector,
			$property,
			$value,
			fn( $current_value, string $breakpoint ): string => $builder( $current_value, $image, $breakpoint )
		);
	}

	/**
	 * Builds a background-position value from a preset or the custom X/Y lengths.
	 *
	 * @param mixed  $value      Position preset or 'custom'.
	 * @param array  $image      Image value with `customPosX` and `customPosY`.
	 * @param string $breakpoint Breakpoint key.
	 * @return string CSS value, or ''.
	 */
	private function build_position( $value, array $image, string $breakpoint ): string {
		$value = is_string( $value ) ? trim( $value ) : '';

		if ( in_array( $value, self::ALLOWED_POSITIONS, true ) ) {
			return $value;
		}

		if ( 'custom' !== $value ) {
			return '';
		}

		$x = $this->build_length( $this->get_array( $this->get_array( $image, 'customPosX' ), $breakpoint ) );
		$y = $this->build_length( $this->get_array( $this->get_array( $image, 'customPosY' ), $breakpoint ) );

		if ( '' === $x && '' === $y ) {
			return '';
		}

		return ( '' !== $x ? $x : '0px' ) . ' ' . ( '' !== $y ? $y : '0px' );
	}

	/**
	 * Validates a background-repeat value.
	 *
	 * @param mixed $value Repeat value.
	 * @return string CSS value, or ''.
	 */
	private function build_repeat( $value ): string {
		$value = is_string( $value ) ? trim( $value ) : '';

		return in_array( $value, self::ALLOWED_REPEATS, true ) ? $value : '';
	}

	/**
	 * Builds a background-size value from a keyword or the custom length.
	 *
	 * @param mixed  $value      Size keyword or 'custom'.
	 * @param array  $image      Image value with `customDisplay`.
	 * @param string $breakpoint Breakpoint key.
	 * @return string CSS value, or ''.
	 */
	private function build_size( $value, array $image, string $breakpoint ): string {
		$value = is_string( $value ) ? trim( $value ) : '';

		if ( in_array( $value, self::ALLOWED_SIZES, true ) ) {
			return $value;
		}

		if ( 'custom' !== $value ) {
			return '';
		}

		return $this->build_length( $this->get_array( $this->get_array( $image, 'customDisplay' ), $breakpoint ) );
	}
}
