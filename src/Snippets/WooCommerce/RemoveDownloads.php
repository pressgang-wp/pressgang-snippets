<?php


namespace PressGang\Snippets\WooCommerce;

use PressGang\Attributes\Filter;
use PressGang\Snippets\SnippetInterface;

/**
 * Removes the "Downloads" tab from the WooCommerce My Account navigation
 * menu.
 *
 * Enable this snippet on stores that do not sell downloadable products to
 * simplify the customer account area.
 */
class RemoveDownloads implements SnippetInterface {

	/**
	 * @param array<string, mixed> $args Unused; required by SnippetInterface.
	 */
	public function __construct( array $args ) {}

	/**
	 * Removes the 'downloads' key from the account menu items array.
	 *
	 * @param array<string, string> $items Account menu items.
	 *
	 * @return array<string, string> The filtered menu items.
	 */
	#[Filter( 'woocommerce_account_menu_items' )]
	public function filter_account_menu_items( array $items ): array {
		unset( $items['downloads'] );

		return $items;
	}
}
