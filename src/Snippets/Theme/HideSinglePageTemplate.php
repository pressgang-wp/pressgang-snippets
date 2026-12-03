<?php

namespace PressGang\Snippets\Theme;

use PressGang\Attributes\Filter;
use PressGang\Snippets\SnippetInterface;

/**
 * Removes the single-page template from the page template dropdown in the
 * WordPress admin.
 *
 * Enable this snippet when the single-page template should not be selectable
 * for pages. No configuration required.
 */
class HideSinglePageTemplate implements SnippetInterface {

	/**
	 * @param array<string, mixed> $args Unused; required by SnippetInterface.
	 */
	public function __construct( array $args ) {}

	/**
	 * Filters the theme page templates list to remove the single-page template.
	 *
	 * @param array<string, string> $page_templates Page templates array.
	 *
	 * @return array<string, string> Modified templates array.
	 */
	#[Filter( 'theme_page_templates', priority: 20 )]
	public function hide_single_page_template( array $page_templates ): array {
		unset( $page_templates['page-templates/single-page.php'] );

		return $page_templates;
	}
}
