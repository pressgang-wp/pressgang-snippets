<?php

namespace PressGang\Snippets\Integration;

use PressGang\Attributes\Filter;
use PressGang\Snippets\SnippetInterface;

/**
 * Disables Mailchimp for WooCommerce's tracking cookie.
 */
class MailchimpForWooCommerceDisableCookie implements SnippetInterface {

	/**
	 * @param array<string, mixed> $args Unused; required by SnippetInterface.
	 */
	public function __construct( array $args ) {}

	/**
	 * @return bool
	 */
	#[Filter( 'mailchimp_allowed_to_use_cookie' )]
	public function disable_cookie(): bool {
		return false;
	}
}
