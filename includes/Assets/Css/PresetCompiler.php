<?php

namespace GridPixl\Blocks\Assets\Css;

use MatthiasMullie\Minify\CSS as CssMinifier;
use WP_Block_Type_Registry;

defined( 'ABSPATH' ) || exit;

/**
 * Compiles the preset data CSS: the default style and the presets of each block type.
 */
class PresetCompiler {

	/**
	 * Class prefix of a preset; a block applies a preset with `gridpixl-preset-{id}`.
	 */
	public const PRESET_CLASS_PREFIX = 'gridpixl-preset-';

	/**
	 * Returns the class that applies a preset, or '' when the id is not a valid preset id.
	 *
	 * @param mixed $id Preset id: 1 to 16 lowercase letters or digits.
	 * @return string Class name, e.g. 'gridpixl-preset-a1b2c3d4', or ''.
	 */
	public static function preset_class( $id ): string {
		return is_string( $id ) && 1 === preg_match( '/^[a-z0-9]{1,16}$/', $id ) ? self::PRESET_CLASS_PREFIX . $id : '';
	}

	/**
	 * Lists the plugin blocks that own the style of their inner blocks (`supports.gridpixlOwnsChildren`), such as a Button
	 * with its Text and Icon. Inner blocks of these skip their own block type's default style.
	 *
	 * @return string[] Block slugs.
	 */
	public static function owner_slugs(): array {
		$slugs = [];

		foreach ( WP_Block_Type_Registry::get_instance()->get_all_registered() as $name => $type ) {
			if ( str_starts_with( $name, 'gridpixl/' ) && ! empty( $type->supports[ 'gridpixlOwnsChildren' ] ) ) {
				$slugs[] = substr( $name, strlen( 'gridpixl/' ) );
			}
		}

		return $slugs;
	}

	/**
	 * Generates the preset data CSS: the default style and the presets of each block type, from saved Style tab values.
	 * Selectors are wrapped in `:where()`, so a block's own Style tab rules always win. A preset rule comes after
	 * its block's default rule, so a block with a preset shows the default, changed by the preset. Child block values
	 * (a Button's Text and Icon) apply to those blocks inside the parent and come last. A block type's default style
	 * skips blocks inside a block that owns its inner blocks (see owner_slugs()).
	 *
	 * @param array $preset_data Preset data keyed by block slug, e.g. [ 'button' => [ 'style' => […], 'children' => [ 'icon' => […] ], 'presets' => [ [ 'id' => …, 'style' => […], 'children' => […] ] ] ].
	 * @return string Minified CSS, or '' when no block type has values.
	 */
	public static function compile( array $preset_data ): string {
		$css = '';
		// Rules for child blocks come after every block's own rules, so a parent's setting wins over a child's default.
		$child_rules = [];
		// Only the default rule skips owned blocks; a preset class on one is a deliberate choice.
		$skip_owned = implode( '', array_map( static fn( $parent ) => ':not(.wp-block-gridpixl-' . $parent . ' *)', self::owner_slugs() ) );

		foreach ( $preset_data as $slug => $entry ) {
			$slug = (string) $slug;

			if ( '' === Compiler::block_slug( 'gridpixl/' . $slug ) || ! is_array( $entry ) ) {
				continue;
			}

			$scope  = '.wp-block-gridpixl-' . $slug;
			// Each group is [ selector of its own rule, its values, selector its child blocks sit under ].
			$groups = [ [ $scope . $skip_owned, $entry, $scope ] ];

			foreach ( (array) ( $entry[ 'presets' ] ?? [] ) as $preset ) {
				$class = is_array( $preset ) ? self::preset_class( $preset[ 'id' ] ?? '' ) : '';

				if ( '' !== $class ) {
					$groups[] = [ $scope . '.' . $class, $preset, $scope . '.' . $class ];
				}
			}

			foreach ( $groups as [ $selector, $group, $parent ] ) {
				$css .= self::generate_rules( $slug, $selector, $group[ 'style' ] ?? [] );

				foreach ( (array) ( $group[ 'children' ] ?? [] ) as $child => $values ) {
					$child_rules[] = [ (string) $child, $parent . ' .wp-block-gridpixl-' . $child, $values ];
				}
			}
		}

		foreach ( $child_rules as [ $child, $selector, $values ] ) {
			if ( '' !== Compiler::block_slug( 'gridpixl/' . $child ) ) {
				$css .= self::generate_rules( $child, $selector, $values );
			}
		}

		$css = ( new Optimizer() )->optimize( $css );

		return '' === $css ? '' : ( new CssMinifier( $css ) )->minify();
	}

	/**
	 * Generates the CSS of style values for a block type under a selector.
	 *
	 * @param string $slug     Block slug.
	 * @param string $selector Selector the rules apply to.
	 * @param mixed  $values   Style values.
	 * @return string CSS, or '' when there are no values.
	 */
	private static function generate_rules( string $slug, string $selector, $values ): string {
		return is_array( $values ) && ! empty( $values )
			? ( new RuleGenerator() )->generate( StyleSchema::for_block( $slug ), $values, $selector )
			: '';
	}
}
