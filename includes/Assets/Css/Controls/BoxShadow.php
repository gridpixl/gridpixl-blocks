<?php

namespace GridPixl\Blocks\Assets\Css\Controls;

use GridPixl\Blocks\Assets\Css\Support\AbstractControl;

/**
 * Generates a box-shadow declaration from a list of shadows.
 */
class BoxShadow extends AbstractControl {

	/**
	 * Generates the box-shadow rule, per breakpoint when responsive.
	 *
	 * @param string $selector   Rule selector.
	 * @param string $property   CSS property.
	 * @param mixed  $value      List of shadows, or { lg, md, sm } lists when responsive.
	 * @param bool   $responsive Whether the value is responsive.
	 * @return string CSS.
	 */
	public function generate( string $selector, string $property, $value, bool $responsive ): string {
		return $this->generate_static_or_responsive( $selector, $property, $value, $responsive, [ $this, 'build_shadows_value' ] );
	}

	/**
	 * Joins the valid shadows into a comma-separated box-shadow value.
	 *
	 * @param mixed       $value      List of shadows.
	 * @param string|null $breakpoint Unused.
	 * @return string CSS value, or ''.
	 */
	protected function build_shadows_value( $value, ?string $breakpoint = null ): string {
		if ( ! is_array( $value ) ) {
			return '';
		}

		$shadows = array_filter( array_map( [ $this, 'build_shadow_value' ], $value ) );

		return implode( ', ', $shadows );
	}

	/**
	 * Builds one shadow; missing lengths default to 0px.
	 *
	 * @param mixed $shadow Shadow ({ horizontal, vertical, blur, spread, color, position }).
	 * @return string Shadow value, or '' without a color.
	 */
	private function build_shadow_value( $shadow ): string {
		if ( ! is_array( $shadow ) ) {
			return '';
		}

		$color = $this->sanitize_css_color( $this->get_string( $shadow, 'color' ) );

		if ( '' === $color ) {
			return '';
		}

		$horizontal = $this->resolve_shadow_length( $shadow[ 'horizontal' ] ?? null );
		$vertical   = $this->resolve_shadow_length( $shadow[ 'vertical' ] ?? null );
		$blur       = $this->resolve_shadow_length( $shadow[ 'blur' ] ?? null );
		$spread     = $this->resolve_shadow_length( $shadow[ 'spread' ] ?? null );
		$inset      = ( 'inside' === ( $shadow[ 'position' ] ?? '' ) ) ? 'inset ' : '';

		return $inset . $horizontal . ' ' . $vertical . ' ' . $blur . ' ' . $spread . ' ' . $color;
	}

	/**
	 * Resolves a shadow length from a { value, unit } array or a plain value.
	 *
	 * @param mixed $value Length.
	 * @return string CSS length, or '0px' when invalid.
	 */
	private function resolve_shadow_length( $value ): string {
		$length = $this->resolve_number_length( $value, self::DEFAULT_UNIT );

		return '' !== $length ? $length : '0px';
	}
}
