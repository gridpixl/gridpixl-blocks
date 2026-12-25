---
title: FAQ
nav_order: 8
---

# Frequently asked questions
{: .no_toc }

1. TOC
{:toc}

## Does GridPixl Blocks need an account or connect to other services?

No. It runs entirely on your site and does not load anything from other servers.

## Does it add fonts?

No. It uses the fonts in your WordPress font library. See [Global fonts](../design-system/fonts/).

## What happens to my pages if I deactivate the plugin?

The blocks are rendered by the plugin, so deactivating it removes them from the front end. Your content stays in the page and comes back when you activate the plugin again.

## Where are my styles stored?

Each block stores its settings as attributes in the page. The CSS is generated from them when the page is shown. Presets, global colors and fonts are stored in your site's options.

## I changed a preset but one block did not change.

That block has its own value in its **Style** tab, which always wins over the preset. Clear that value in the block to follow the preset again.

## I deleted a preset and a block changed.

Blocks that used it go back to the Default preset. Pick another preset in the block's Style tab.

## The pattern manager does not open.

Make sure the plugin is active and the editor is fully loaded. The **GridPixl Patterns** button is also in the **⋮ More** menu.

## How do I get help?

Ask in the [support forum](https://wordpress.org/support/plugin/gridpixl-blocks/). Include your WordPress and PHP versions and what you expected to happen.
