---
title: Style tab
nav_order: 7
has_children: true
permalink: /style-tab/
---

# Style tab
{: .no_toc }

1. TOC
{:toc}

The **Style** tab is where you change how a block looks. It is identical on every GridPixl block, so you learn it once.

![The Style tab of a Heading]({{ '/assets/images/heading-style.png' | relative_url }})

1. **Preset**, with **Edit Preset** to open it in the preset manager.
2. **Normal** and **Hover**, the two states.
3. The style panels. A small blue dot beside a panel name means it holds styles.
4. The device icon beside a control.

## Preset

Choose the look this block should share with others. See [Presets](../presets/).

## Normal and Hover

**Normal** is how the block looks at rest. **Hover** is how it looks while the pointer is over it. Switch between them with the toggle at the top.

![The Hover state, with Hover inner blocks]({{ '/assets/images/hover-state.png' | relative_url }})

1. A blue dot on **Hover** means the block has hover styles. **Reset hover** clears them.
2. **Hover inner blocks**: when on, hovering this block also shows the hover styles of the blocks inside it. Use it on a card whose button should change when you hover the whole card.

Set a hover style by switching to **Hover** and changing any control, for example a darker background or a larger shadow. Add an **Effects → Transition** to make the change smooth.

## Desktop, tablet and mobile

Most controls have a small monitor icon beside their name. Click it to choose the device you are editing:

- **Desktop**: the default, applies everywhere.
- **Tablet**: screens up to 1024px wide.
- **Mobile**: screens up to 767px wide.

A tablet or mobile value overrides the desktop value on that screen size only.

![Choosing a device]({{ '/assets/images/responsive-switch.png' | relative_url }})

1. The device switch. The three icons are Desktop, Tablet and Mobile.

{: .tip }
> Design for desktop first, then switch to tablet and mobile and only change what needs to change.

## The panels

| Panel | What it controls |
|---|---|
| [Layout](panels/#layout) | Display, direction, alignment, wrap, columns, gap |
| [Spacing](panels/#spacing) | Margin and padding |
| [Size](panels/#size) | Width, height, aspect ratio, overflow |
| [Position](panels/#position) | Position, offsets, z-index |
| [Typography](panels/#typography) | Font, size, weight, spacing, color |
| [Background](panels/#background) | Color, gradient, image |
| [Border](panels/#border) | Border, radius |
| [Effects](panels/#effects) | Opacity, shadow, filters, transitions |

See [Panels in detail](panels/).
