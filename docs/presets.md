---
title: Presets
nav_order: 4
---

# Presets
{: .no_toc }

1. TOC
{:toc}

A **preset** is a named look for one type of block, such as a "Primary button", an "Outline button" or a "Card" container. You design it once, then choose it from any block's Style tab. Change the preset later and every block that uses it updates.

## Open the preset manager

Go to **GridPixl → Design**. Under **Presets** you see one entry for each block type. Click a block to open its presets.

![The preset editor]({{ '/assets/images/preset-editor.png' | relative_url }})

1. The preset list for this block, with **Add New Preset**.
2. The preview, which shows the block as it will look.
3. The preview size switch: **Desktop**, **Tablet** and **Mobile**.
4. **Reset preset** returns the preset to its starting values.
5. **Save changes** saves everything you edited.
6. The same style panels you see in a block's Style tab.

You edit a preset with the same controls as a block: **Layout, Spacing, Size, Position, Typography, Background, Border** and **Effects**, with **Normal** and **Hover** states and per-device values. See the [Style tab](../style-tab/).

## The Default preset

Every block type has a **Default** preset. It styles every block of that type that has no other preset, so it is the place for your site-wide look, for example "all buttons have rounded corners".

The Default preset is always there. It has no rename, duplicate or delete buttons.

## Create a preset

1. Open the block type, for example **Button**.
2. Click **Add New Preset** and give it a name, for example "Outline".
3. Set the styles you want in the panels.
4. Click **Save changes**.

Now open any Button in the editor. Its **Style** tab has a **Preset** select where you can choose "Outline".

## Manage presets

Each preset in the list has three icon buttons:

- **Rename** (pencil) changes its name.
- **Duplicate** (copy) makes a copy to start a variation from.
- **Delete** (bin) removes it. Blocks that use it go back to the Default preset.

## Use a preset in a block

1. Select the block and open the **Style** tab.
2. Choose a preset in the **Preset** select. Click **Edit Preset** to jump to it in the preset manager.

If a block's preset was deleted, the select shows **Deleted style** until you pick another one.

## Styles inside a block (inner blocks)

Some blocks own smaller blocks:

- A **Button** owns a Text and an Icon.
- A **List** owns List Items, with an Icon and Text each.

You style those inner parts from the parent's presets, in the **Inner blocks** area. That way a "Primary button" preset also decides how the button's text and icon look.

## Which style wins?

Styles stack in this order. Each one overrides the one before it:

1. The block's base styles
2. The block type's **Default** preset
3. The **preset** chosen for the block
4. The block's **own Style tab** settings

Presets are applied with very low priority on purpose, so anything you set on a single block always wins.

{: .tip }
> Use presets for looks you reuse, such as buttons and cards. Use the block's own Style tab for one-off changes.
