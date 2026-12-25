<?php

namespace GridPixl\Blocks\Traits;

/**
 * Gives a class a single shared instance, created on first access and initialised through init().
 */
trait Singleton {

	/** The shared instance, or null until first access. */
	private static $instance = null;

	/**
	 * Returns the shared instance, creating it on first call.
	 *
	 * @return static The shared instance.
	 */
	public static function instance() {
		if ( null === static::$instance ) {
			static::$instance = new static();
		}

		return static::$instance;
	}

	/**
	 * Runs init(); private so instances come only from instance().
	 */
	private function __construct() {
		$this->init();
	}

	/**
	 * Flags cloning as incorrect usage.
	 */
	public function __clone() {
		_doing_it_wrong(
			__FUNCTION__,
			sprintf( 'Cloning instances of the singleton "%s" class is forbidden.', get_class( $this ) ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			'1.0.0',
		);
	}

	/**
	 * Flags unserializing as incorrect usage.
	 */
	public function __wakeup() {
		_doing_it_wrong(
			__FUNCTION__,
			sprintf( 'Unserializing instances of the singleton "%s" class is forbidden.', get_class( $this ) ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			'1.0.0',
		);
	}

	/**
	 * Sets up the instance; override to register hooks.
	 */
	public function init(): void {}
}
