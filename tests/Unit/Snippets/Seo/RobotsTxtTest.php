<?php

namespace PressGang\Tests\Snippets\Unit\Snippets\Seo;

use Brain\Monkey\Filters;
use PressGang\Snippets\Seo\RobotsTxt;
use PressGang\Tests\Snippets\Unit\TestCase;

/**
 * @covers \PressGang\Snippets\Seo\RobotsTxt
 */
class RobotsTxtTest extends TestCase {

	public function test_registers_filter(): void {
		Filters\expectAdded( 'robots_txt' )->once();

		self::boot( new RobotsTxt( [] ) );
	}

	public function test_filter_robots_txt_uses_generic_wordpress_defaults(): void {
		$snippet = self::boot( new RobotsTxt( [] ) );

		$output = $snippet->filter_robots_txt( '', true );

		$this->assertSame(
			"User-agent: *\nDisallow: /wp-admin/\nAllow: /wp-admin/admin-ajax.php",
			$output
		);
	}

	public function test_filter_robots_txt_uses_configured_rules(): void {
		$snippet = self::boot( new RobotsTxt(
			[
				'allow'       => '/wp-admin/admin-ajax.php',
				'disallow'    => [
					'/calendar',
					'/*?*yith_wcan=1',
					'/*?add-to-cart=',
				],
				'sitemap_url' => 'https://example.com/sitemap_index.xml',
			]
		) );

		$output = $snippet->filter_robots_txt( '', true );

		$this->assertSame(
			"User-agent: *\nDisallow: /calendar\nDisallow: /*?*yith_wcan=1\nDisallow: /*?add-to-cart=\nAllow: /wp-admin/admin-ajax.php\nSitemap: https://example.com/sitemap_index.xml",
			$output
		);
	}

	public function test_configured_empty_rule_lists_override_defaults(): void {
		$snippet = self::boot( new RobotsTxt(
			[
				'allow'    => [],
				'disallow' => [],
			]
		) );

		$output = $snippet->filter_robots_txt( '', true );

		$this->assertSame( 'User-agent: *', $output );
	}
}
