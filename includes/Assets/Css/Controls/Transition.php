<?php

namespace GridPixl\Blocks\Assets\Css\Controls;

use GridPixl\Blocks\Assets\Css\Support\AbstractControl;

/**
 * Generates a CSS `transition` declaration from [ 'property', 'duration' (ms) ] rows.
 * Rows with an unknown property or invalid duration are skipped; not responsive.
 */
class Transition extends AbstractControl {

	/**
	 * Properties a row may animate.
	 */
	private const PROPERTIES = [
		'all', 'margin', 'padding', 'width', 'height', 'min-width', 'max-width', 'min-height', 'max-height',
		'gap', 'inset', 'z-index', 'object-position', 'color', 'font-size', 'line-height', 'letter-spacing',
		'word-spacing', 'background', 'border', 'border-color', 'border-width', 'border-radius', 'opacity',
		'box-shadow', 'filter', 'backdrop-filter',
	];

	/**
	 * Generates the transition rule from the valid rows.
	 *
	 * @param string $selector   Rule selector.
	 * @param string $property   CSS property; defaults to `transition` when empty.
	 * @param mixed  $value      List of { property, duration } rows.
	 * @param bool   $responsive Unused.
	 * @return string CSS, or '' when no row is valid.
	 */
	public function generate( string $selector, string $property, $value, bool $responsive ): string {
		if ( ! is_array( $value ) ) {
			return '';
		}

		$parts = array_filter( array_map( [ $this, 'format_transition' ], $value ) );

		return $this->build_rule( $selector, '' !== $property ? $property : 'transition', implode( ', ', $parts ) );
	}

	/**
	 * Formats one row as `property 300ms`.
	 *
	 * @param mixed $item Row with `property` and `duration`.
	 * @return string Transition part, or '' when invalid.
	 */
	private function format_transition( $item ): string {
		if ( ! is_array( $item ) ) {
			return '';
		}

		$name     = $item[ 'property' ] ?? '';
		$duration = $item[ 'duration' ] ?? '';

		if ( ! in_array( $name, self::PROPERTIES, true ) || '' === $duration || ! is_numeric( $duration ) || $duration < 0 ) {
			return '';
		}

		return $name . ' ' . (int) round( (float) $duration ) . 'ms';
	}
}
