<?php

namespace PressGang\Snippets\Content;

use enshrined\svgSanitize\Sanitizer;
use PressGang\Snippets\SnippetInterface;

/**
 * Allows SVG files in the media library, sanitising each one as it is uploaded.
 *
 * SVGs are XML and can carry scripts, event handlers and remote references, so
 * every uploaded or sideloaded SVG is cleaned with enshrined/svg-sanitize (the
 * library behind 10up's Safe SVG plugin) before WordPress stores it. A file the
 * sanitiser cannot parse is rejected rather than stored as it is.
 *
 * The sanitiser is a suggested Composer dependency. Without it SVG uploads stay
 * disabled and a doing-it-wrong notice is raised:
 *
 *     composer require enshrined/svg-sanitize
 *
 * Enable it in `config/snippets.php`:
 *
 *     'Content\AllowSvgUploads' => [],
 *
 * Files copied into the uploads folder by other means (WP-CLI imports, seeders)
 * do not pass through the upload filters and are not sanitised.
 */
class AllowSvgUploads implements SnippetInterface {

	/**
	 * Registers the mime type, file type check and upload sanitiser, but only
	 * when the sanitiser is installed.
	 *
	 * @param array<string, mixed> $args Unused.
	 */
	public function __construct( array $args ) {
		if ( ! class_exists( Sanitizer::class ) ) {
			\add_action( 'init', [ $this, 'missing_sanitizer' ] );

			return;
		}

		\add_filter( 'upload_mimes', [ $this, 'allow_svg' ] );
		\add_filter( 'wp_check_filetype_and_ext', [ $this, 'check_svg' ], 10, 3 );
		\add_filter( 'wp_handle_upload_prefilter', [ $this, 'sanitize_upload' ] );
		\add_filter( 'wp_handle_sideload_prefilter', [ $this, 'sanitize_upload' ] );
	}

	/**
	 * Adds the SVG mime type to the allowed upload types.
	 *
	 * @param array<string, string> $mimes Allowed mime types, keyed by extension pattern.
	 *
	 * @return array<string, string>
	 */
	public function allow_svg( array $mimes ): array {
		$mimes['svg'] = 'image/svg+xml';

		return $mimes;
	}

	/**
	 * Accepts a .svg file whose type the server's fileinfo did not recognise.
	 *
	 * Some servers report an SVG without an XML declaration as text/plain or
	 * text/html, and WordPress then refuses it as a mismatched type.
	 *
	 * @param array<string, mixed> $data     File data: ext, type and proper_filename.
	 * @param string               $file     Full path to the file.
	 * @param string               $filename The name of the file as uploaded.
	 *
	 * @return array<string, mixed>
	 */
	public function check_svg( array $data, string $file, string $filename ): array {
		if ( empty( $data['type'] ) && $this->is_svg( $filename ) ) {
			$data['ext']  = 'svg';
			$data['type'] = 'image/svg+xml';
		}

		return $data;
	}

	/**
	 * Replaces an uploaded SVG with its sanitised markup, or rejects it.
	 *
	 * @param array<string, mixed> $file The upload: name, type, tmp_name, error and size.
	 *
	 * @return array<string, mixed>
	 */
	public function sanitize_upload( array $file ): array {
		if ( ! $this->is_svg( (string) ( $file['name'] ?? '' ) ) || empty( $file['tmp_name'] ) ) {
			return $file;
		}

		$dirty = file_get_contents( $file['tmp_name'] );
		$clean = $dirty === false ? false : $this->sanitizer()->sanitize( $dirty );

		if ( $clean === false || $clean === '' ) {
			$file['error'] = \__( 'This SVG could not be sanitised, so it was not uploaded.', THEMENAME );

			return $file;
		}

		file_put_contents( $file['tmp_name'], $clean );

		return $file;
	}

	/**
	 * Raises a doing-it-wrong notice when the snippet is enabled without the sanitiser.
	 *
	 * @return void
	 */
	public function missing_sanitizer(): void {
		\_doing_it_wrong(
			self::class,
			'SVG uploads stay disabled until enshrined/svg-sanitize is installed (composer require enshrined/svg-sanitize).',
			''
		);
	}

	/**
	 * The sanitiser, set to strip remote references such as external images and fonts.
	 *
	 * @return Sanitizer
	 */
	protected function sanitizer(): Sanitizer {
		$sanitizer = new Sanitizer();
		$sanitizer->removeRemoteReferences( true );

		return $sanitizer;
	}

	/**
	 * @param string $filename
	 *
	 * @return bool
	 */
	private function is_svg( string $filename ): bool {
		return strtolower( pathinfo( $filename, PATHINFO_EXTENSION ) ) === 'svg';
	}
}
