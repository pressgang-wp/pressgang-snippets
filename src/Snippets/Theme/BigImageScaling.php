<?php


namespace PressGang\Snippets\Theme;

use PressGang\Attributes\Filter;
use PressGang\Snippets\SnippetInterface;

/**
 * Overrides the WordPress "big image" scaling threshold — the maximum pixel
 * dimension at which uploaded images are automatically down-scaled.
 *
 * WordPress defaults to 2560 px. Enable this snippet to raise (or lower) that
 * limit — for example, to 2880 px to support Retina hero images without
 * WordPress silently resizing them on upload.
 *
 * @link https://developer.wordpress.org/reference/hooks/big_image_size_threshold/
 */
class BigImageScaling implements SnippetInterface {

	/**
	 * Default maximum pixel dimension for images.
	 */
	const DEFAULT_IMAGE_MAX_WIDTH = 2880;

	/**
	 * Maximum pixel dimension for uploaded images.
	 *
	 * @var int
	 */
	protected int $image_max_width;

	/**
	 * Stores the configured maximum dimension.
	 *
	 * @param array<string, mixed> $args Optional. Supports:
	 *     - 'image_max_width': int — maximum pixel dimension (default 2880).
	 */
	public function __construct( array $args ) {
		$this->image_max_width = $args['image_max_width'] ?? self::DEFAULT_IMAGE_MAX_WIDTH;
	}

	/**
	 * Returns the configured maximum image dimension, replacing the WordPress
	 * default of 2560 px.
	 *
	 * @return int The maximum pixel dimension for image scaling.
	 */
	#[Filter( 'big_image_size_threshold', priority: 999 )]
	public function big_image_size_threshold(): int {
		return $this->image_max_width;
	}
}
