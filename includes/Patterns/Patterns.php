<?php

namespace GridPixl\Blocks\Patterns;

use GridPixl\Blocks\Contracts\HasHooks;
use WP_Error;
use WP_REST_Request;
use WP_REST_Response;
use WP_REST_Server;

defined( 'ABSPATH' ) || exit;

/**
 * The pattern manager: picks the pattern source, serves it through the REST API and loads the editor button and
 * modal. The editor only talks to these routes, so a remote source can replace the local one without a change there.
 */
final class Patterns implements HasHooks {

	/** REST namespace of the plugin. */
	private const REST_NAMESPACE = 'gridpixl-blocks/v1';

	/** Script and style handle of the editor app. */
	private const HANDLE = 'gridpixl-patterns';

	/**
	 * Creates the pattern manager.
	 *
	 * @param PatternSource $default_source Source used unless a filter returns another one.
	 */
	public function __construct( private readonly PatternSource $default_source ) {}

	/**
	 * Hooks the REST routes and the editor assets.
	 */
	public function register_hooks(): void {
		add_action( 'rest_api_init', [ $this, 'register_routes' ] );
		add_action( 'enqueue_block_editor_assets', [ $this, 'enqueue' ] );
	}

	/**
	 * Returns the pattern source. The `gridpixl_blocks_pattern_source` filter can return another PatternSource.
	 *
	 * @return PatternSource Source of the patterns.
	 */
	public function source(): PatternSource {
		$source = apply_filters( 'gridpixl_blocks_pattern_source', $this->default_source );

		return $source instanceof PatternSource ? $source : $this->default_source;
	}

	/**
	 * Registers the list route and the single pattern route. Both are for users who can edit posts.
	 */
	public function register_routes(): void {
		register_rest_route(
			self::REST_NAMESPACE,
			'/patterns',
			[
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => [ $this, 'get_patterns' ],
				'permission_callback' => [ $this, 'can_edit' ],
			],
		);

		register_rest_route(
			self::REST_NAMESPACE,
			'/patterns/(?P<id>[a-z0-9-]+)',
			[
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => [ $this, 'get_pattern' ],
				'permission_callback' => [ $this, 'can_edit' ],
			],
		);
	}

	/**
	 * Checks that the user can edit posts.
	 *
	 * @return bool True when the user may use the patterns.
	 */
	public function can_edit(): bool {
		return current_user_can( 'edit_posts' );
	}

	/**
	 * Returns the categories and the patterns without their content.
	 *
	 * @return WP_REST_Response `{ categories, patterns }`.
	 */
	public function get_patterns(): WP_REST_Response {
		$source = $this->source();

		return new WP_REST_Response(
			[
				'categories' => PatternSanitizer::categories( $source->categories() ),
				'patterns'   => PatternSanitizer::patterns( $source->patterns() ),
			],
		);
	}

	/**
	 * Returns one pattern's cleaned block markup.
	 *
	 * @param WP_REST_Request $request Request with the `id` route parameter.
	 * @return WP_REST_Response|WP_Error `{ id, content }`, or a 404 error.
	 */
	public function get_pattern( WP_REST_Request $request ) {
		$id      = (string) $request[ 'id' ];
		$content = 1 === preg_match( PatternSanitizer::ID_PATTERN, $id ) ? $this->source()->content( $id ) : null;

		if ( null === $content ) {
			return new WP_Error( 'gridpixl_pattern_not_found', __( 'Pattern not found.', 'gridpixl-blocks' ), [ 'status' => 404 ] );
		}

		return new WP_REST_Response(
			[
				'id'      => $id,
				'content' => PatternSanitizer::clean( $content ),
			],
		);
	}

	/**
	 * Loads the editor button and modal in the post and site editors.
	 */
	public function enqueue(): void {
		$asset_file = GRIDPIXL_BLOCKS_ASSETS_PATH . 'patterns/index.asset.php';

		if ( ! file_exists( $asset_file ) || ! current_user_can( 'edit_posts' ) ) {
			return;
		}

		$asset = require $asset_file;

		wp_enqueue_script(
			self::HANDLE,
			GRIDPIXL_BLOCKS_ASSETS . 'patterns/index.js',
			$asset[ 'dependencies' ],
			$asset[ 'version' ],
			true,
		);
		wp_set_script_translations( self::HANDLE, 'gridpixl-blocks' );

		wp_enqueue_style(
			self::HANDLE,
			GRIDPIXL_BLOCKS_ASSETS . 'patterns/index.css',
			[ 'wp-components' ],
			$asset[ 'version' ],
		);
	}
}
