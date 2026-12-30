<?php

namespace GridPixl\Blocks\Assets\Css;

use GridPixl\Blocks\Assets\Css\Controls\Background;
use GridPixl\Blocks\Assets\Css\Controls\Border;
use GridPixl\Blocks\Assets\Css\Controls\BoxShadow;
use GridPixl\Blocks\Assets\Css\Controls\Color;
use GridPixl\Blocks\Assets\Css\Controls\ControlInterface;
use GridPixl\Blocks\Assets\Css\Controls\Dimensions;
use GridPixl\Blocks\Assets\Css\Controls\DirectValue;
use GridPixl\Blocks\Assets\Css\Controls\Filter;
use GridPixl\Blocks\Assets\Css\Controls\Number;
use GridPixl\Blocks\Assets\Css\Controls\Offset;
use GridPixl\Blocks\Assets\Css\Controls\Transition;
use GridPixl\Blocks\Assets\Css\Controls\Typography;

defined( 'ABSPATH' ) || exit;

/**
 * Maps schema control types to their CSS generator classes and caches one instance per type.
 */
class ControlRegistry {

	/** Control type => generator class name. */
	private static array $map = [
		'select'     => DirectValue::class,
		'choose'     => DirectValue::class,
		'color'      => Color::class,
		'number'     => Number::class,
		'dimensions' => Dimensions::class,
		'offset'     => Offset::class,
		'border'     => Border::class,
		'background' => Background::class,
		'boxShadow'  => BoxShadow::class,
		'filter'     => Filter::class,
		'typography' => Typography::class,
		'transition' => Transition::class,
	];

	/** Cached generator instances keyed by control type. */
	private static array $instances = [];

	/**
	 * Returns the generator for a control type.
	 *
	 * @param string $type Control type.
	 * @return ControlInterface|null Generator, or null for an unknown type.
	 */
	public static function get( string $type ): ?ControlInterface {
		if ( ! isset( self::$map[ $type ] ) ) {
			return null;
		}

		if ( ! isset( self::$instances[ $type ] ) ) {
			self::$instances[ $type ] = new self::$map[ $type ]();
		}

		return self::$instances[ $type ];
	}
}
