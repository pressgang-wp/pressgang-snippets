## PressGang Snippets (hook library)

Reusable hook-based behaviours live in `pressgang-wp/pressgang-snippets`,
enabled per theme in `config/snippets.php` (class => constructor args).

- Library snippets are namespaced by category: `Theme\`, `Content\`, `Acf\`,
  `Integration\`, `Seo\`, `Google\`, `WooCommerce\`
  (e.g. `'Theme\DisableEmojis' => []`,
  `'Content\RegisterTaxonomyForPostType' => ['taxonomy' => 'category', 'post_type' => 'page']`).
- Before writing a theme snippet, check the library
  (`vendor/pressgang-wp/pressgang-snippets/src/Snippets/`) for a 1:1
  equivalent and prefer it.
- Custom theme snippets implement `PressGang\Snippets\SnippetInterface` and do
  one thing. Declare hooks on public methods with `#[Action( 'init' )]` /
  `#[Filter( 'query_vars', priority: 20 )]` (`PressGang\Attributes\*`); the
  framework registers them when it builds the snippet. Call `add_action()` /
  `add_filter()` in the constructor only for hook names built at runtime or
  registrations that depend on a condition.
- The library's own snippets use these attributes, so it needs PressGang 2.1
  or later: update the framework and this package together.
