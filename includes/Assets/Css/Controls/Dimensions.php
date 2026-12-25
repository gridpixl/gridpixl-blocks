<?php

namespace GridPixl\Blocks\Assets\Css\Controls;

use GridPixl\Blocks\Assets\Css\Support\AbstractControl;

/**
 * Generates a four-side shorthand (e.g. padding, margin, border-width) from per-side lengths.
 */
class Dimensions extends AbstractControl {

	private const SIDES = [ 'top', 'right', 'bottom', 'left' ];

	/**
	 * Generates the shorthand rule, per breakpoint when responsive.
	 *
	 * @param string $selector   Rule selector.
	 * @param string $property   Shorthand CSS property.
	 * @param mixed  $value      Lengths keyed by side; each side is { lg, md, sm } when responsive.
	 * @param bool   $responsive Whether the value is responsive.
	 * @return string CSS.
	 */
	public function generate( string $selector, string $property, $value, bool $responsive ): string {
		if ( ! $this->has_valid_target( $selector, $property ) ) {
			return '';
		}

		if ( ! $responsive ) {
			return $this->build_declaration_rule( $selector, $property, $this->build_dimension_value( $value, false ) );
		}

		$css = '';

		foreach ( self::BREAKPOINTS as $breakpoint => $_ ) {
			$rule = $this->build_declaration_rule( $selector, $property, $this->build_dimension_value( $value, true, $breakpoint ) );
			$css .= $this->wrap_in_media_query( $breakpoint, $rule );
		}

		return $css;
	}

	/**
	 * Builds the shorthand value; unset sides become 0, responsive sides inherit from larger breakpoints.
	 *
	 * @param mixed       $value      Lengths keyed by side.
	 * @param bool        $responsive Whether each side is { lg, md, sm }.
	 * @param string|null $breakpoint Breakpoint key when responsive.
	 * @return string CSS value, or '' when no side is set.
	 */
	protected function build_dimension_value( $value, bool $responsive, ?string $breakpoint = null ): string {
		if ( ! is_array( $value ) ) {
			return '';
		}

		if ( ! $this->has_any_side_value( $value, $responsive ) ) {
			return '';
		}

		$lengths = array_map(
			function ( string $side ) use ( $value, $responsive, $breakpoint ) {
				$side_value = $value[ $side ] ?? null;

				$length = $responsive
					? $this->resolve_cascaded_side( is_array( $side_value ) ? $side_value : [], (string) $breakpoint )
					: $this->resolve_number_length( $side_value, self::DEFAULT_UNIT );

				return '' === $length ? '0' : $length;
			},
			self::SIDES
		);

		return $this->build_shorthand( $lengths );
	}

	/**
	 * Resolves a side at a breakpoint, falling back to the nearest larger breakpoint.
	 *
	 * @param array  $side_breakpoints Side lengths keyed by breakpoint.
	 * @param string $breakpoint       Breakpoint key.
	 * @return string CSS length, or '' when none is set.
	 */
	private function resolve_cascaded_side( array $side_breakpoints, string $breakpoint ): string {
		$chain = array_keys( self::BREAKPOINTS );
		$idx   = array_search( $breakpoint, $chain, true );

		if ( false === $idx ) {
			return '';
		}

		for ( $i = $idx; $i >= 0; $i-- ) {
			$length = $this->resolve_number_length( $side_breakpoints[ $chain[ $i ] ] ?? null, self::DEFAULT_UNIT );

			if ( '' !== $length ) {
				return $length;
			}
		}

		return '';
	}

	/**
	 * Checks whether any side has a valid length at any breakpoint.
	 *
	 * @param array $value      Lengths keyed by side.
	 * @param bool  $responsive Whether each side is { lg, md, sm }.
	 * @return bool True when at least one side is set.
	 */
	private function has_any_side_value( array $value, bool $responsive ): bool {
		foreach ( self::SIDES as $side ) {
			$side_value = $value[ $side ] ?? null;

			if ( ! $responsive ) {
				if ( '' !== $this->resolve_number_length( $side_value, self::DEFAULT_UNIT ) ) {
					return true;
				}

				continue;
			}

			if ( ! is_array( $side_value ) ) {
				continue;
			}

			foreach ( $side_value as $bp_value ) {
				if ( '' !== $this->resolve_number_length( $bp_value, self::DEFAULT_UNIT ) ) {
					return true;
				}
			}
		}

		return false;
	}

	/**
	 * Collapses four side values into the shortest equivalent shorthand.
	 *
	 * @param array $sides Lengths in top, right, bottom, left order.
	 * @return string Shorthand value.
	 */
	private function build_shorthand( array $sides ): string {
		[ $top, $right, $bottom, $left ] = $sides;

		if ( $top === $right && $right === $bottom && $bottom === $left ) {
			return $top;
		}

		if ( $top === $bottom && $right === $left ) {
			return "$top $right";
		}

		if ( $right === $left ) {
			return "$top $right $bottom";
		}

		return "$top $right $bottom $left";
	}
}
