<?php

namespace GridPixl\Blocks\Assets\Css\Controls;

use GridPixl\Blocks\Assets\Css\Support\AbstractControl;

/**
 * Generates top/right/bottom/left position offsets, one property per side.
 * Unset sides are left out so they are not pinned to 0.
 */
class Offset extends AbstractControl {

	private const SIDES = [ 'top', 'right', 'bottom', 'left' ];

	/**
	 * Generates the side rules, per breakpoint when responsive.
	 *
	 * @param string $selector   Rule selector.
	 * @param string $property   Unused; each side is its own property.
	 * @param mixed  $value      Lengths keyed by side; each side is { lg, md, sm } when responsive.
	 * @param bool   $responsive Whether the value is responsive.
	 * @return string CSS.
	 */
	public function generate( string $selector, string $property, $value, bool $responsive ): string {
		if ( ! $this->has_valid_target( $selector ) || ! is_array( $value ) ) {
			return '';
		}

		if ( ! $responsive ) {
			return $this->build_sides( $selector, $value, null );
		}

		$css = '';

		foreach ( self::BREAKPOINTS as $breakpoint => $_ ) {
			$css .= $this->wrap_in_media_query( $breakpoint, $this->build_sides( $selector, $value, $breakpoint ) );
		}

		return $css;
	}

	/**
	 * Builds one rule per set side.
	 *
	 * @param string      $selector   Rule selector.
	 * @param array       $value      Lengths keyed by side.
	 * @param string|null $breakpoint Breakpoint key, or null for a non-responsive value.
	 * @return string CSS.
	 */
	private function build_sides( string $selector, array $value, ?string $breakpoint ): string {
		$css = '';

		foreach ( self::SIDES as $side ) {
			$raw = $value[ $side ] ?? null;

			if ( null !== $breakpoint ) {
				$raw = is_array( $raw ) ? ( $raw[ $breakpoint ] ?? null ) : null;
			}

			$css .= $this->build_declaration_rule( $selector, $side, $this->resolve_number_length( $raw, self::DEFAULT_UNIT ) );
		}

		return $css;
	}
}
