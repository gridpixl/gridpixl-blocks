---
title: Global colors
parent: Design system
nav_order: 1
---

# Global colors
{: .no_toc }

1. TOC
{:toc}

Open **GridPixl → Design → Colors**.

![The global colors page]({{ '/assets/images/design-colors.png' | relative_url }})

1. The eight built-in colors.
2. The reset icon returns one color to its default.
3. **Add custom color** creates your own named color.
4. **Save changes** saves all your changes at once.

## The built-in colors

| Color | Default |
|---|---|
| Primary | `#351BDA` |
| Primary Foreground | `#FFFFFF` |
| Secondary | `#020101` |
| Secondary Foreground | `#FFFFFF` |
| Accent | `#92003B` |
| Accent Foreground | `#FFFFFF` |
| Text | `#475569` |
| Heading | `#111827` |

A **Foreground** color is the color of text or icons that sit on top of its partner. For example, the Primary Foreground is the text color on a Primary-colored button, so you can change the button color and keep the text readable.

## Change a color

1. Click the color swatch.
2. Pick a new color with the color picker or type a hex value.
3. Click **Save changes**.

To go back to the default, click the reset icon next to the color.

## Add your own colors

Click **Add custom color**, give it a name and pick a value. You can add up to 30 custom colors. Custom colors appear next to the built-in ones everywhere a block offers a color.

## Use a global color in a block

Anywhere a block has a color control, such as Text Color or Background color, click it to open the color popover. The **Global Colors** row shows your GridPixl colors.

![The color popover with the Global Colors row]({{ '/assets/images/color-popover.png' | relative_url }})

1. The color picker, for a one-off color.
2. **Theme Colors**, the colors from your WordPress theme.
3. **Global Colors**, your GridPixl colors. Pick one and the block follows it when you change the global color later.

{: .tip }
> Prefer a global color over a one-off hex value. A one-off value will not change when your brand does.

Global colors are available to CSS as variables named `--gridpixl-{key}-color`, for example `--gridpixl-primary-color`.
