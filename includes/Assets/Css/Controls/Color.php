<?php

namespace GridPixl\Blocks\Assets\Css\Controls;

use GridPixl\Blocks\Assets\Css\Support\AbstractControl;

/**
 * Generates a rule from a color value, dropped when it is not a safe CSS color.
 */
class Color extends AbstractControl {

	/**
	 * Generates the rule, per breakpoint when responsive.
	 *
	 * @param string $selector   Rule selector.
	 * @param string $property   CSS property.
	 * @param mixed  $value      Color string, or { lg, md, sm } when responsive.
	 * @param bool   $responsive Whether the value is responsive.
	 * @return string CSS.
	 */
	public function generate( string $selector, string $property, $value, bool $responsive ): string {
		return $this->generate_static_or_responsive( $selector, $property, $value, $responsive, [ $this, 'build_value' ] );
	}

	/**
	 * Returns the value when it is a safe CSS color.
	 *
	 * @param mixed       $value      Value.
	 * @param string|null $breakpoint Unused.
	 * @return string CSS color, or ''.
	 */
	protected function build_value( $value, ?string $breakpoint = null ): string {
		return $this->sanitize_css_color( $value );
	}
}
