<?php

namespace GridPixl\Blocks\Assets\Css\Controls;

use GridPixl\Blocks\Assets\Css\Support\AbstractControl;

/**
 * Outputs a number, or a { value, unit } length, for the given property.
 */
class Number extends AbstractControl {

	/**
	 * Generates the rule, per breakpoint when responsive.
	 *
	 * @param string $selector   Rule selector.
	 * @param string $property   CSS property.
	 * @param mixed  $value      Number or length, or { lg, md, sm } when responsive.
	 * @param bool   $responsive Whether the value is responsive.
	 * @return string CSS.
	 */
	public function generate( string $selector, string $property, $value, bool $responsive ): string {
		return $this->generate_static_or_responsive( $selector, $property, $value, $responsive, [ $this, 'build_number_value' ] );
	}

	/**
	 * Resolves a number or { value, unit } length; a plain number has no unit.
	 *
	 * @param mixed       $value      Number or length.
	 * @param string|null $breakpoint Unused.
	 * @return string CSS value, or ''.
	 */
	protected function build_number_value( $value, ?string $breakpoint = null ): string {
		return $this->resolve_number_length( $value );
	}
}
