<?php

namespace PressGang\Snippets\Theme;

use PressGang\Attributes\Filter;
use PressGang\Snippets\SnippetInterface;

/**
 * Adds a "Custom Styles" group to TinyMCE's style dropdown using configured
 * style formats.
 *
 * Enable this snippet to expose custom editor styles in the WYSIWYG. Styles
 * can be passed via $args['styles'] (array of TinyMCE format definitions). If
 * a Config class is available, it will fall back to Config::get('wysiwyg_styles').
 */
class WysiwygStyles implements SnippetInterface {

	/**
	 * @var array<int, array<string, mixed>>
	 */
	private array $styles;

	/**
	 * Stores style configuration.
	 *
	 * @param array{styles?: array<int, array<string, mixed>>} $args
	 */
	public function __construct( array $args ) {
		$this->styles = $args['styles'] ?? $this->get_config_styles();
	}

	/**
	 * Adds the style selector to the TinyMCE toolbar.
	 *
	 * @param array<int, string> $buttons
	 *
	 * @return array<int, string>
	 */
	#[Filter( 'mce_buttons_2' )]
	public function show_tinymce_format( array $buttons ): array {
		array_unshift( $buttons, 'styleselect' );

		return $buttons;
	}

	/**
	 * Adds custom styles to the TinyMCE style_formats list.
	 *
	 * @param array<string, mixed> $settings
	 *
	 * @return array<string, mixed>
	 */
	#[Filter( 'tiny_mce_before_init' )]
	public function show_custom_styles_dropdown( array $settings ): array {
		if ( empty( $this->styles ) ) {
			return $settings;
		}

		$style_formats = [
			[
				'title' => "Custom Styles",
				'items' => $this->styles,
			],
		];

		$settings['style_formats_merge'] = true;
		$settings['style_formats']       = \wp_json_encode( $style_formats );

		return $settings;
	}

	/**
	 * Resolve style formats from Config when available.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private function get_config_styles(): array {
		if ( class_exists( 'Config' ) && method_exists( 'Config', 'get' ) ) {
			$styles = \Config::get( 'wysiwyg_styles' );
			if ( is_array( $styles ) ) {
				return $styles;
			}
		}

		return [];
	}
}
