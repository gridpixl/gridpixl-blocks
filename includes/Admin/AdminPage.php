<?php

namespace GridPixl\Blocks\Admin;

defined( 'ABSPATH' ) || exit;

/**
 * The address of the plugin's admin page: its slug, its screen ID and the URLs of its routes.
 */
final class AdminPage {

	/** Menu slug of the top-level menu and the page. */
	public const SLUG = 'gridpixl-blocks';

	/** Screen ID of the page, which is also its hook suffix. WordPress builds it from the slug. */
	public const SCREEN_ID = 'toplevel_page_' . self::SLUG;

	/**
	 * Returns the admin URL of a route of the page's app.
	 *
	 * @param string $route Route, e.g. '/design/presets/button/default'.
	 * @return string URL with the route after the '#'.
	 */
	public static function route_url( string $route = '' ): string {
		return admin_url( 'admin.php?page=' . self::SLUG ) . ( '' !== $route ? '#' . $route : '' );
	}
}
