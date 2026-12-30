import { __ } from '@wordpress/i18n'

const ARROW_RIGHT_SVG = '<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 448 512" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z"></path></svg>'

/**
 * Child blocks a Button may hold, at most one of each, in default order.
 * `attributes` seed the template and re-added children; Text is a <span> because it sits inside a link.
 * `metadata.name` is the name shown in the List View.
 */
export const BUTTON_CHILDREN = [
    {
        name: 'gridpixl/text',
        label: __('Text', 'gridpixl-blocks'),
        attributes: { metadata: { name: __('Button Text', 'gridpixl-blocks') }, tag: 'span', content: __('Button', 'gridpixl-blocks') },
    },
    {
        name: 'gridpixl/icon',
        label: __('Icon', 'gridpixl-blocks'),
        attributes: { metadata: { name: __('Button Icon', 'gridpixl-blocks') }, icon: { library: 'fa', name: 'FaArrowRight', svg: ARROW_RIGHT_SVG } },
    },
]

/** Inner blocks template built from BUTTON_CHILDREN. */
export const TEMPLATE = BUTTON_CHILDREN.map(({ name, attributes }) => [name, attributes])

/**
 * Returns the child types not present yet, which are the only ones that may be added.
 *
 * @param {Array} childNames Block names of the current children.
 * @return {Array} Missing entries of BUTTON_CHILDREN.
 */
export function getMissingChildren (childNames) {
    return BUTTON_CHILDREN.filter(({ name }) => !childNames.includes(name))
}
