<?php

namespace GridPixl\Blocks\Assets\Css\Controls;

use GridPixl\Blocks\Assets\Css\Support\AbstractControl;

/**
 * Generates typography CSS: font and text properties plus responsive size and spacing.
 */
class Typography extends AbstractControl {

	/** Value key => CSS property, output as-is. */
	private const DIRECT_PROPERTIES = [
		'weight'     => 'font-weight',
		'transform'  => 'text-transform',
		'style'      => 'font-style',
		'decoration' => 'text-decoration',
	];

	/** Value key => CSS property, output as responsive lengths. */
	private const RESPONSIVE_LENGTH_PROPERTIES = [
		'size'          => 'font-size',
		'lineHeight'    => 'line-height',
		'letterSpacing' => 'letter-spacing',
		'wordSpacing'   => 'word-spacing',
	];

	private DirectValue $direct_value;

	private Number $number;

	/**
	 * Creates the direct value and number generators.
	 */
	public function __construct() {
		$this->direct_value = new DirectValue();
		$this->number       = new Number();
	}

	/**
	 * Generates the typography rules.
	 *
	 * @param string $selector   Rule selector.
	 * @param string $property   Unused; typography writes its own properties.
	 * @param mixed  $value      Typography value keyed like DIRECT_PROPERTIES and RESPONSIVE_LENGTH_PROPERTIES.
	 * @param bool   $responsive Unused; lengths are always responsive.
	 * @return string CSS, or '' when the value is empty.
	 */
	public function generate( string $selector, string $property, $value, bool $responsive ): string {
		if ( ! $this->has_valid_target( $selector ) || ! is_array( $value ) ) {
			return '';
		}

		// Font names may be quoted, so family has its own check.
		$css = $this->build_declaration_rule( $selector, 'font-family', $this->sanitize_font_family( $value[ 'family' ] ?? '' ) );

		foreach ( self::DIRECT_PROPERTIES as $key => $css_property ) {
			$css .= $this->direct_value->generate( $selector, $css_property, $this->get_string( $value, $key ), false );
		}

		foreach ( self::RESPONSIVE_LENGTH_PROPERTIES as $key => $css_property ) {
			$css .= $this->number->generate( $selector, $css_property, $value[ $key ] ?? null, true );
		}

		return $css;
	}
}
