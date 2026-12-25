import { AccordionPanel, ChildBlocksControl, SelectControl } from '@gridpixl-blocks/shared'
import { BlockIcon } from '@wordpress/block-editor'
import { getBlockType } from '@wordpress/blocks'
import { __ } from '@wordpress/i18n'

/** Allowed wrapper tags; keep in sync with the block.json enum and render.php. */
export const CONTAINER_TAGS = ['div', 'section', 'article', 'aside', 'header', 'footer', 'main', 'nav']

const TAG_OPTIONS = CONTAINER_TAGS.map((tag) => ( { label: `<${ tag }>`, value: tag } ))

/**
 * Builds a child row label: the block title, plus the start of its text content if any.
 *
 * @param {Object} block Child block.
 * @return {string} Row label.
 */
function getChildLabel (block) {
    const title = getBlockType(block.name)?.title || block.name
    const content = block.attributes?.content
    const text = typeof content === 'string' ? content.replace(/<[^>]*>/g, '').trim() : ''

    if (!text) return title

    return `${ title }: ${ text.length > 32 ? `${ text.slice(0, 32) }…` : text }`
}

/**
 * Container Content tab panel: HTML tag and the list of inner blocks.
 *
 * @param {Object}   props
 * @param {Object}   props.attributes    Block attributes.
 * @param {Function} props.setAttributes Attribute setter.
 * @param {string}   props.clientId      Block client ID.
 * @return {JSX.Element} The panel.
 */
function TabContent ({ attributes, setAttributes, clientId }) {
    return (
        <>
            <AccordionPanel title={ __('Container', 'gridpixl-blocks') } initialOpen>
                <ChildBlocksControl
                    label={ __('Blocks', 'gridpixl-blocks') }
                    clientId={ clientId }
                    showInserter
                    addLabel={ __('Add Block', 'gridpixl-blocks') }
                    renderIcon={ (block) => <BlockIcon icon={ getBlockType(block.name)?.icon }/> }
                    renderLabel={ getChildLabel }
                    description={ __('Click a row to edit and style it. Drag to reorder.', 'gridpixl-blocks') }
                />
                <SelectControl
                    label={ __('HTML Tag', 'gridpixl-blocks') }
                    options={ TAG_OPTIONS }
                    value={ attributes.tag }
                    onChange={ (tag) => setAttributes({ tag: tag || 'div' }) }
                    description={ __('Pick the tag that describes the content, e.g. <section> for a page section. A linked container renders as <a> instead.', 'gridpixl-blocks') }
                />
            </AccordionPanel>
        </>
    )
}

export default TabContent
