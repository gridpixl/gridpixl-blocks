---
title: Panels in detail
parent: Style tab
nav_order: 1
---

# Panels in detail
{: .no_toc }

1. TOC
{:toc}

Every panel has the same behavior: values can be set per device, per state (Normal and Hover), and a dot beside the panel name shows when it holds styles.

## Layout

How the block arranges the blocks inside it.

| Control | Options |
|---|---|
| **Display** | Default, Block, Flex, Grid, Inline Block, Inline Flex, Hidden |
| **Direction** | Row, column and their reverses (Flex) |
| **Justify Content** | Place items along the main axis (Flex) |
| **Align Items** | Place items across the main axis (Flex) |
| **Wrap** | Let items wrap onto a new line (Flex) |
| **Columns** | The number of columns (Grid) |
| **Justify Items** | Place items inside their grid cell (Grid) |
| **Gap** | Space between items |

**Hidden** hides the block. Combine it with the device switch to show a block only on desktop or only on mobile.

## Spacing

**Margin** is the space outside the block. **Padding** is the space inside it. Set all four sides together or each one separately.

## Size

| Control | Use |
|---|---|
| **Width**, **Height** | Fixed or relative size |
| **Min** and **Max Width / Height** | Limits |
| **Aspect Ratio** | Keep a shape such as 16:9 |
| **Object Fit**, **Object Position** | How an image fills its box |
| **Overflow** | What happens to content that does not fit |

## Position

**Position** chooses how the block is placed. **Offset** sets how far it is moved from its edges. **Z-Index** controls what sits on top. **Anchor Offset** keeps a linked-to section clear of a sticky header.

## Typography

Click the **Typography** control to open its popover:

- **Family**: the fonts in your font library and **Global: Primary / Secondary / Accent**.
- **Size**, **Weight** (100 to 900), **Style**, **Transform**, **Decoration**.
- **Line Height**, **Letter Spacing**, **Word Spacing**.

Outside the popover: **Alignment** and **Text Color**. Pick a global color from the color popover. See [Global colors](../../design-system/colors/).

## Background

Choose **Classic** or **Gradient**.

- **Color**: pick a global color or any color.
- **Image**: pick an image and set its size, position, repeat and attachment.

## Border

Set the border **Type**, **Width** and **Color**, and the corner **Radius**.

## Effects

- **Opacity**
- **Box Shadow**: add as many as you like, each inside or outside.
- **CSS Filters** and **Backdrop Filters**, such as blur.
- **Transition**: a list of properties and durations, so changes on hover are smooth.
