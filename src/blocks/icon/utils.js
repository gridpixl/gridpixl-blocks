/**
 * Inline style that makes an icon <svg> fill its container.
 * Mirrors Helpers::render_svg() in PHP.
 */
export const ICON_SVG_STYLE = 'width: 100%; height: 100%; overflow: visible;'

/**
 * Prepares a sanitized SVG to fill its container: drops width/height, uses currentColor
 * unless fill="none", and marks it decorative. Mirrors Helpers::render_svg() in PHP.
 *
 * @param {string} svg Sanitized SVG markup.
 * @return {string} Prepared <svg> markup, or '' when there is no <svg>.
 */
export function prepareIconSvg (svg) {
    if (!svg) return ''

    // The HTML parser handles inline SVG exactly as the page will.
    const doc = new window.DOMParser().parseFromString(svg, 'text/html')
    const root = doc.body.querySelector('svg')

    if (!root) return ''

    root.removeAttribute('width')
    root.removeAttribute('height')

    if (( root.getAttribute('fill') || '' ).trim().toLowerCase() !== 'none') {
        root.setAttribute('fill', 'currentColor')
    }

    root.setAttribute('style', ICON_SVG_STYLE)
    root.setAttribute('aria-hidden', 'true')
    root.setAttribute('focusable', 'false')

    return root.outerHTML
}
