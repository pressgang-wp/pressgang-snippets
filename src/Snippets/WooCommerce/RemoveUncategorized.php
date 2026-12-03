<?php


namespace PressGang\Snippets\WooCommerce;

use PressGang\Attributes\Filter;
use PressGang\Snippets\SnippetInterface;

/**
 * Hides the default "Uncategorized" product category from the shop page's
 * subcategory listing by excluding it via the
 * woocommerce_product_subcategories_args filter.
 *
 * Enable this snippet to keep the shop page tidy when the default product
 * category is not meaningful.
 */
class RemoveUncategorized implements SnippetInterface {

	/**
	 * @param array<string, mixed> $args Unused; required by SnippetInterface.
	 */
	public function __construct( array $args ) {}

	/**
	 * Adds the default product category ID to the 'exclude' key so
	 * WooCommerce omits "Uncategorized" from subcategory listings.
	 *
	 * @param array<string, mixed> $args Subcategory query arguments.
	 *
	 * @return array<string, mixed> The modified arguments.
	 */
	#[Filter( 'woocommerce_product_subcategories_args' )]
	public function remove_uncategorized_category( array $args ): array {
		$args['exclude'] = \get_option( 'default_product_cat' );

		return $args;
	}
}
