<?php

namespace GridPixl\Blocks\Core;

use GridPixl\Blocks\Traits\Singleton;

defined( 'ABSPATH' ) || exit;

/**
 * Stores the global colors and fonts and turns them into CSS variables.
 * Blocks refer to them as `var(--gridpixl-primary-color)`, so changing a global value updates every block that uses it.
 */
final class GlobalStyles {

	use Singleton;

	/** Option holding the global styles: [ 'colors' => …, 'custom' => [ { id, name, color } ], 'fonts' => …, 'customFonts' => [ { id, name, font } ] ]. */
	public const OPTION = 'gridpixl_global_styles';

	/** Fixed color slots, in display order. A `-fg` slot is the text color to use on the slot before it. */
	public const COLOR_KEYS = [ 'primary', 'primary-fg', 'secondary', 'secondary-fg', 'accent', 'accent-fg', 'text', 'heading' ];

	/**
	 * Colors used while a slot has no saved value, so a global color is never empty.
	 */
	public const DEFAULT_COLORS = [
		'primary'      => '#351BDA',
		'primary-fg'   => '#FFFFFF',
		'secondary'    => '#020101',
		'secondary-fg' => '#FFFFFF',
		'accent'       => '#92003B',
		'accent-fg'    => '#FFFFFF',
		'text'         => '#475569',
		'heading'      => '#111827',
	];

	/** Fixed font slots, in display order. */
	public const FONT_KEYS = [ 'primary', 'secondary', 'accent' ];

	/** Most custom colors a site can have. */
	private const MAX_CUSTOM_COLORS = 30;

	/** Most custom fonts a site can have. */
	private const MAX_CUSTOM_FONTS = 30;

	/**
	 * Registers the setting.
	 */
	public function init(): void {
		add_action( 'init', [ $this, 'register_setting' ] );
	}

	/**
	 * Registers the option for the REST API (/wp/v2/settings), editable by users who can manage options.
	 */
	public function register_setting(): void {
		register_setting(
			'options',
			self::OPTION,
			[
				'type'              => 'object',
				'default'           => [],
				'sanitize_callback' => [ $this, 'sanitize' ],
				'show_in_rest'      => [
					'schema' => [
						'type'       => 'object',
						'properties' => [
							'colors'      => [
								'type'                 => 'object',
								'additionalProperties' => [ 'type' => 'string' ],
							],
							'custom'      => [
								'type'  => 'array',
								'items' => [
									'type'                 => 'object',
									'additionalProperties' => [ 'type' => 'string' ],
								],
							],
							'fonts'       => [
								'type'                 => 'object',
								'additionalProperties' => [ 'type' => 'string' ],
							],
							'customFonts' => [
								'type'  => 'array',
								'items' => [
									'type'                 => 'object',
									'additionalProperties' => [ 'type' => 'string' ],
								],
							],
						],
					],
				],
			],
		);
	}

	/**
	 * Returns the saved global styles.
	 *
	 * @return array [ 'colors' => key => color, 'custom' => [ { id, name, color } ], 'fonts' => key => font family, 'customFonts' => [ { id, name, font } ] ].
	 */
	public static function get(): array {
		$value = get_option( self::OPTION, [] );
		$value = is_array( $value ) ? $value : [];

		return [
			'colors'      => array_merge( self::DEFAULT_COLORS, is_array( $value[ 'colors' ] ?? null ) ? $value[ 'colors' ] : [] ),
			'custom'      => is_array( $value[ 'custom' ] ?? null ) ? array_values( $value[ 'custom' ] ) : [],
			'fonts'       => is_array( $value[ 'fonts' ] ?? null ) ? $value[ 'fonts' ] : [],
			'customFonts' => is_array( $value[ 'customFonts' ] ?? null ) ? array_values( $value[ 'customFonts' ] ) : [],
		];
	}

	/**
	 * Returns the global styles for the editor scripts.
	 *
	 * @return array Same shape as get() (colors filled with the defaults, fonts only the chosen ones), with `colors` and `fonts` as objects.
	 */
	public static function editor_config(): array {
		$styles = self::get();

		$styles[ 'colors' ] = (object) $styles[ 'colors' ];
		$styles[ 'fonts' ]  = (object) $styles[ 'fonts' ];

		return $styles;
	}

	/**
	 * Keeps the known color and font slots and the custom colors that have a safe value.
	 *
	 * @param mixed $value Submitted global styles.
	 * @return array Sanitized global styles; empty parts are left out.
	 */
	public function sanitize( $value ): array {
		if ( ! is_array( $value ) ) {
			return [];
		}

		$colors       = [];
		$fonts        = [];
		$custom       = [];
		$custom_fonts = [];

		foreach ( self::COLOR_KEYS as $key ) {
			$color = self::clean_color( $value[ 'colors' ][ $key ] ?? '' );

			if ( '' !== $color ) {
				$colors[ $key ] = $color;
			}
		}

		foreach ( self::FONT_KEYS as $key ) {
			$font = self::clean_font( $value[ 'fonts' ][ $key ] ?? '' );

			if ( '' !== $font ) {
				$fonts[ $key ] = $font;
			}
		}

		foreach ( (array) ( $value[ 'custom' ] ?? [] ) as $item ) {
			$id    = is_array( $item ) && is_string( $item[ 'id' ] ?? null ) ? $item[ 'id' ] : '';
			$color = is_array( $item ) ? self::clean_color( $item[ 'color' ] ?? '' ) : '';

			if ( 1 !== preg_match( '/^[a-z0-9]{1,12}$/', $id ) || '' === $color || isset( $custom[ $id ] ) || count( $custom ) >= self::MAX_CUSTOM_COLORS ) {
				continue;
			}

			$name = trim( mb_substr( sanitize_text_field( is_string( $item[ 'name' ] ?? null ) ? $item[ 'name' ] : '' ), 0, 40 ) );

			$custom[ $id ] = [
				'id'    => $id,
				'name'  => '' !== $name ? $name : __( 'Custom color', 'gridpixl-blocks' ),
				'color' => $color,
			];
		}

		foreach ( (array) ( $value[ 'customFonts' ] ?? [] ) as $item ) {
			$id   = is_array( $item ) && is_string( $item[ 'id' ] ?? null ) ? $item[ 'id' ] : '';
			$font = is_array( $item ) ? self::clean_font( $item[ 'font' ] ?? '' ) : '';

			if ( 1 !== preg_match( '/^[a-z0-9]{1,12}$/', $id ) || '' === $font || isset( $custom_fonts[ $id ] ) || count( $custom_fonts ) >= self::MAX_CUSTOM_FONTS ) {
				continue;
			}

			$name = trim( mb_substr( sanitize_text_field( is_string( $item[ 'name' ] ?? null ) ? $item[ 'name' ] : '' ), 0, 40 ) );

			$custom_fonts[ $id ] = [
				'id'   => $id,
				'name' => '' !== $name ? $name : __( 'Custom font', 'gridpixl-blocks' ),
				'font' => $font,
			];
		}

		return array_filter(
			[
				'colors'      => $colors,
				'custom'      => array_values( $custom ),
				'fonts'       => $fonts,
				'customFonts' => array_values( $custom_fonts ),
			],
		);
	}

	/**
	 * Builds the `:root` rule that defines a CSS variable for each global color and font.
	 *
	 * @return string CSS, or '' when nothing is set.
	 */
	public static function css(): string {
		$styles = self::get();
		$vars   = '';

		foreach ( self::COLOR_KEYS as $key ) {
			$color = self::clean_color( $styles[ 'colors' ][ $key ] ?? '' );
			$vars .= '' !== $color && self::DEFAULT_COLORS[ $key ] !== $color ? '--gridpixl-' . $key . '-color:' . $color . ';' : '';
		}

		foreach ( $styles[ 'custom' ] as $item ) {
			$id    = is_array( $item ) && is_string( $item[ 'id' ] ?? null ) ? $item[ 'id' ] : '';
			$color = is_array( $item ) ? self::clean_color( $item[ 'color' ] ?? '' ) : '';
			$vars .= 1 === preg_match( '/^[a-z0-9]{1,12}$/', $id ) && '' !== $color ? '--gridpixl-custom-' . $id . '-color:' . $color . ';' : '';
		}

		foreach ( self::FONT_KEYS as $key ) {
			$font  = self::clean_font( $styles[ 'fonts' ][ $key ] ?? '' );
			$vars .= '' !== $font ? '--gridpixl-' . $key . '-font:' . $font . ';' : '';
		}

		foreach ( $styles[ 'customFonts' ] as $item ) {
			$id    = is_array( $item ) && is_string( $item[ 'id' ] ?? null ) ? $item[ 'id' ] : '';
			$font  = is_array( $item ) ? self::clean_font( $item[ 'font' ] ?? '' ) : '';
			$vars .= 1 === preg_match( '/^[a-z0-9]{1,12}$/', $id ) && '' !== $font ? '--gridpixl-custom-' . $id . '-font:' . $font . ';' : '';
		}

		return '' !== $vars ? ':root{' . $vars . '}' : '';
	}

	/**
	 * Returns the value when it is a hex color or one rgb(), rgba(), hsl() or hsla() color.
	 *
	 * @param mixed $value Value to check.
	 * @return string The color, or ''.
	 */
	private static function clean_color( $value ): string {
		$value = is_string( $value ) ? trim( $value ) : '';

		if ( 1 === preg_match( '/^#[0-9a-f]{3,8}$/i', $value ) || 1 === preg_match( '/^(rgb|rgba|hsl|hsla)\([0-9a-z.,%\s\/+-]*\)$/i', $value ) ) {
			return $value;
		}

		return '';
	}

	/**
	 * Returns the value when it is a font-family list of names, such as `"Open Sans", sans-serif`.
	 * Only letters, digits, spaces, commas, dashes, underscores and balanced quotes are allowed, so the value cannot
	 * end its CSS declaration.
	 *
	 * @param mixed $value Value to check.
	 * @return string The font family, or ''.
	 */
	private static function clean_font( $value ): string {
		$value = is_string( $value ) ? trim( $value ) : '';

		if ( '' === $value
		     || strlen( $value ) > 200
		     || 1 !== preg_match( '/^[A-Za-z0-9 ,\'"_-]+$/', $value )
		     || 0 !== substr_count( $value, '"' ) % 2
		     || 0 !== substr_count( $value, "'" ) % 2 ) {
			return '';
		}

		return $value;
	}
}
