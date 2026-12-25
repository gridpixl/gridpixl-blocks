---
title: Link and Attributes
parent: Blocks
nav_order: 8
---

# Link and Attributes
{: .no_toc }

1. TOC
{:toc}

These two panels are in the **Content** tab of the blocks that support them.

## Link

Turns the block into a link.

- **Type or Paste URL**: type an address, or search for a page or post on your site.
- **Open in new window**: opens the link in a new tab.
- **Add nofollow**: asks search engines not to follow the link.

Rules to know:

- A link cannot sit inside another link. A block inside a linked Container cannot have its own link.
- A linked **Container** is output as an `<a>` element, so a whole card can be clickable.

## Attributes

Adds your own HTML attributes to the element on the front end, as name and value pairs. Use it for things like:

| Name | Example value | Use |
|---|---|---|
| `id` | `pricing` | An anchor to link to, such as `#pricing`. |
| `class` | `my-class` | A class for your own CSS. |
| `title` | `Open the pricing page` | A tooltip. |
| `data-*` | `data-plan="pro"` | Data for scripts. |
| `aria-*` | `aria-label="Close"` | Accessibility labels. |

{: .note }
> For safety, the `style` attribute and script attributes (such as `onclick`) are not allowed. Use the Style tab for styling.
