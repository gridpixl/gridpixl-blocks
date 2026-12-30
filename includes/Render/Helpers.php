<?php

namespace GridPixl\Blocks\Render;

use enshrined\svgSanitize\Sanitizer;
use GridPixl\Blocks\Assets\PresetCompiler;
use GridPixl\Blocks\Assets\Css\RuleGenerator;
use WP_HTML_Tag_Processor;

defined( 'ABSPATH' ) || exit;

/**
 * Server-side rendering helpers for block markup: attributes, links, images, icons and sanitizing.
 */
final class Helpers {

	/** Attributes whose value is a URL; cleaned with esc_url_raw() to drop unsafe protocols. */
	private const URL_ATTRIBUTES = [ 'href', 'src', 'action', 'formaction', 'poster', 'cite', 'background', 'xlink:href' ];

	/** Elements that are interactive content and may not appear inside a link. */
	private const INTERACTIVE_TAGS = [ 'A', 'BUTTON', 'DETAILS', 'EMBED', 'IFRAME', 'INPUT', 'LABEL', 'SELECT', 'TEXTAREA' ];

	/**
	 * Builds a block's wrapper attributes: core block classes, the unique, preset and part classes, and the user's HTML attributes.
	 *
	 * @param array $attributes Block attributes.
	 * @param array $extra      Extra attributes; `class` is merged, others override.
	 * @return string Attribute string for the wrapper element.
	 */
	public static function wrapper_attributes( array $attributes, array $extra = [] ): string {
		$html = self::html_attributes( $attributes[ 'htmlAttributes' ] ?? [] );

		// Classes are added to, never replace, the block's own.
		$classes = [
			self::unique_class( $attributes[ 'uniqueId' ] ?? '' ),
			// preset chosen in the block's Style tab.
			PresetCompiler::preset_class( $attributes[ 'preset' ] ?? '' ),
			// Part of the parent block, which its presets can style.
			PresetCompiler::part_class( $attributes[ 'part' ] ?? '' ),
			// Hover group: hovering this block shows its inner blocks' hover styles.
			true === ( $attributes[ 'hoverChildren' ] ?? false ) ? RuleGenerator::HOVER_GROUP_CLASS : '',
			$html[ 'class' ] ?? '',
			$extra[ 'class' ] ?? '',
		];

		unset( $html[ 'class' ] );

		$wrapper = array_merge( $html, $extra, [ 'class' => implode( ' ', array_filter( $classes ) ) ] );

		return get_block_wrapper_attributes( $wrapper );
	}

	/**
	 * Converts a list of { name, value } pairs to name => value, keeping only safe names and values.
	 * Classes merge, ids and URLs are validated, and a later duplicate wins; values are escaped on output.
	 *
	 * @param mixed $list List of { name, value } pairs.
	 * @return array Safe attributes keyed by name.
	 */
	public static function html_attributes( $list ): array {
		if ( ! is_array( $list ) ) {
			return [];
		}

		$result = [];

		foreach ( $list as $item ) {
			if ( ! is_array( $item ) ) {
				continue;
			}

			$name  = is_string( $item[ 'name' ] ?? null ) ? strtolower( trim( $item[ 'name' ] ) ) : '';
			$value = $item[ 'value' ] ?? '';
			$value = is_scalar( $value ) && ! is_bool( $value ) ? trim( (string) $value ) : '';

			if ( ! self::is_allowed_attribute_name( $name ) ) {
				continue;
			}

			if ( 'class' === $name ) {
				$result[ 'class' ] = trim( ( $result[ 'class' ] ?? '' ) . ' ' . self::sanitize_classes( $value ) );
				continue;
			}

			$is_url = in_array( $name, self::URL_ATTRIBUTES, true );

			if ( 'id' === $name ) {
				$value = self::sanitize_id( $value );
			} elseif ( $is_url ) {
				$value = esc_url_raw( $value );
			}

			// An invalid id or an unsafe URL (e.g. javascript:) leaves nothing to output.
			if ( ( 'id' === $name || $is_url ) && '' === $value ) {
				continue;
			}

			$result[ $name ] = $value;
		}

		if ( isset( $result[ 'class' ] ) && '' === $result[ 'class' ] ) {
			unset( $result[ 'class' ] );
		}

		return $result;
	}

	/**
	 * Checks whether an attribute name is safe: a plain name, not an on… handler, srcdoc or inline style.
	 *
	 * @param string $name Lowercase attribute name.
	 * @return bool True when the name is safe to output.
	 */
	public static function is_allowed_attribute_name( string $name ): bool {
		return 1 === preg_match( '/^[a-z_:][a-z0-9_.:-]*$/', $name ) && ! str_starts_with( $name, 'on' ) && ! in_array( $name, [ 'srcdoc', 'style' ], true );
	}

	/**
	 * Applies a block's wrapper attributes to the first tag of the markup, so no extra wrapper is needed.
	 * Classes are merged; other attributes replace existing ones.
	 *
	 * @param string $html       Markup whose first tag is the root element.
	 * @param array  $attributes Block attributes.
	 * @param array  $extra      Extra attributes, as in wrapper_attributes().
	 * @return string Updated markup, or the input when it has no tag.
	 */
	public static function with_block_attributes( string $html, array $attributes, array $extra = [] ): string {
		$root = new WP_HTML_Tag_Processor( $html );

		if ( ! $root->next_tag() ) {
			return $html;
		}

		$wrapper = new WP_HTML_Tag_Processor( '<div ' . self::wrapper_attributes( $attributes, $extra ) . '>' );
		$wrapper->next_tag();

		foreach ( $wrapper->get_attribute_names_with_prefix( '' ) ?? [] as $name ) {
			$value = $wrapper->get_attribute( $name );

			if ( 'class' === $name ) {
				foreach ( preg_split( '/\s+/', (string) $value, - 1, PREG_SPLIT_NO_EMPTY ) as $class ) {
					$root->add_class( $class );
				}

				continue;
			}

			$root->set_attribute( $name, $value );
		}

		return $root->get_updated_html();
	}

	/**
	 * Wraps markup in an <a class="gridpixl-block-link"> built from a link value.
	 *
	 * @param string $inner Markup to wrap.
	 * @param mixed  $link  Link value ({ url, isExternal, nofollow }).
	 * @return string Linked markup, or `$inner` unchanged when there is no URL.
	 */
	public static function link( string $inner, $link ): string {
		$attrs = self::link_attributes( $link );

		if ( empty( $attrs[ 'href' ] ) ) {
			return $inner;
		}

		$a = new WP_HTML_Tag_Processor( '<a></a>' );
		$a->next_tag();
		self::set_attributes( $a, $attrs );
		$a->add_class( 'gridpixl-block-link' );

		return substr( $a->get_updated_html(), 0, - 4 ) . $inner . '</a>';
	}

	/**
	 * Applies a link value's attributes (href, target, rel) to the first tag of the markup.
	 *
	 * @param string $html Markup whose first tag is the link element.
	 * @param mixed  $link Link value, as in link().
	 * @return string Updated markup, or `$html` unchanged when there is no URL.
	 */
	public static function with_link_attributes( string $html, $link ): string {
		$attrs = self::link_attributes( $link );
		$root  = new WP_HTML_Tag_Processor( $html );

		if ( empty( $attrs[ 'href' ] ) || ! $root->next_tag() ) {
			return $html;
		}

		self::set_attributes( $root, $attrs );

		return $root->get_updated_html();
	}

	/**
	 * Sets attributes on the current tag.
	 *
	 * @param WP_HTML_Tag_Processor $tag   Processor positioned on the tag.
	 * @param array                 $attrs Attributes keyed by name.
	 */
	private static function set_attributes( WP_HTML_Tag_Processor $tag, array $attrs ): void {
		foreach ( $attrs as $name => $value ) {
			$tag->set_attribute( $name, $value );
		}
	}

	/**
	 * Removes <a> tags from inline HTML, keeping their content.
	 * Nested links are invalid HTML, so text inside a link element must not contain links.
	 *
	 * @param string $html Inline HTML.
	 * @return string HTML without links.
	 */
	public static function strip_links( string $html ): string {
		return (string) preg_replace( '/<\/?a\b[^>]*>/i', '', $html );
	}

	/**
	 * Wraps markup in an <a> carrying the link's attributes, for a link inside an element.
	 * Skipped when there is no URL or the markup already holds interactive content.
	 *
	 * @param string $html Markup to link.
	 * @param mixed  $link Link value, as in link().
	 * @return string Linked markup, or `$html` unchanged.
	 */
	public static function inner_link( string $html, $link ): string {
		if ( ! self::has_link( $link ) || self::has_interactive_content( $html ) ) {
			return $html;
		}

		return self::with_link_attributes( '<a class="gridpixl-block-inner-link">' . $html . '</a>', $link );
	}

	/**
	 * Turns <button> elements into <span>s, keeping their attributes (except `type`) and content.
	 * Used inside a link, where buttons are invalid HTML.
	 *
	 * @param string $html Markup that may contain buttons.
	 * @return string Markup without <button> elements.
	 */
	public static function buttons_to_spans( string $html ): string {
		$html = (string) preg_replace_callback(
			'/<button\b([^>]*)>/i',
			static fn( array $match ): string => '<span' . preg_replace( '/\stype\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $match[1] ) . '>',
			$html
		);

		return (string) preg_replace( '/<\/button\s*>/i', '</span>', $html );
	}

	/**
	 * Checks whether a link value has a usable URL.
	 *
	 * @param mixed $link Link value ({ url, isExternal, nofollow }).
	 * @return bool True when the link would be output.
	 */
	public static function has_link( $link ): bool {
		return ! empty( self::link_attributes( $link )[ 'href' ] );
	}

	/**
	 * Checks whether markup contains a link, button or other interactive element.
	 * Such content must not be placed inside a link.
	 *
	 * @param string $html Markup to scan.
	 * @return bool True when an interactive element is found.
	 */
	public static function has_interactive_content( string $html ): bool {
		$tags = new WP_HTML_Tag_Processor( $html );

		while ( $tags->next_tag() ) {
			if ( $tags->is_tag_closer() ) {
				continue;
			}

			$name = $tags->get_tag();

			if ( in_array( $name, self::INTERACTIVE_TAGS, true ) ) {
				return true;
			}

			if ( in_array( $name, [ 'AUDIO', 'VIDEO' ], true ) && null !== $tags->get_attribute( 'controls' ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Builds the attributes of a link value; values are raw and must be escaped on output.
	 *
	 * @param mixed $link Link value ({ url, isExternal, nofollow }).
	 * @return array Attributes keyed by name: href, target, rel.
	 */
	private static function link_attributes( $link ): array {
		if ( ! is_array( $link ) ) {
			return [];
		}

		$attrs = [];

		if ( ! empty( $link[ 'url' ] ) && is_string( $link[ 'url' ] ) ) {
			$attrs[ 'href' ] = esc_url_raw( $link[ 'url' ] );
		}

		if ( ! empty( $link[ 'isExternal' ] ) ) {
			$attrs[ 'target' ] = '_blank';
		}

		if ( ! empty( $link[ 'nofollow' ] ) ) {
			$attrs[ 'rel' ] = 'nofollow';
		}

		return $attrs;
	}

	/**
	 * Validates an HTML tag name against an allow list.
	 *
	 * @param mixed  $value   Tag name.
	 * @param array  $allowed Allowed lowercase tag names.
	 * @param string $default Tag used when the value is not allowed.
	 * @return string Allowed tag name.
	 */
	public static function tag( $value, array $allowed, string $default ): string {
		$tag = is_string( $value ) ? strtolower( trim( $value ) ) : '';

		return in_array( $tag, $allowed, true ) ? $tag : $default;
	}

	/**
	 * Filters rich text HTML like post content.
	 * Attributes can be written outside the editor (REST, MCP), so they are never trusted as-is.
	 *
	 * @param mixed $content Rich text HTML.
	 * @return string Safe HTML, or '' when there is no text.
	 */
	public static function rich_text( $content ): string {
		$html = is_string( $content ) ? wp_kses_post( $content ) : '';

		return '' !== trim( $html ) ? $html : '';
	}

	/**
	 * Builds an <img> for an image value: the attachment at the chosen size when it exists, else the saved URL.
	 *
	 * @param mixed $image Image value ({ id, url, size }).
	 * @return string <img> markup, or '' when there is no image.
	 */
	public static function image( $image ): string {
		if ( ! is_array( $image ) ) {
			return '';
		}

		$id   = absint( $image[ 'id' ] ?? 0 );
		$size = is_string( $image[ 'size' ] ?? null ) && '' !== $image[ 'size' ] ? $image[ 'size' ] : 'full';

		if ( $id && wp_attachment_is_image( $id ) ) {
			return wp_get_attachment_image( $id, $size );
		}

		$url = is_string( $image[ 'url' ] ?? null ) ? $image[ 'url' ] : '';

		return '' !== $url ? sprintf( '<img src="%s" alt="" />', esc_url( $url ) ) : '';
	}

	/**
	 * Sanitizes an SVG string and prepares it to fill its container, use currentColor and hide from assistive tech.
	 * Sanitized on every render because attributes can be written outside the editor.
	 *
	 * @param array|null $icon Icon value with an `svg` string.
	 * @return string Safe <svg> markup, or '' when there is no usable SVG.
	 */
	public static function render_svg( $icon ): string {
		$svg = is_array( $icon ) && is_string( $icon[ 'svg' ] ?? null ) ? trim( $icon[ 'svg' ] ) : '';

		if ( '' === $svg ) {
			return '';
		}

		$sanitizer = new Sanitizer();
		$sanitizer->removeRemoteReferences( true );
		$sanitizer->removeXMLTag( true );

		$svg = $sanitizer->sanitize( $svg );

		if ( ! is_string( $svg ) ) {
			return '';
		}

		$tag = new WP_HTML_Tag_Processor( $svg );

		if ( ! $tag->next_tag( 'svg' ) ) {
			return '';
		}

		$tag->remove_attribute( 'width' );
		$tag->remove_attribute( 'height' );

		if ( 'none' !== strtolower( trim( (string) $tag->get_attribute( 'fill' ) ) ) ) {
			$tag->set_attribute( 'fill', 'currentColor' );
		}

		$tag->set_attribute( 'style', 'width: 100%; height: 100%; overflow: visible;' );
		$tag->set_attribute( 'aria-hidden', 'true' );

		return $tag->get_updated_html();
	}

	/**
	 * Returns the full-size URL of an image value.
	 *
	 * @param mixed $image Image value ({ id, url }).
	 * @return string Full-size URL, or ''.
	 */
	public static function image_full_url( $image ): string {
		if ( ! is_array( $image ) ) {
			return '';
		}

		$id = absint( $image[ 'id' ] ?? 0 );

		if ( $id && wp_attachment_is_image( $id ) ) {
			return (string) wp_get_attachment_image_url( $id, 'full' );
		}

		return is_string( $image[ 'url' ] ?? null ) ? $image[ 'url' ] : '';
	}

	/**
	 * Builds the `gridpixl-block-{id}` class that generated CSS targets.
	 *
	 * @param mixed $unique_id Block unique ID.
	 * @return string Class name, or '' when the ID is empty.
	 */
	public static function unique_class( $unique_id ): string {
		$id = is_string( $unique_id ) ? (string) preg_replace( '/[^A-Za-z0-9_-]/', '', $unique_id ) : '';

		return '' !== $id ? 'gridpixl-block-' . $id : '';
	}

	/**
	 * Validates an HTML id: a letter followed by letters, digits, `_` or `-`.
	 *
	 * @param mixed $id Id value.
	 * @return string The id, or '' when invalid.
	 */
	public static function sanitize_id( $id ): string {
		$value = is_string( $id ) ? trim( $id ) : '';

		return preg_match( '/^[A-Za-z][\w-]*$/', $value ) ? $value : '';
	}

	/**
	 * Keeps only valid class names from a space-separated list.
	 *
	 * @param mixed $classes Space-separated class names.
	 * @return string Valid class names.
	 */
	public static function sanitize_classes( $classes ): string {
		if ( ! is_string( $classes ) ) {
			return '';
		}

		$valid = array_filter(
			preg_split( '/\s+/', $classes ),
			static fn( $name ) => (bool) preg_match( '/^-?[_a-zA-Z][\w-]*$/', $name ),
		);

		return implode( ' ', $valid );
	}
}
