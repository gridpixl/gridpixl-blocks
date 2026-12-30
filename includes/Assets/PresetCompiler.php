<?php

namespace GridPixl\Blocks\Assets;

use GridPixl\Blocks\Assets\Css\Optimizer;
use GridPixl\Blocks\Assets\Css\RuleGenerator;
use GridPixl\Blocks\Assets\Css\StyleSchema;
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
	 * Returns the class of a block's part name (`part` attribute), which tells apart inner blocks of one type in the
	 * same parent.
	 *
	 * @param mixed $part Part name: 1 to 40 lowercase letters, digits or dashes, starting with a letter.
	 * @return string Class name, equal to the part name, or '' when the name is not valid.
	 */
	public static function part_class( $part ): string {
		return is_string( $part ) && 1 === preg_match( '/^[a-z][a-z0-9-]{0,39}$/D', $part ) ? $part : '';
	}

	/**
	 * Returns the block slug of a child key: a block slug, or a block slug and a part (`{slug}.{part}`).
	 *
	 * @param string $key Key of a child block's style values.
	 * @return string Block slug, or '' when the key is not valid.
	 */
	public static function child_slug( string $key ): string {
		$pieces = explode( '.', $key, 2 );

		return ! isset( $pieces[1] ) || '' !== self::part_class( $pieces[1] ) ? BlockParser::slug( 'gridpixl/' . $pieces[0] ) : '';
	}

	/**
	 * Lists the plugin blocks that own the style of an inner block type (`supports.gridpixlOwnsChildren`), such as a Button
	 * for its Text and Icon. Inside these, the inner block skips its own block type's default style.
	 *
	 * @param string $child Slug of the inner block.
	 * @return string[] Block slugs.
	 */
	public static function owners_of( string $child ): array {
		$slugs = [];

		foreach ( WP_Block_Type_Registry::get_instance()->get_all_registered() as $name => $type ) {
			if ( str_starts_with( $name, 'gridpixl/' ) && in_array( $child, (array) ( $type->supports[ 'gridpixlOwnsChildren' ] ?? [] ), true ) ) {
				$slugs[] = substr( $name, strlen( 'gridpixl/' ) );
			}
		}

		return $slugs;
	}

	/**
	 * Generates the preset data CSS: the default style and the presets of each block type, from saved Style tab values.
	 * Every selector has the specificity of one class: it beats a theme's tag rules, and a block's own Style tab rules,
	 * which load later, always win. A preset rule comes after its block's default rule, so a block with a preset shows the default, changed by the preset. Child block values
	 * (a Button's Text and Icon, or one part, keyed `{slug}.{part}`) apply to those blocks inside the parent and come last. A block type's default style
	 * skips blocks inside a block that owns them (see owners_of()).
	 *
	 * @param array $preset_data Preset data keyed by block slug, e.g. [ 'button' => [ 'style' => […], 'children' => [ 'icon' => […] ], 'presets' => [ [ 'id' => …, 'style' => […], 'children' => […] ] ] ].
	 * @return string Minified CSS, or '' when no block type has values.
	 */
	public static function compile( array $preset_data ): string {
		$css = '';
		// Rules for child blocks come after every block's own rules, so a parent's setting wins over a child's default.
		$child_rules = [];

		foreach ( $preset_data as $slug => $entry ) {
			$slug = (string) $slug;

			if ( '' === BlockParser::slug( 'gridpixl/' . $slug ) || ! is_array( $entry ) ) {
				continue;
			}

			$scope      = '.wp-block-gridpixl-' . $slug;
			// Only the default rule skips owned blocks; a preset class on one is a deliberate choice.
			$skip_owned = implode( '', array_map( static fn( $parent ) => ':not(.wp-block-gridpixl-' . $parent . ' *)', self::owners_of( $slug ) ) );
			$skip_owned = '' === $skip_owned ? '' : ':where(' . $skip_owned . ')';
			// Each group is [ selector of its own rule, its values, selector its child blocks sit under ].
			$groups = [ [ $scope . $skip_owned, $entry, $scope ] ];

			foreach ( (array) ( $entry[ 'presets' ] ?? [] ) as $preset ) {
				$class = is_array( $preset ) ? self::preset_class( $preset[ 'id' ] ?? '' ) : '';

				if ( '' !== $class ) {
					$groups[] = [ $scope . ':where(.' . $class . ')', $preset, $scope . '.' . $class ];
				}
			}

			foreach ( $groups as [ $selector, $group, $parent ] ) {
				$css .= self::generate_rules( $slug, $selector, $group[ 'style' ] ?? [] );

				foreach ( (array) ( $group[ 'children' ] ?? [] ) as $child => $values ) {
					$child_rules[] = [ (string) $child, $parent, $values ];
				}
			}
		}

		foreach ( $child_rules as [ $child, $parent, $values ] ) {
			$child_slug = self::child_slug( $child );

			if ( '' !== $child_slug ) {
				$part     = explode( '.', $child, 2 )[1] ?? '';
				$selector = '.wp-block-gridpixl-' . $child_slug . ':where(' . $parent . ' ' . ( '' === $part ? '*' : '.' . $part ) . ')';
				$css     .= self::generate_rules( $child_slug, $selector, $values );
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
