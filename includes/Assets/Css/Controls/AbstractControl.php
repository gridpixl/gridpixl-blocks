<?php

namespace GridPixl\Blocks\Assets\Css\Controls;

defined( 'ABSPATH' ) || exit;

/**
 * Base CSS generator with shared helpers for lengths, units, rules and responsive media queries.
 */
abstract class AbstractControl implements ControlInterface {

	protected const DEFAULT_UNIT = 'px';

	/** Unit meaning the value is a typed length or length expression. */
	protected const CUSTOM_UNIT = 'custom';

	/** Unit meaning the `auto` keyword, with no number. */
	protected const AUTO_UNIT = 'auto';

	/** Units selectable in unit pickers. */
	protected const ALLOWED_UNITS = [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'vmin', 'vmax', 'ch' ];

	/**
	 * Units accepted in custom lengths, plainly or inside CUSTOM_LENGTH_FUNCTIONS.
	 */
	protected const CUSTOM_LENGTH_UNITS = [ 'px', '%', 'em', 'rem', 'vw', 'vh', 'vmin', 'vmax', 'ch', 'ex', 'svh', 'lvh', 'dvh', 'svw', 'lvw', 'dvw' ];

	/** CSS functions allowed in custom length expressions. */
	protected const CUSTOM_LENGTH_FUNCTIONS = [ 'calc', 'min', 'max', 'clamp', 'var' ];

	/** Characters and sequences that could end a declaration or start a new rule. */
	protected const UNSAFE_CSS_VALUE = '/[;{}<>\\\\"\'`@!]|\/\*|\*\/|url\s*\(/i';

	/** Color functions accepted by sanitize_css_color(). */
	protected const COLOR_FUNCTIONS = [ 'rgb', 'rgba', 'hsl', 'hsla', 'hwb', 'lab', 'lch', 'oklab', 'oklch', 'color', 'color-mix', 'var' ];

	/** Breakpoint => max-width in px; '' means no media query. */
	public const BREAKPOINTS = [
		'lg' => '',
		'md' => '1024',
		'sm' => '767',
	];

	/**
	 * Wraps CSS in the breakpoint's max-width media query.
	 *
	 * @param string $breakpoint Breakpoint key: lg, md or sm.
	 * @param string $css        CSS to wrap.
	 * @return string Wrapped CSS, the CSS unchanged for lg, or '' when empty.
	 */
	protected function wrap_in_media_query( string $breakpoint, string $css ): string {
		if ( empty( $css ) ) {
			return '';
		}

		$max_width = self::BREAKPOINTS[ $breakpoint ] ?? '';

		if ( empty( $max_width ) ) {
			return $css;
		}

		return '@media (max-width:' . $max_width . 'px){' . $css . '}';
	}

	/**
	 * Builds a single-declaration CSS rule.
	 *
	 * @param string $selector Rule selector.
	 * @param string $property CSS property.
	 * @param string $value    CSS value.
	 * @return string CSS rule, or '' when any part is empty.
	 */
	protected function build_rule( string $selector, string $property, string $value ): string {
		if ( empty( $selector ) || empty( $property ) || $value === '' ) {
			return '';
		}

		return $selector . '{' . $property . ':' . $value . ';}';
	}

	/**
	 * Checks that the selector, and the property when given, are not empty.
	 *
	 * @param string      $selector Rule selector.
	 * @param string|null $property CSS property, or null to skip the check.
	 * @return bool True when the target is usable.
	 */
	protected function has_valid_target( string $selector, ?string $property = null ): bool {
		return ! empty( $selector ) && ( null === $property || ! empty( $property ) );
	}

	/**
	 * Builds one rule, or one rule per breakpoint when responsive, from a value builder.
	 *
	 * @param string   $selector   Rule selector.
	 * @param string   $property   CSS property.
	 * @param mixed    $value      Value, or { lg, md, sm } when responsive.
	 * @param bool     $responsive Whether the value is responsive.
	 * @param callable $builder    Turns a value (and breakpoint) into a CSS value string.
	 * @return string CSS.
	 */
	protected function generate_static_or_responsive( string $selector, string $property, $value, bool $responsive, callable $builder ): string {
		if ( ! $this->has_valid_target( $selector, $property ) ) {
			return '';
		}

		if ( ! $responsive ) {
			return $this->build_declaration_rule( $selector, $property, $builder( $value ) );
		}

		return $this->generate_responsive_rules( $selector, $property, is_array( $value ) ? $value : [], $builder );
	}

	/**
	 * Builds one rule per breakpoint, each wrapped in its media query.
	 *
	 * @param string   $selector Rule selector.
	 * @param string   $property CSS property.
	 * @param array    $value    Values keyed by breakpoint.
	 * @param callable $builder  Called with ( value, breakpoint ); returns a CSS value string.
	 * @return string CSS.
	 */
	protected function generate_responsive_rules( string $selector, string $property, array $value, callable $builder ): string {
		if ( ! $this->has_valid_target( $selector, $property ) ) {
			return '';
		}

		$css = '';

		foreach ( self::BREAKPOINTS as $breakpoint => $_ ) {
			$rule = $this->build_declaration_rule(
				$selector,
				$property,
				$builder( $value[ $breakpoint ] ?? null, $breakpoint )
			);

			$css .= $this->wrap_in_media_query( $breakpoint, $rule );
		}

		return $css;
	}

	/**
	 * Builds a rule unless the value is empty.
	 *
	 * @param string $selector    Rule selector.
	 * @param string $property    CSS property.
	 * @param string $declaration CSS value.
	 * @return string CSS rule, or ''.
	 */
	protected function build_declaration_rule( string $selector, string $property, string $declaration ): string {
		if ( '' === $declaration ) {
			return '';
		}

		return $this->build_rule( $selector, $property, $declaration );
	}

	/**
	 * Returns the unit when it is in ALLOWED_UNITS, otherwise the fallback.
	 *
	 * @param mixed  $unit     Unit to check.
	 * @param string $fallback Unit to use when invalid.
	 * @return string Lowercase unit or the fallback.
	 */
	protected function normalize_unit( $unit, string $fallback = '' ): string {
		$unit = is_string( $unit ) ? strtolower( trim( $unit ) ) : '';

		return in_array( $unit, self::ALLOWED_UNITS, true ) ? $unit : $fallback;
	}

	/**
	 * Validates a custom-unit value: a plain length such as `20px` or `0`, or a length expression.
	 *
	 * @param mixed $value Typed value.
	 * @return string The trimmed value, or '' when it is not a valid length.
	 */
	protected function normalize_custom_length( $value ): string {
		$value = ( is_string( $value ) || is_numeric( $value ) ) ? trim( (string) $value ) : '';

		if ( '0' === $value ) {
			return $value;
		}

		$units = implode( '|', array_map( static fn( $unit ) => preg_quote( $unit, '/' ), self::CUSTOM_LENGTH_UNITS ) );

		if ( preg_match( '/^[+-]?(?:\d+|\d*\.\d+)(?:' . $units . ')$/i', $value ) ) {
			return $value;
		}

		return $this->is_length_expression( $value ) ? $value : '';
	}

	/**
	 * Checks whether a value is one safe length expression, e.g. `calc(100vh - 80px)` or `var(--x)`.
	 *
	 * @param string $value Typed value.
	 * @return bool True when the value is a safe length expression.
	 */
	protected function is_length_expression( string $value ): bool {
		// Math characters only: nothing (; { } : quotes \) can end the CSS declaration.
		if ( ! preg_match( '/^[a-z0-9_\s.+\-*\/%(),]+$/i', $value ) ) {
			return false;
		}

		if (
			! preg_match( '/^([a-z]+)\(/i', $value, $outer )
			|| ! in_array( strtolower( $outer[ 1 ] ), self::CUSTOM_LENGTH_FUNCTIONS, true )
			|| ! str_ends_with( $value, ')' )
		) {
			return false;
		}

		// Balanced, and the outer function closes only at the very end (one expression).
		$depth = 0;
		$last  = strlen( $value ) - 1;

		foreach ( str_split( $value ) as $i => $char ) {
			if ( '(' === $char ) {
				++$depth;
			} elseif ( ')' === $char ) {
				--$depth;

				if ( $depth < 0 || ( 0 === $depth && $i !== $last ) ) {
					return false;
				}
			}
		}

		if ( 0 !== $depth ) {
			return false;
		}

		// Each word must be an allowed function or a unit after a number; --custom names are removed first.
		$rest = preg_replace( '/--[a-z0-9_-]+/i', ' ', $value );

		preg_match_all( '/[a-z]+/i', $rest, $words, PREG_OFFSET_CAPTURE );

		foreach ( $words[ 0 ] as [ $word, $offset ] ) {
			$lower       = strtolower( $word );
			$next        = $rest[ $offset + strlen( $word ) ] ?? '';
			$previous    = $offset > 0 ? $rest[ $offset - 1 ] : '';
			$is_function = in_array( $lower, self::CUSTOM_LENGTH_FUNCTIONS, true ) && '(' === $next;
			$is_unit     = in_array( $lower, self::CUSTOM_LENGTH_UNITS, true ) && 1 === preg_match( '/[\d.]/', $previous );

			if ( ! $is_function && ! $is_unit ) {
				return false;
			}
		}

		return true;
	}

	/**
	 * Resolves a value and unit into a CSS length, handling the `auto` and `custom` units.
	 *
	 * @param mixed  $raw_value     Number, or typed length for the custom unit.
	 * @param mixed  $unit_value    Unit.
	 * @param string $fallback_unit Unit used when the unit is invalid.
	 * @return string CSS length, or '' when invalid.
	 */
	protected function resolve_length( $raw_value, $unit_value, string $fallback_unit = '' ): string {
		$unit = is_string( $unit_value ) ? strtolower( trim( $unit_value ) ) : '';

		if ( self::AUTO_UNIT === $unit ) {
			return 'auto';
		}

		if ( self::CUSTOM_UNIT === $unit ) {
			return $this->normalize_custom_length( $raw_value );
		}

		if ( ! is_numeric( $raw_value ) ) {
			return '';
		}

		return (string) $raw_value . $this->normalize_unit( $unit, $fallback_unit );
	}

	/**
	 * Builds a CSS length from a { value, unit } array.
	 *
	 * @param array  $data          Length with `value` and `unit`.
	 * @param string $fallback_unit Unit used when the unit is invalid.
	 * @return string CSS length, or '' when invalid.
	 */
	protected function build_length( array $data, string $fallback_unit = self::DEFAULT_UNIT ): string {
		return $this->resolve_length( $data[ 'value' ] ?? null, $data[ 'unit' ] ?? '', $fallback_unit );
	}

	/**
	 * Resolves a number value: a { value, unit } array, or a plain number without a unit.
	 *
	 * @param mixed  $value         Number value.
	 * @param string $fallback_unit Unit used when the saved unit is invalid.
	 * @return string CSS length or unitless number, or '' when invalid.
	 */
	protected function resolve_number_length( $value, string $fallback_unit = '' ): string {
		return is_array( $value ) ? $this->build_length( $value, $fallback_unit ) : $this->resolve_length( $value, '' );
	}

	/**
	 * Reads a string or number from an array.
	 *
	 * @param array  $data Source array.
	 * @param string $key  Key to read.
	 * @return string The value as a string, or ''.
	 */
	protected function get_string( array $data, string $key ): string {
		$value = $data[ $key ] ?? null;

		return ( is_string( $value ) || is_numeric( $value ) ) ? (string) $value : '';
	}

	/**
	 * Reads an array from an array.
	 *
	 * @param array  $data Source array.
	 * @param string $key  Key to read.
	 * @return array The value, or [] when it is not an array.
	 */
	protected function get_array( array $data, string $key ): array {
		$value = $data[ $key ] ?? null;

		return is_array( $value ) ? $value : [];
	}

	/**
	 * Returns a value that is safe inside one CSS declaration: no characters that could close it or open a new rule.
	 *
	 * @param mixed $value Value to check.
	 * @return string Trimmed value, or '' when it is not a string or number, or unsafe.
	 */
	protected function sanitize_css_value( $value ): string {
		if ( ! is_string( $value ) && ! is_int( $value ) && ! is_float( $value ) ) {
			return '';
		}

		$value = trim( (string) $value );

		return preg_match( self::UNSAFE_CSS_VALUE, $value ) || ! $this->has_balanced_parentheses( $value ) ? '' : $value;
	}

	/**
	 * Returns a CSS color: a hex code, a color name, or one color function such as rgb(), hsl() or var().
	 *
	 * @param mixed $value Value to check.
	 * @return string The color, or '' when it is not a safe color.
	 */
	protected function sanitize_css_color( $value ): string {
		$color = $this->sanitize_css_value( $value );

		if ( '' === $color ) {
			return '';
		}

		if ( preg_match( '/^#[0-9a-f]{3,8}$/i', $color ) || preg_match( '/^[a-z]+$/i', $color ) ) {
			return $color;
		}

		if ( preg_match( '/^([a-z-]+)\(.*\)$/is', $color, $match ) && in_array( strtolower( $match[ 1 ] ), self::COLOR_FUNCTIONS, true ) ) {
			return $color;
		}

		return '';
	}

	/**
	 * Returns a CSS gradient: one (repeating-)linear/radial/conic-gradient() or a var().
	 *
	 * @param mixed $value Value to check.
	 * @return string The gradient, or '' when it is not a safe gradient.
	 */
	protected function sanitize_css_gradient( $value ): string {
		$gradient = $this->sanitize_css_value( $value );

		return preg_match( '/^((repeating-)?(linear|radial|conic)-gradient|var)\(.*\)$/is', $gradient ) ? $gradient : '';
	}

	/**
	 * Returns a font-family list; like sanitize_css_value(), but balanced quotes are allowed for names such as "Open Sans".
	 *
	 * @param mixed $value Value to check.
	 * @return string The font family, or '' when it is unsafe.
	 */
	protected function sanitize_font_family( $value ): string {
		if ( ! is_string( $value ) ) {
			return '';
		}

		$family         = trim( $value );
		$without_quoted = (string) preg_replace( '/"[^"\\\\]*"|\'[^\'\\\\]*\'/', '', $family );

		if ( preg_match( self::UNSAFE_CSS_VALUE, $without_quoted ) || preg_match( '/[;{}<>\\\\@!]|\/\*|\*\//', $family ) || ! $this->has_balanced_parentheses( $without_quoted ) ) {
			return '';
		}

		return $family;
	}

	/**
	 * Checks that parentheses are balanced and never close before they open.
	 *
	 * @param string $value Value to check.
	 * @return bool True when balanced.
	 */
	private function has_balanced_parentheses( string $value ): bool {
		$depth = 0;

		foreach ( str_split( $value ) as $char ) {
			if ( '(' === $char ) {
				++$depth;
			} elseif ( ')' === $char ) {
				--$depth;
			}

			if ( $depth < 0 ) {
				return false;
			}
		}

		return 0 === $depth;
	}
}
