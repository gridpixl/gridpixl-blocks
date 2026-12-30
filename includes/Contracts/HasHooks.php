<?php

namespace GridPixl\Blocks\Contracts;

defined( 'ABSPATH' ) || exit;

/**
 * A service that connects to WordPress through actions and filters. Creating one has no side effects.
 */
interface HasHooks {

	/**
	 * Adds the actions and filters of the service.
	 */
	public function register_hooks(): void;
}
