import { __ } from '@wordpress/i18n'

const CHECK_SVG = '<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 448 512" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path d="M438.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L160 338.7 393.4 105.4c12.5-12.5 32.8-12.5 45.3 0z"></path></svg>'

/**
 * Child blocks a List Item may hold, at most one of each, in default order.
 * `attributes` seed the template and re-added children; Text is a <span> to match the icon beside it.
 * `metadata.name` is the name shown in the List View.
 */
export const LIST_ITEM_CHILDREN = [
    {
        name: 'gridpixl/icon',
        label: __('Icon', 'gridpixl-blocks'),
        attributes: { metadata: { name: __('List Icon', 'gridpixl-blocks') }, icon: { library: 'fa', name: 'FaCheck', svg: CHECK_SVG } },
    },
    {
        name: 'gridpixl/text',
        label: __('Text', 'gridpixl-blocks'),
        attributes: { metadata: { name: __('List Text', 'gridpixl-blocks') }, tag: 'span', content: __('List item', 'gridpixl-blocks') },
    },
]

/** Inner blocks template built from LIST_ITEM_CHILDREN. */
export const TEMPLATE = LIST_ITEM_CHILDREN.map(({ name, attributes }) => [name, attributes])

/**
 * Returns the child types not present yet, which are the only ones that may be added.
 *
 * @param {Array} childNames Block names of the current children.
 * @return {Array} Missing entries of LIST_ITEM_CHILDREN.
 */
export function getMissingChildren (childNames) {
    return LIST_ITEM_CHILDREN.filter(({ name }) => !childNames.includes(name))
}
