<?php

namespace PressGang\Tests\Snippets\Unit\Snippets\Content;

use Brain\Monkey\Filters;
use Brain\Monkey\Functions;
use PressGang\Snippets\Content\AllowSvgUploads;
use PressGang\Tests\Snippets\Unit\TestCase;

/**
 * @covers \PressGang\Snippets\Content\AllowSvgUploads
 */
class AllowSvgUploadsTest extends TestCase {

	/**
	 * @var array<int, string> Temporary files to delete after each test.
	 */
	private array $files = [];

	/**
	 * @return void
	 */
	protected function tear_down(): void {
		array_map( 'unlink', array_filter( $this->files, 'file_exists' ) );
		parent::tear_down();
	}

	/**
	 * @return void
	 */
	public function test_constructor_registers_mime_check_and_sanitise_filters(): void {
		Filters\expectAdded( 'upload_mimes' )->once();
		Filters\expectAdded( 'wp_check_filetype_and_ext' )->once();
		Filters\expectAdded( 'wp_handle_upload_prefilter' )->once();
		Filters\expectAdded( 'wp_handle_sideload_prefilter' )->once();

		self::boot( new AllowSvgUploads( [] ) );
	}

	/**
	 * @return void
	 */
	public function test_svg_mime_is_added(): void {
		$mimes = ( self::boot( new AllowSvgUploads( [] ) ) )->allow_svg( [ 'jpg|jpeg' => 'image/jpeg' ] );

		self::assertSame( 'image/svg+xml', $mimes['svg'] );
		self::assertSame( 'image/jpeg', $mimes['jpg|jpeg'] );
	}

	/**
	 * @return void
	 */
	public function test_unrecognised_svg_type_is_accepted(): void {
		$snippet = self::boot( new AllowSvgUploads( [] ) );
		$unknown = [ 'ext' => false, 'type' => false, 'proper_filename' => false ];

		$data = $snippet->check_svg( $unknown, '/tmp/x', 'logo.SVG' );
		self::assertSame( 'image/svg+xml', $data['type'] );
		self::assertSame( 'svg', $data['ext'] );

		self::assertSame( $unknown, $snippet->check_svg( $unknown, '/tmp/x', 'notes.txt' ) );
	}

	/**
	 * @return void
	 */
	public function test_upload_is_stripped_of_scripts_handlers_and_remote_references(): void {
		$file = $this->upload( 'logo.svg', '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="10" height="10">'
			. '<script>alert(1)</script>'
			. '<rect width="10" height="10" fill="#2d558e" onclick="alert(2)"/>'
			. '<image xlink:href="https://example.com/track.png" width="1" height="1"/>'
			. '</svg>' );

		$result = ( self::boot( new AllowSvgUploads( [] ) ) )->sanitize_upload( $file );
		$clean  = file_get_contents( $file['tmp_name'] );

		self::assertSame( 0, $result['error'] );
		self::assertStringContainsString( '<rect', $clean );
		self::assertStringNotContainsString( '<script', $clean );
		self::assertStringNotContainsString( 'onclick', $clean );
		self::assertStringNotContainsString( 'example.com', $clean );
	}

	/**
	 * @return void
	 */
	public function test_unparseable_svg_is_rejected(): void {
		Functions\stubTranslationFunctions();
		$file = $this->upload( 'broken.svg', 'not xml at all <' );

		$result = ( self::boot( new AllowSvgUploads( [] ) ) )->sanitize_upload( $file );

		self::assertIsString( $result['error'] );
		self::assertNotEmpty( $result['error'] );
	}

	/**
	 * @return void
	 */
	public function test_other_uploads_are_left_alone(): void {
		$file = $this->upload( 'photo.jpg', '<script>not an svg</script>' );

		self::assertSame( $file, ( self::boot( new AllowSvgUploads( [] ) ) )->sanitize_upload( $file ) );
		self::assertSame( '<script>not an svg</script>', file_get_contents( $file['tmp_name'] ) );
	}

	/**
	 * A $_FILES-style upload whose temporary file holds the given contents.
	 *
	 * @param string $name
	 * @param string $contents
	 *
	 * @return array<string, mixed>
	 */
	private function upload( string $name, string $contents ): array {
		$tmp = tempnam( sys_get_temp_dir(), 'svg' );
		file_put_contents( $tmp, $contents );
		$this->files[] = $tmp;

		return [ 'name' => $name, 'type' => '', 'tmp_name' => $tmp, 'error' => 0, 'size' => strlen( $contents ) ];
	}
}
