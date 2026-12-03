<?php

namespace PressGang\Snippets\Theme;

use PressGang\Attributes\Action;
use PressGang\Snippets\SnippetInterface;

/**
 * Removes all registered intermediate image sizes on init.
 *
 * Enable this snippet to prevent WordPress from generating intermediate
 * image sizes (useful if your theme handles responsive images manually).
 * Use with caution, as this removes all sizes, including plugin-registered ones.
 */
class RemoveImageSizes implements SnippetInterface {

	/**
	 * @param array<string, mixed> $args Unused; required by SnippetInterface.
	 */
	public function __construct( array $args ) {}

	/**
	 * Removes all intermediate image sizes.
	 *
	 * @return void
	 */
	#[Action( 'init', priority: 1000 )]
	public function remove_sizes(): void {
		foreach ( \get_intermediate_image_sizes() as $size ) {
			\remove_image_size( $size );
		}
	}
}
