<?php

namespace GridPixl\Blocks\Assets\Css\Controls;

use GridPixl\Blocks\Assets\Css\Support\AbstractControl;

/**
 * Outputs a string or number value as-is for the given property.
 */
class DirectValue extends AbstractControl {

	/**
	 * Generates the rule, per breakpoint when responsive.
	 *
	 * @param string $selector   Rule selector.
	 * @param string $property   CSS property.
	 * @param mixed  $value      Value, or { lg, md, sm } when responsive.
	 * @param bool   $responsive Whether the value is responsive.
	 * @return string CSS.
	 */
	public function generate( string $selector, string $property, $value, bool $responsive ): string {
		return $this->generate_static_or_responsive( $selector, $property, $value, $responsive, [ $this, 'build_value' ] );
	}

	/**
	 * Returns a string or number value trimmed, or '' when it could break out of the declaration.
	 *
	 * @param mixed       $value      Value.
	 * @param string|null $breakpoint Unused.
	 * @return string CSS value, or '' for other types.
	 */
	protected function build_value( $value, ?string $breakpoint = null ): string {
		return $this->sanitize_css_value( $value );
	}
}
