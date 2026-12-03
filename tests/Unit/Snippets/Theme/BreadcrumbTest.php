<?php

namespace PressGang\Tests\Snippets\Unit\Snippets\Theme;

use Brain\Monkey\Filters;
use Brain\Monkey\Functions;
use PressGang\Snippets\Theme\Breadcrumb;
use PressGang\Tests\Snippets\Unit\TestCase;

/**
 * @covers \PressGang\Snippets\Theme\Breadcrumb
 */
class BreadcrumbTest extends TestCase {

	/**
	 * @return void
	 */
	public function test_registers_twig_filter(): void {
		Filters\expectAdded( 'timber/twig' )->once();

		self::boot( new Breadcrumb( [] ) );
	}

	/**
	 * @return void
	 */
	public function test_add_to_twig_adds_breadcrumb_function(): void {
		$snippet = self::boot( new Breadcrumb( [] ) );

		$twig = \Mockery::mock( \Twig\Environment::class );
		$twig->shouldReceive( 'addFunction' )
			->once()
			->with( \Mockery::on( function ( $fn ) {
				return $fn instanceof \Twig\TwigFunction && $fn->getName() === 'breadcrumb';
			} ) );

		$result = $snippet->add_to_twig( $twig );

		$this->assertSame( $twig, $result );
	}

	/**
	 * @return void
	 */
	public function test_generate_links_returns_empty_for_front_page(): void {
		$snippet = self::boot( new Breadcrumb( [] ) );

		Functions\expect( 'is_front_page' )->once()->andReturn( true );

		$snippet->generate_links();

		$this->assertEmpty( $snippet->breadcrumbs );
	}

	/**
	 * @return void
	 */
	public function test_generate_links_builds_home_and_page_breadcrumbs(): void {
		$snippet = self::boot( new Breadcrumb( [] ) );

		Functions\expect( 'is_front_page' )->once()->andReturn( false );

		// append_home_link
		Functions\expect( '_x' )
			->once()
			->with( 'Home', 'Breadcrumb', THEMENAME )
			->andReturn( 'Home' );

		Functions\expect( 'home_url' )
			->with( '/' )
			->once()
			->andReturn( 'https://example.com' );

		// Conditional checks — only is_page returns true
		Functions\expect( 'is_category' )->once()->andReturn( false );
		Functions\expect( 'is_tag' )->once()->andReturn( false );
		Functions\expect( 'is_tax' )->once()->andReturn( false );
		Functions\expect( 'is_archive' )->once()->andReturn( false );
		Functions\expect( 'is_single' )->once()->andReturn( false );
		Functions\expect( 'is_page' )->once()->andReturn( true );

		// handle_page: global $post with no parent
		$post              = \Mockery::mock( '\WP_Post' );
		$post->post_parent = 0;
		$GLOBALS['post']   = $post;

		Functions\expect( 'get_the_title' )
			->once()
			->andReturn( 'About Us' );

		// Paged check
		Functions\expect( 'get_query_var' )
			->once()
			->with( 'paged' )
			->andReturn( 0 );

		$snippet->generate_links();

		$this->assertCount( 2, $snippet->breadcrumbs );

		// First: home link
		$this->assertSame( 'Home', $snippet->breadcrumbs[0]['title'] );
		$this->assertSame( 'https://example.com', $snippet->breadcrumbs[0]['url'] );

		// Second: current page
		$this->assertSame( 'About Us', $snippet->breadcrumbs[1]['title'] );
		$this->assertNull( $snippet->breadcrumbs[1]['url'] );
	}

	/**
	 * @return void
	 */
	public function test_generate_links_omits_home_when_disabled(): void {
		$snippet = self::boot( new Breadcrumb( [ 'home' => false ] ) );

		Functions\expect( 'is_front_page' )->once()->andReturn( false );
		Functions\expect( '_x' )->never();
		Functions\expect( 'home_url' )->never();

		Functions\expect( 'is_category' )->once()->andReturn( false );
		Functions\expect( 'is_tag' )->once()->andReturn( false );
		Functions\expect( 'is_tax' )->once()->andReturn( false );
		Functions\expect( 'is_archive' )->once()->andReturn( false );
		Functions\expect( 'is_single' )->once()->andReturn( false );
		Functions\expect( 'is_page' )->once()->andReturn( true );

		$post              = \Mockery::mock( '\WP_Post' );
		$post->post_parent = 0;
		$GLOBALS['post']   = $post;

		Functions\expect( 'get_the_title' )
			->once()
			->andReturn( 'About Us' );

		Functions\expect( 'get_query_var' )
			->once()
			->with( 'paged' )
			->andReturn( 0 );

		$snippet->generate_links();

		$this->assertCount( 1, $snippet->breadcrumbs );
		$this->assertSame( 'About Us', $snippet->breadcrumbs[0]['title'] );
	}

	/**
	 * @return void
	 */
	public function test_post_type_page_replaces_archive_link_with_its_ancestors(): void {
		$snippet = self::boot( new Breadcrumb( [ 'post_type_pages' => [ 'person' => 'about/people' ] ] ) );

		$about              = \Mockery::mock( '\WP_Post' );
		$about->ID          = 1;
		$about->post_parent = 0;

		$people              = \Mockery::mock( '\WP_Post' );
		$people->ID          = 2;
		$people->post_parent = 1;

		$person              = \Mockery::mock( '\WP_Post' );
		$person->post_parent = 0;
		$GLOBALS['post']     = $person;

		Functions\expect( 'get_post_type' )->once()->andReturn( 'person' );
		Functions\expect( 'get_page_by_path' )->once()->with( 'about/people' )->andReturn( $people );
		Functions\expect( 'get_post_type_archive_link' )->never();
		Functions\expect( 'get_post_ancestors' )->once()->with( 2 )->andReturn( [ 1 ] );
		Functions\when( 'get_the_title' )->alias( fn ( $post = null ) => match ( $post ) {
			1 => 'About',
			$people => 'People',
			default => 'Jane Doe',
		} );
		Functions\when( 'get_permalink' )->alias( fn ( $post ) => $post === 1 ? '/about/' : '/about/people/' );
		Functions\expect( 'get_the_category' )->once()->andReturn( [] );
		Functions\expect( 'taxonomy_exists' )->andReturn( false );

		$method = new \ReflectionMethod( $snippet, 'handle_single' );
		$method->invoke( $snippet );

		$this->assertSame(
			[ [ 'About', '/about/' ], [ 'People', '/about/people/' ], [ 'Jane Doe', null ] ],
			array_map( fn ( $crumb ) => [ $crumb['title'], $crumb['url'] ], $snippet->breadcrumbs )
		);
	}
}
