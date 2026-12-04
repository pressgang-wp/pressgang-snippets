<?php

namespace PressGang\Snippets\Acf;

use PressGang\Snippets\SnippetInterface;

/**
 * Sets the edit-screen metabox priority of chosen ACF field groups.
 *
 * ACF gives sidebar field groups the 'core' priority, so they sit below
 * WordPress's own Publish box. Raising one to 'high' moves it to the top of the
 * sidebar. Groups not listed keep ACF's priority.
 *
 * Enable it in `config/snippets.php`, keyed by field group key:
 *
 *     'Acf\MetaBoxPriority' => [
 *         'group_f931ee22d516' => 'high',
 *     ],
 *
 * Priorities are WordPress's add_meta_box() values: high, core, default or low.
 */
class MetaBoxPriority implements SnippetInterface {

	/**
	 * @var array<string, string> Priority by field group key.
	 */
	protected array $priorities;

	/**
	 * @param array<string, string> $args Priority by field group key.
	 */
	public function __construct( array $args ) {
		$this->priorities = $args;

		\add_filter( 'acf/input/meta_box_priority', [ $this, 'priority' ], 10, 2 );
	}

	/**
	 * Returns the configured priority for the field group, or ACF's own.
	 *
	 * @param string               $priority    The priority ACF chose.
	 * @param array<string, mixed> $field_group The field group settings.
	 *
	 * @return string
	 */
	public function priority( string $priority, array $field_group ): string {
		return $this->priorities[ $field_group['key'] ?? '' ] ?? $priority;
	}
}
