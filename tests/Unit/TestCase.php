<?php

namespace PressGang\Tests\Snippets\Unit;

use PressGang\Hooks\HookRegistrar;
use Yoast\WPTestUtils\BrainMonkey\YoastTestCase;

/**
 * Base test case for PressGang Snippets unit tests.
 *
 * Extends YoastTestCase which sets up BrainMonkey and pre-stubs common
 * WordPress functions (wp_parse_args, esc_html__, etc.).
 */
abstract class TestCase extends YoastTestCase {

	/**
	 * Registers a snippet's #[Action] / #[Filter] methods, as the framework's
	 * Configuration\Snippets does after building each snippet.
	 *
	 * @template T of object
	 * @param T $snippet
	 * @return T
	 */
	protected static function boot( object $snippet ): object {
		HookRegistrar::register( $snippet );

		return $snippet;
	}
}
