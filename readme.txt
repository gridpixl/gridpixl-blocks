=== GridPixl Blocks – Gutenberg Blocks & Patterns for Block Editor & FSE ===
Contributors: gridpixl
Tags: blocks, gutenberg, block editor, page builder, block patterns
Requires at least: 7.0
Tested up to: 7.2
Requires PHP: 8.2
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Lightweight Gutenberg blocks with a built-in design system: global colors and fonts, presets, responsive styling and 80+ ready-made patterns.

== Description ==

GridPixl Blocks is a set of Gutenberg blocks built around one design system. Set your global colors and fonts once and every block follows them. Lay out pages, templates and template parts with full site editing, using containers, responsive styling, ready-made patterns and advanced style options.

**Blocks**

* **Container**: group blocks and arrange them with flexbox or grid.
* **Heading**: a title from H1 to H6.
* **Text**: a paragraph, div or span with rich formatting.
* **Icon**: a vector icon from the built-in libraries, or your own SVG.
* **Image**: an image with responsive sizing, an optional link and full styling control.
* **Button**: a call-to-action link with text and an optional icon.
* **List**: a bulleted or icon list. Each item is a List Item block with an icon and text.
* **Counter**: a number that counts up when it scrolls into view, with an optional prefix, suffix and title.

**One design system for every block**

* Global colors: Primary, Secondary and Accent, each with a matching Foreground color for the text on top of it, plus Text and Heading colors. Add your own custom colors.
* Global fonts: choose a Primary, Secondary and Accent font from the WordPress font library, and add your own named custom fonts.
* Pick any global color or font in a block's color or typography control. Change it once under GridPixl > Design and every block that uses it updates.
* Presets: set the default look of each block type, and add more presets for other looks. Pick a preset in a block's Style tab, and its own settings still win.
* A Design page with a live preview, so you can see your colors, fonts and presets before you save.

**Patterns**

* A "GridPixl Patterns" button in the editor header opens a library of 80+ ready-made sections and full pages built with GridPixl blocks.
* Browse by category, search by name or keyword, and insert a pattern with one click.
* The patterns are included in the plugin and use your colors, fonts and presets.

**Style every block**

* Layout, size, spacing, position, typography, background, border, effects.
* Responsive values for desktop, tablet and mobile.
* A Normal and Hover state for each style, with transitions.
* Per-block HTML attributes (id, class, data-*, aria-*) and links.
* Copy styles, Paste styles and Reset styles in the block menu, to reuse a block's look on other blocks or start over.

**Fast by design**

* Lightweight output: each block prints clean, simple markup with no extra wrappers.
* Your styles are saved as compact CSS files, so pages stay quick for your visitors.
* A fast editor: browse thousands of icons without slowing down your page editing.

**Safe by default**

* SVG icons and uploaded SVG files are sanitized, and block content is filtered before it is output.

== Installation ==

1. Upload the `gridpixl-blocks` folder to the `/wp-content/plugins/` directory, or install the plugin from the Plugins screen in WordPress.
2. Activate the plugin through the Plugins screen.
3. Open the block editor and find the blocks in the "GridPixl Blocks" category, or click "GridPixl Patterns" in the editor header to insert a ready-made pattern.
4. Open GridPixl in the admin menu to set your global colors, fonts and presets on the Design page.

== Frequently Asked Questions ==

= Does it work with any theme? =

Yes. The blocks work with block themes and classic themes that support the block editor.

= Where are the generated styles stored? =

As small CSS files in `wp-content/uploads/gridpixl-blocks/`, one per post or template. They are rebuilt when the content is saved.

= Where do I change colors and fonts for the whole site? =

Open GridPixl > Design in the admin menu. Set the global colors and fonts there, then pick them in a block's color or typography control. Blocks that use a global value update when you change it.

= What is a preset? =

A preset is a saved look for a block type, for example a Button or a Heading. Each block type has a Default preset that styles every block of that type, and you can add more presets and choose one in a block's Style tab. A block's own Style tab settings always win over its preset.

= How do I insert a pattern? =

In the block editor, click "GridPixl Patterns" in the header, choose a category, and click a pattern. Its blocks are added where you were working. You can then edit them like any other blocks.

= Do the patterns need an account or an internet connection? =

No. The patterns are included in the plugin.

= Is GridPixl Blocks free? =

Yes. The plugin is free and open source, released under the GPL.

= Will it slow down my site? =

It is built to stay light. Each block prints clean markup with no extra wrappers, and your styles are saved as small CSS files instead of being printed inline on every page.

= Can I use it with other plugins and blocks? =

Yes. GridPixl Blocks are standard blocks in the WordPress block editor, so you can use them on the same page as core blocks and blocks from other plugins.

= Can I upload SVG files? =

Yes. Users who can upload files can add SVGs to the media library. Each file is sanitized when it is uploaded and again when it is output.

= Does the plugin contact external services? =

No. It does not make any external requests or collect any data.

== Documentation ==

Guides for the design system, presets, patterns, blocks and the Style tab are at [https://gridpixl.github.io/gridpixl-blocks/](https://gridpixl.github.io/gridpixl-blocks/).

== Source code ==

The source code is available at [https://github.com/gridpixl/gridpixl-blocks](https://github.com/gridpixl/gridpixl-blocks).

== Third-party libraries ==

* [svg-sanitize](https://github.com/darylldoyle/svg-sanitizer) (GPL-2.0-or-later)
* [Minify](https://github.com/matthiasmullie/minify) (MIT)
* [React Icons](https://github.com/react-icons/react-icons) (MIT)
* [DOMPurify](https://github.com/cure53/DOMPurify) (MPL-2.0 or Apache-2.0)
* [TanStack Virtual](https://github.com/TanStack/virtual) (MIT)
* [Inter](https://github.com/rsms/inter) font, Copyright 2016 The Inter Project Authors (SIL Open Font License 1.1). It is stored in assets/fonts/ with its license.

== Changelog ==

= 1.1.0 =
* New: Counter block, a number that counts up when it scrolls into view, with a prefix, suffix and title.
* New: Settings page with a tool to regenerate the plugin's CSS and script files.
* Improved: inner blocks of Button, List Item and Counter have clear names in the List View.
* Improved: generated files are rebuilt automatically after a plugin update.
* Fixed: linked Buttons keep their default and preset colors instead of the theme's link colors.
* Fixed: pasted blocks and inserted patterns no longer share styles with the original.
* Fixed: previews show your unsaved style changes.
* Note: if you use a page cache, clear it after updating.

= 1.0.1 =
* Improved: the front end loads fewer stylesheet.
* Improved: generated stylesheets are minified and use the .min.css file extension.

= 1.0.0 =
* Initial release.
