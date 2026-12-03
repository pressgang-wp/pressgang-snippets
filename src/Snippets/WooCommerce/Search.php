<?php

namespace PressGang\Snippets\WooCommerce;

use PressGang\Attributes\Action;
use PressGang\Attributes\Filter;
use PressGang\Snippets\SnippetInterface;

/**
 * Customises WooCommerce search by limiting search results to products and
 * ensuring WooCommerce loop pagination totals are set correctly on search pages.
 *
 * Enable this snippet to make WooCommerce search behave consistently in themes
 * that rely on the WooCommerce loop totals for pagination.
 */
class Search implements SnippetInterface {

	/**
	 * @param array<string, mixed> $args Unused; required by SnippetInterface.
	 */
	public function __construct( array $args ) {}

	/**
	 * Restricts search to WooCommerce products.
	 *
	 * @return array<int, string>
	 */
	#[Filter( 'search_post_types' )]
	public function search_post_types(): array {
		return [ 'product' ];
	}

	/**
	 * Ensures WooCommerce loop pagination totals are set on search pages.
	 *
	 * @return void
	 */
	#[Action( 'woocommerce_after_shop_loop', priority: 5 )]
	public function add_search_pagination(): void {
		if ( ! class_exists( 'WooCommerce' ) || ! \is_search() ) {
			return;
		}

		global $wp_query;

		$GLOBALS['woocommerce_loop']['total']       = $wp_query->found_posts;
		$GLOBALS['woocommerce_loop']['total_pages'] = $wp_query->max_num_pages;
	}
}
