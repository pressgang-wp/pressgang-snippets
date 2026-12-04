<?php

namespace PressGang\Tests\Snippets\Unit\Snippets\Acf;

use Brain\Monkey\Filters;
use PressGang\Snippets\Acf\MetaBoxPriority;
use PressGang\Tests\Snippets\Unit\TestCase;

/**
 * @covers \PressGang\Snippets\Acf\MetaBoxPriority
 */
class MetaBoxPriorityTest extends TestCase {

	/**
	 * @return void
	 */
	public function test_registers_priority_filter(): void {
		Filters\expectAdded( 'acf/input/meta_box_priority' )->once();

		new MetaBoxPriority( [] );
	}

	/**
	 * @return void
	 */
	public function test_listed_group_gets_its_priority_and_others_keep_acfs(): void {
		$snippet = new MetaBoxPriority( [ 'group_people' => 'high' ] );

		self::assertSame( 'high', $snippet->priority( 'core', [ 'key' => 'group_people' ] ) );
		self::assertSame( 'core', $snippet->priority( 'core', [ 'key' => 'group_other' ] ) );
		self::assertSame( 'core', $snippet->priority( 'core', [] ) );
	}
}
