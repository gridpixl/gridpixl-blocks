<?php

namespace GridPixl\Blocks\Assets\Css;

use GridPixl\Blocks\Assets\Css\Controls\AbstractControl;

defined( 'ABSPATH' ) || exit;

/**
 * Turns style values into CSS rules by following a style schema.
 */
class RuleGenerator {

	/**
	 * Default block wrapper selector; a schema `$wrapper` entry overrides it.
	 * Rules reference it as `{wrapper}`.
	 */
	private const DEFAULT_WRAPPER = '.gridpixl-block-{id}';

	/**
	 * Attribute holding hover values, keyed like the normal attributes.
	 */
	private const HOVER_ATTRIBUTE = 'hover';

	/**
	 * Class of a hover group; hover rules also match `.gridpixl-hover-group:hover {wrapper}`.
	 */
	public const HOVER_GROUP_CLASS = 'gridpixl-hover-group';

	/**
	 * Generates normal and hover CSS for every schema rule.
	 *
	 * @param array       $schema Style schema keyed by attribute.
	 * @param array       $attrs  Block attributes, including `uniqueId`; style values only for preset data rules.
	 * @param string|null $scope  Block selector for preset data rules, with the specificity of one class.
	 * @return string Generated CSS, normal rules before hover rules.
	 */
	public function generate( array $schema, array $attrs, ?string $scope = null ): string {
		$css       = '';
		$unique_id = (string) ( $attrs[ 'uniqueId' ] ?? '' );
		$wrapper   = is_string( $schema[ '$wrapper' ] ?? null ) && '' !== $schema[ '$wrapper' ]
			? $schema[ '$wrapper' ]
			: self::DEFAULT_WRAPPER;

		$hover      = is_array( $attrs[ self::HOVER_ATTRIBUTE ] ?? null ) ? $attrs[ self::HOVER_ATTRIBUTE ] : [];
		$with_hover = array_merge( $attrs, $hover );
		$hover_css  = '';

		$hover_wrappers = [ $wrapper . ':hover', '.' . self::HOVER_GROUP_CLASS . ':hover ' . $wrapper ];

		if ( null !== $scope ) {
			// Scoped hover rules stay at one class too, so a block's own normal value also wins on hover.
			$wrapper        = $scope;
			$hover_wrappers = [
				$scope . ':where(:hover)',
				$scope . ':where(.' . self::HOVER_GROUP_CLASS . ':hover *)',
			];
		}

		foreach ( $schema as $attr_key => $rules ) {
			// `$`-prefixed keys are schema settings, not attributes.
			if ( str_starts_with( (string) $attr_key, '$' ) || ! is_array( $rules ) ) {
				continue;
			}

			// A schema entry is one rule, or a list of rules when one attribute drives several properties.
			$rule_list = array_is_list( $rules ) ? $rules : [ $rules ];

			foreach ( $rule_list as $rule ) {
				if ( array_key_exists( $attr_key, $attrs ) ) {
					$css .= $this->generate_rule_css( $rule, $attrs[ $attr_key ], $attrs, $unique_id, $wrapper );
				}

				// Hover conditions see normal values overlaid by hover ones.
				if ( array_key_exists( $attr_key, $hover ) && $this->has_hover_rule( $rule ) ) {
					$hover_css .= $this->generate_rule_css( $rule, $hover[ $attr_key ], $with_hover, $unique_id, $hover_wrappers );
				}
			}
		}

		return $css . $hover_css;
	}

	/**
	 * Checks whether a rule has a hover version: not opted out and built on `{wrapper}`.
	 *
	 * @param mixed $rule Schema rule.
	 * @return bool True when the rule has a hover version.
	 */
	private function has_hover_rule( $rule ): bool {
		return is_array( $rule )
		       && false !== ( $rule[ 'hover' ] ?? true )
		       && str_contains( (string) ( $rule[ 'selector' ] ?? '' ), '{wrapper}' );
	}

	/**
	 * Replaces the `{wrapper}` and `{id}` placeholders in a selector.
	 *
	 * @param string $selector  Selector with placeholders.
	 * @param string $wrapper   Wrapper selector.
	 * @param string $unique_id Block unique ID.
	 * @return string Resolved selector.
	 */
	private function resolve_selector( string $selector, string $wrapper, string $unique_id ): string {
		// Replacements run in order, so `{id}` inside the wrapper is resolved too.
		return str_replace( [ '{wrapper}', '{id}' ], [ $wrapper, $unique_id ], $selector );
	}

	/**
	 * Generates the CSS for one schema rule through its control handler.
	 *
	 * @param mixed           $rule      Schema rule.
	 * @param mixed           $value     Attribute value.
	 * @param array           $attrs     Attributes used to evaluate the rule condition.
	 * @param string          $unique_id Block unique ID.
	 * @param string|string[] $wrapper   Wrapper selector, or a list joined into a selector list.
	 * @return string CSS, or '' when the condition fails or the control is unknown.
	 */
	private function generate_rule_css( $rule, $value, array $attrs, string $unique_id, $wrapper ): string {
		if ( ! is_array( $rule ) || ! $this->passes_condition( $rule, $attrs ) ) {
			return '';
		}

		$handler = ControlRegistry::get( $rule[ 'control' ] ?? '' );

		if ( null === $handler ) {
			return '';
		}

		$selector   = implode(
			', ',
			array_map(
				fn( $item ) => $this->resolve_selector( (string) ( $rule[ 'selector' ] ?? '' ), (string) $item, $unique_id ),
				(array) $wrapper,
			),
		);
		$property   = $rule[ 'property' ] ?? '';
		$responsive = (bool) ( $rule[ 'responsive' ] ?? false );
		$value      = $this->apply_value_map( $value, $rule[ 'values' ] ?? null, $responsive );

		return $handler->generate( $selector, $property, $value, $responsive );
	}

	/**
	 * Translates a value through a rule's optional `values` map, per breakpoint when responsive.
	 * Values without a mapping become ''.
	 *
	 * @param mixed      $value      Saved value.
	 * @param array|null $map        Map of saved value => CSS value.
	 * @param bool       $responsive Whether the value is { lg, md, sm }.
	 * @return mixed Mapped value, or the original when there is no map.
	 */
	private function apply_value_map( $value, $map, bool $responsive ) {
		if ( ! is_array( $map ) ) {
			return $value;
		}

		$translate = static function ( $raw ) use ( $map ) {
			return ( is_string( $raw ) || is_int( $raw ) ) && array_key_exists( $raw, $map ) ? $map[ $raw ] : '';
		};

		if ( ! $responsive ) {
			return $translate( $value );
		}

		if ( ! is_array( $value ) ) {
			return [];
		}

		$mapped = [];

		foreach ( array_keys( AbstractControl::BREAKPOINTS ) as $breakpoint ) {
			$mapped[ $breakpoint ] = $translate( $value[ $breakpoint ] ?? null );
		}

		return $mapped;
	}

	/**
	 * Evaluates a rule's optional `condition` against the attributes.
	 *
	 * @param array $rule  Schema rule.
	 * @param array $attrs Block attributes.
	 * @return bool True when there is no condition or it is met.
	 */
	private function passes_condition( array $rule, array $attrs ): bool {
		$condition = $rule[ 'condition' ] ?? null;

		if ( empty( $condition ) || ! is_array( $condition ) ) {
			return true;
		}

		$attribute = $condition[ 'attribute' ] ?? '';

		if ( '' === $attribute || ! array_key_exists( $attribute, $attrs ) ) {
			return false;
		}

		// `in`: the attribute must equal one of the listed values.
		if ( isset( $condition[ 'in' ] ) && is_array( $condition[ 'in' ] ) ) {
			return in_array( $attrs[ $attribute ], $condition[ 'in' ], true );
		}

		if ( ! array_key_exists( 'value', $condition ) ) {
			return ! empty( $attrs[ $attribute ] );
		}

		return $attrs[ $attribute ] === $condition[ 'value' ];
	}
}
