<?php

namespace GridPixl\Blocks\Assets\Css;

defined( 'ABSPATH' ) || exit;

/**
 * Merges simple CSS rules by media query and selector, keeping the last value of each property.
 * Handles flat rules and single-level @media blocks only.
 */
class Optimizer {

	/** Rules grouped as context ('' or @media) => selector => [ 'order', 'declarations' ]. */
	private array $contexts = [];

	/** Contexts in first-seen order. */
	private array $context_order = [];

	/**
	 * Parses CSS, merges duplicate selectors and renders it back.
	 *
	 * @param string $css CSS to optimize.
	 * @return string Merged CSS.
	 */
	public function optimize( string $css ): string {
		$this->contexts      = [];
		$this->context_order = [];

		$this->parse( $css );

		return $this->render();
	}

	/**
	 * Splits CSS into rules and adds each to its context.
	 *
	 * @param string $css CSS to parse.
	 */
	private function parse( string $css ): void {
		preg_match_all(
			'/@media\s*([^{]+)\{\s*([^{}]+)\{([^{}]*)\}\s*\}|([^{}@]+)\{([^{}]*)\}/',
			$css,
			$matches,
			PREG_SET_ORDER,
		);

		foreach ( $matches as $match ) {
			if ( ! empty( $match[ 1 ] ) ) {
				$this->add_rule(
					'@media ' . trim( $match[ 1 ] ),
					trim( $match[ 2 ] ),
					trim( $match[ 3 ] ),
				);

				continue;
			}

			$this->add_rule( '', trim( $match[ 4 ] ), trim( $match[ 5 ] ) );
		}
	}

	/**
	 * Adds a rule's declarations; a repeated property overwrites the earlier value but keeps its position.
	 *
	 * @param string $context      '' or an @media prelude.
	 * @param string $selector     Rule selector.
	 * @param string $declarations Declaration block contents.
	 */
	private function add_rule( string $context, string $selector, string $declarations ): void {
		if ( ! isset( $this->contexts[ $context ] ) ) {
			$this->contexts[ $context ] = [];
			$this->context_order[]      = $context;
		}

		if ( ! isset( $this->contexts[ $context ][ $selector ] ) ) {
			$this->contexts[ $context ][ $selector ] = [
				'order'        => [],
				'declarations' => [],
			];
		}

		foreach ( explode( ';', $declarations ) as $declaration ) {
			$declaration = trim( $declaration );

			if ( '' === $declaration || false === strpos( $declaration, ':' ) ) {
				continue;
			}

			[ $property, $value ] = array_map( 'trim', explode( ':', $declaration, 2 ) );

			if ( '' === $property || '' === $value ) {
				continue;
			}

			if ( ! array_key_exists( $property, $this->contexts[ $context ][ $selector ][ 'declarations' ] ) ) {
				$this->contexts[ $context ][ $selector ][ 'order' ][] = $property;
			}

			$this->contexts[ $context ][ $selector ][ 'declarations' ][ $property ] = $value;
		}
	}

	/**
	 * Renders every context in first-seen order.
	 *
	 * @return string CSS.
	 */
	private function render(): string {
		$css = '';

		foreach ( $this->context_order as $context ) {
			$rules = $this->render_rules( $this->contexts[ $context ] );

			if ( '' === $rules ) {
				continue;
			}

			$css .= '' === $context ? $rules : $context . '{' . $rules . '}';
		}

		return $css;
	}

	/**
	 * Renders the rules of one context, skipping selectors without declarations.
	 *
	 * @param array $selectors Selector => [ 'order', 'declarations' ].
	 * @return string CSS.
	 */
	private function render_rules( array $selectors ): string {
		$css = '';

		foreach ( $selectors as $selector => $data ) {
			$declarations = '';

			foreach ( $data[ 'order' ] as $property ) {
				$declarations .= $property . ':' . $data[ 'declarations' ][ $property ] . ';';
			}

			if ( '' !== $declarations ) {
				$css .= $selector . '{' . $declarations . '}';
			}
		}

		return $css;
	}
}
