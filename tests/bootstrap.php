<?php

/**
 * PHPUnit bootstrap for PressGang Snippets unit tests.
 *
 * Loads the Composer autoloader and defines constants that snippet classes
 * expect at runtime (normally set by WordPress / the parent theme).
 *
 * SnippetInterface and the hook registrar come from the PressGang parent theme,
 * installed as a dev dependency.
 */

require_once __DIR__ . '/stubs/WooCommerce.php';
require_once __DIR__ . '/stubs/WP_Theme_JSON_Data.php';
require_once __DIR__ . '/stubs/WP_Query.php';
require_once __DIR__ . '/stubs/WP_Post.php';
require_once __DIR__ . '/stubs/WP_Term.php';

require_once dirname( __DIR__ ) . '/vendor/autoload.php';

if ( ! defined( 'THEMENAME' ) ) {
	define( 'THEMENAME', 'pressgang-snippets' );
}

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', dirname( __DIR__ ) . '/' );
}

// WordPress time constants used by snippet code.
if ( ! defined( 'MINUTE_IN_SECONDS' ) ) {
	define( 'MINUTE_IN_SECONDS', 60 );
}

if ( ! defined( 'DAY_IN_SECONDS' ) ) {
	define( 'DAY_IN_SECONDS', 86400 );
}
