# Changelog

All notable changes to this project will be documented in this file.

## [Unreleased]

## [0.3.0] - 2026-12-09

- `whereInIds()`, `excludeIds()` and `whereParentIn()` accept post objects (`WP_Post`, `Timber\Post`) and collections as well as IDs, so transformed ACF values and already-shown posts can be passed directly.
- Correct the `get()` return PHPDoc to include IDs and ID/parent objects alongside posts.
- Add term `whereMetaExists()` and `whereMetaNotExists()` helpers that omit value and type, matching post existence checks.
- Added `first()` terminal returning the first matching post (or `null`) without modifying the builder.
- Added `wherePageTemplate()` for matching pages by their `_wp_page_template` value.
- `whereInIds()` accepts `allowEmpty: true`; an empty (or all-invalid) ID list then sets `post__in` to `[0]` so the query matches nothing instead of every post.
- `whereTax()` / `orWhereTax()` now accept `null` terms as a no-op, so optional filters can be passed directly (`->whereTax('topic', $topic ?: null)`) without `when()` wrappers.
- Added `orWhereTax()` for `OR` relation `tax_query` clauses, mirroring `orWhereMeta()`.
- Added `QueryModifierAdapter` and `applyTo()` terminal for modifying existing `WP_Query` instances in `pre_get_posts` hooks.
- Added `Bind::orderBy()` and `Binder::orderBy()` for binding a query var to `orderBy()` with fallback default and per-field direction overrides.
- Added `whereMetaLikeAny()` for matching serialised meta fields (e.g. ACF) via nested OR LIKE clauses.
- Added `whereMetaNot()` to exclude posts where a meta key equals a value or was never saved (nested `!= OR NOT EXISTS` sub-group).
- Added `whereMetaExists()` and `whereMetaNotExists()` for meta key presence/absence checks.
- Added macro system (`macro()`, `hasMacro()`, `flushMacros()`) to `Quartermaster` and `TermsBuilder`.
- Added `when()`, `unless()`, and `tap()` fluent helpers to `Quartermaster` and `TermsBuilder`.
- Added `objectIds()`, `slug()`, `name()`, `fields()`, `excludeTree()`, `childOf()`, and `childless()` fluent methods to `TermsBuilder`.
- Added `timber()` terminal to `TermsBuilder` via `Timber::get_terms()` (runtime-guarded).
- Added `get()` terminal to `Quartermaster` posts builder for symmetry with `TermsBuilder`; returns the posts array directly.
- Renamed internal `HasArgs::get()` to `HasArgs::getArg()` to free `get()` for terminal use.
- Added `toArray()` terminal to `Quartermaster`; prefers Timber when available, falls back to WP_Query.

## [0.1.0] - 2026-02-08

- Initial public release of `pressgang/quartermaster`.
- Added fluent, WP-native args builder with zero-side-effects defaults.
- Added explicit query axes for post, author, meta, tax, and date constraints.
- Added explicit pagination, ordering, performance flags, and search helpers.
- Added optional guarded Timber terminal.
- Added debugging/introspection via `toArgs()` and `explain()`.
- Added PHPUnit smoke coverage and CI workflow scaffold.
