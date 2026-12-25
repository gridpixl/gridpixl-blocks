---
title: Container
parent: Blocks
nav_order: 1
---

# Container

A flexible wrapper that groups blocks together so you can arrange them in rows, columns or grids. Most layouts start with a Container.

![The Container Content tab]({{ '/assets/images/container-content.png' | relative_url }})

## Content tab

- **Blocks** lists the blocks inside the container. Click a row to select that block, drag to reorder, and use **Add Block** to add another.
- **HTML Tag** chooses the element: `div`, `section`, `article`, `aside`, `header`, `footer`, `main` or `nav`. Pick the one that describes the content, for example `section` for a page section. This helps accessibility and SEO.
- A Container can be set to **wide** or **full** width with the block toolbar's alignment control.
- **Link** makes the whole container clickable. A linked container is output as an `<a>` element. See [Link and Attributes](../link-and-attributes/).

## Arrange things with Layout

Set **Layout → Display** to **Flex** or **Grid**, then choose direction, alignment and gap.

![The Layout panel of a Container]({{ '/assets/images/container-layout.png' | relative_url }})

1. The device icon. Values can differ for desktop, tablet and mobile.
2. Direction, justify and align controls.
3. **Gap** sets the space between the blocks inside.

{: .tip }
> For a row that turns into a column on phones, set Direction to row on desktop, then switch to the mobile device and set it to column.

See [Layout](../../style-tab/panels/#layout) for every option.
