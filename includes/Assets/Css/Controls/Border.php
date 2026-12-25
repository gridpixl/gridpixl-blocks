<?php

namespace GridPixl\Blocks\Assets\Css\Controls;

use GridPixl\Blocks\Assets\Css\Support\AbstractControl;
use GridPixl\Blocks\Assets\Css\Support\ControlInterface;

/**
 * Generates border CSS: style, width, color and radius.
 */
class Border extends AbstractControl {

	private const ALLOWED_TYPES = [ 'none', 'solid', 'double', 'dotted', 'dashed', 'groove' ];

	/** Generator for border-width and border-radius. */
	private ControlInterface $width_control;

	/** Generator for border-color. */
	private ControlInterface $color_control;

	/**
	 * Sets the width and color generators.
	 *
	 * @param ControlInterface|null $width_control Width and radius generator; defaults to Dimensions.
	 * @param ControlInterface|null $color_control Color generator; defaults to Color.
	 */
	public function __construct( ?ControlInterface $width_control = null, ?ControlInterface $color_control = null ) {
		$this->width_control = $width_control ?? new Dimensions();
		$this->color_control = $color_control ?? new Color();
	}

	/**
	 * Generates border CSS; width and color are written only for a visible style.
	 *
	 * @param string $selector   Rule selector.
	 * @param string $property   Unused; border writes its own properties.
	 * @param mixed  $value      Border value ({ type, width, color, radius }).
	 * @param bool   $responsive Unused; width and radius are always responsive.
	 * @return string CSS, or '' when the value is empty.
	 */
	public function generate( string $selector, string $property, $value, bool $responsive ): string {
		if ( ! $this->has_valid_target( $selector ) || ! is_array( $value ) ) {
			return '';
		}

		$type = $this->normalize_type( $value[ 'type' ] ?? '' );

		$css = '';

		if ( '' !== $type ) {
			$css .= $this->build_declaration_rule( $selector, 'border-style', $type );

			if ( 'none' !== $type ) {
				$css .= $this->width_control->generate( $selector, 'border-width', $this->get_array( $value, 'width' ), true );
				$css .= $this->color_control->generate( $selector, 'border-color', $value[ 'color' ] ?? '', false );
			}
		}

		$css .= $this->width_control->generate( $selector, 'border-radius', $this->get_array( $value, 'radius' ), true );

		return $css;
	}

	/**
	 * Validates a border style.
	 *
	 * @param mixed $type Border style.
	 * @return string Allowed style, or ''.
	 */
	private function normalize_type( $type ): string {
		$type = is_string( $type ) ? trim( $type ) : '';

		return in_array( $type, self::ALLOWED_TYPES, true ) ? $type : '';
	}
}
