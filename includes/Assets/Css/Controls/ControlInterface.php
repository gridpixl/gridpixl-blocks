<?php

namespace GridPixl\Blocks\Assets\Css\Controls;

defined( 'ABSPATH' ) || exit;

/**
 * CSS generator for one schema control type.
 */
interface ControlInterface {

	/**
	 * Generates the CSS for a control value.
	 *
	 * @param string $selector   Resolved CSS selector.
	 * @param string $property   CSS property, e.g. 'padding'.
	 * @param mixed  $value      Raw attribute value.
	 * @param bool   $responsive Whether the value is { lg, md, sm }.
	 * @return string CSS, or '' for an empty or invalid value.
	 */
	public function generate( string $selector, string $property, $value, bool $responsive ): string;
}
