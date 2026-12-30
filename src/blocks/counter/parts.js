import { __ } from '@wordpress/i18n'

/**
 * Inner blocks a Counter may hold, at most one of each, in default order: { name, label, attributes }. `attributes`
 * seed the template and re-added parts; `part` tells the three Text blocks apart, and the label is also their name in
 * the List View.
 */
export const PARTS = [
    { name: 'gridpixl/text', label: __('Prefix', 'gridpixl-blocks'), attributes: { part: 'counter-prefix', tag: 'span', content: '$' } },
    { name: 'gridpixl/text', label: __('Number', 'gridpixl-blocks'), attributes: { part: 'counter-number', tag: 'span', content: '1200' } },
    { name: 'gridpixl/text', label: __('Suffix', 'gridpixl-blocks'), attributes: { part: 'counter-suffix', tag: 'span', content: '+' } },
    { name: 'gridpixl/heading', label: __('Title', 'gridpixl-blocks'), attributes: { part: 'counter-title', tag: 'h4', content: __('Happy clients', 'gridpixl-blocks') } },
].map((part) => ({ ...part, attributes: { ...part.attributes, metadata: { name: part.label } } }))

/** Inner blocks template built from PARTS. */
export const TEMPLATE = PARTS.map(({ name, attributes }) => [name, attributes])

/** Block example built from PARTS. */
export const EXAMPLE = { innerBlocks: PARTS.map(({ name, attributes }) => ({ name, attributes })) }

/**
 * Returns the place of an inner block in PARTS.
 *
 * @param {Object} block Inner block.
 * @return {number} Index, or -1 when the block is not a known part.
 */
const partIndexOf = (block) => PARTS.findIndex(({ attributes }) => attributes.part === block.attributes.part)

/**
 * Returns the display name of an inner block's part.
 *
 * @param {Object} block Inner block.
 * @return {string|undefined} Name, e.g. "Prefix"; undefined when the block is not a known part.
 */
export function getPartLabel (block) {
    return PARTS[ partIndexOf(block) ]?.label
}

/**
 * Returns the parts not present yet, which are the only ones that may be added.
 *
 * @param {Array} children Current inner blocks.
 * @return {Array} Missing entries of PARTS.
 */
export function getMissingParts (children) {
    return PARTS.filter(({ attributes }) => !children.some((block) => block.attributes.part === attributes.part))
}

/**
 * Adds a part to the inner blocks, before the first one that follows it in the default order.
 *
 * @param {Array}  children Current inner blocks.
 * @param {Object} block    New inner block.
 * @return {Array} Inner blocks with the new one in place.
 */
export function insertPart (children, block) {
    const next = children.findIndex((child) => partIndexOf(child) > partIndexOf(block))

    return next === -1 ? [...children, block] : [...children.slice(0, next), block, ...children.slice(next)]
}
