<?php

namespace GridPixl\Blocks\Assets\Css\Controls;

use GridPixl\Blocks\Assets\Css\Support\AbstractControl;

/**
 * Generates a CSS `filter` declaration from a list of filters applied in order.
 */
class Filter extends AbstractControl {

	/** Filter type => CSS function, allowed units (first is the default) and optional min/max. */
	private const TYPES = [
		'blur'       => [ 'css' => 'blur', 'units' => [ 'px', 'em', 'rem' ], 'min' => 0 ],
		'brightness' => [ 'css' => 'brightness', 'units' => [ '%' ], 'min' => 0 ],
		'contrast'   => [ 'css' => 'contrast', 'units' => [ '%' ], 'min' => 0 ],
		'saturate'   => [ 'css' => 'saturate', 'units' => [ '%' ], 'min' => 0 ],
		'hue'        => [ 'css' => 'hue-rotate', 'units' => [ 'deg' ] ],
		'grayscale'  => [ 'css' => 'grayscale', 'units' => [ '%' ], 'min' => 0, 'max' => 100 ],
		'invert'     => [ 'css' => 'invert', 'units' => [ '%' ], 'min' => 0, 'max' => 100 ],
		'sepia'      => [ 'css' => 'sepia', 'units' => [ '%' ], 'min' => 0, 'max' => 100 ],
	];

	/**
	 * Generates the filter rule, per breakpoint when responsive.
	 *
	 * @param string $selector   Rule selector.
	 * @param string $property   CSS property; defaults to `filter` when empty.
	 * @param mixed  $value      List of filters, or { lg, md, sm } lists when responsive.
	 * @param bool   $responsive Whether the value is responsive.
	 * @return string CSS.
	 */
	public function generate( string $selector, string $property, $value, bool $responsive ): string {
		return $this->generate_static_or_responsive(
			$selector,
			'' !== $property ? $property : 'filter',
			$value,
			$responsive,
			[ $this, 'build_filter_value' ]
		);
	}

	/**
	 * Joins the valid filters into a space-separated filter value.
	 *
	 * @param mixed       $value      List of filters ({ type, amount } or drop-shadow fields).
	 * @param string|null $breakpoint Unused.
	 * @return string CSS value, or ''.
	 */
	protected function build_filter_value( $value, ?string $breakpoint = null ): string {
		if ( ! is_array( $value ) ) {
			return '';
		}

		$parts = [];

		foreach ( $value as $filter ) {
			if ( ! is_array( $filter ) ) {
				continue;
			}

			$type = $this->get_string( $filter, 'type' );

			$parts[] = 'drop-shadow' === $type
				? $this->build_drop_shadow( $filter )
				: $this->build_amount_filter( $type, $filter[ 'amount' ] ?? null );
		}

		return implode( ' ', array_filter( $parts ) );
	}

	/**
	 * Builds an amount-based filter function, e.g. `blur(4px)`.
	 * The amount is clamped to the type's range so one bad value cannot void the whole declaration.
	 *
	 * @param string $type   Filter type key.
	 * @param mixed  $amount Number or { value, unit }.
	 * @return string Filter function, or '' for an unknown type or non-numeric amount.
	 */
	private function build_amount_filter( string $type, $amount ): string {
		$definition = self::TYPES[ $type ] ?? null;

		if ( null === $definition ) {
			return '';
		}

		$raw = is_array( $amount ) ? ( $amount[ 'value' ] ?? null ) : $amount;

		if ( '' === $raw || null === $raw || ! is_numeric( $raw ) ) {
			return '';
		}

		$number = (float) $raw;

		if ( isset( $definition[ 'min' ] ) ) {
			$number = max( $definition[ 'min' ], $number );
		}

		if ( isset( $definition[ 'max' ] ) ) {
			$number = min( $definition[ 'max' ], $number );
		}

		$unit = is_array( $amount ) ? $this->get_string( $amount, 'unit' ) : '';
		$unit = in_array( $unit, $definition[ 'units' ], true ) ? $unit : $definition[ 'units' ][ 0 ];

		return $definition[ 'css' ] . '(' . $this->format_number( $number ) . $unit . ')';
	}

	/**
	 * Builds a drop-shadow() function; blur is clamped to zero or more.
	 *
	 * @param array $filter Filter with horizontal, vertical, blur and color.
	 * @return string Filter function, or '' without a safe color.
	 */
	private function build_drop_shadow( array $filter ): string {
		$color = $this->sanitize_css_color( $this->get_string( $filter, 'color' ) );

		if ( '' === $color ) {
			return '';
		}

		$x    = $this->length_or_zero( $filter[ 'horizontal' ] ?? null );
		$y    = $this->length_or_zero( $filter[ 'vertical' ] ?? null );
		$blur = $filter[ 'blur' ] ?? null;

		if ( is_array( $blur ) && is_numeric( $blur[ 'value' ] ?? null ) ) {
			$blur[ 'value' ] = max( 0, (float) $blur[ 'value' ] );
		}

		return 'drop-shadow(' . $x . ' ' . $y . ' ' . $this->length_or_zero( $blur ) . ' ' . $color . ')';
	}

	/**
	 * Resolves a length from a { value, unit } array or a plain number in px.
	 *
	 * @param mixed $value Length.
	 * @return string CSS length, or '0px' when invalid.
	 */
	private function length_or_zero( $value ): string {
		$length = is_array( $value ) ? $this->build_length( $value ) : $this->resolve_length( $value, '', 'px' );

		return '' !== $length ? $length : '0px';
	}

	/**
	 * Formats a number without trailing zeros, matching JS output (120.0 → "120", 0.5 → "0.5").
	 *
	 * @param float $number Number to format.
	 * @return string Formatted number.
	 */
	private function format_number( float $number ): string {
		return rtrim( rtrim( number_format( $number, 4, '.', '' ), '0' ), '.' );
	}
}
