<?php

namespace PressGang\Snippets\Content;

use PressGang\Attributes\Action;
use PressGang\Snippets\SnippetInterface;

/**
 * Adds an "Author" dropdown filter to admin post list tables so editors can
 * quickly filter posts by author.
 *
 * Enable this snippet to make author filtering available in the admin post
 * and page list screens. No configuration required.
 */
class AdminAuthorFilter implements SnippetInterface {

	/**
	 * @param array<string, mixed> $args Unused; required by SnippetInterface.
	 */
	public function __construct( array $args ) {}

	/**
	 * Outputs a dropdown of authors in the admin list table filters.
	 *
	 * @return void
	 */
	#[Action( 'restrict_manage_posts' )]
	public function filter_by_the_author(): void {
		$params = [
			'name'            => 'author',
			'show_option_all' => \__( 'All Authors', THEMENAME ),
		];

		if ( isset( $_GET['user'] ) ) {
			$params['selected'] = \absint( $_GET['user'] );
		}

		\wp_dropdown_users( $params );
	}
}
