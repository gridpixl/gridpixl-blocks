import { AccordionPanel, ChildBlocksControl } from '@gridpixl-blocks/shared'
import { BlockIcon } from '@wordpress/block-editor'
import { getBlockType } from '@wordpress/blocks'
import { __ } from '@wordpress/i18n'

/**
 * Builds a row label for a list item: the plain text of its Text block.
 *
 * @param {Object} block List Item block.
 * @return {string} Row label.
 */
function getItemLabel (block) {
    const text = ( block.innerBlocks || [] ).find(({ name }) => name === 'gridpixl/text')
    const label = String(text?.attributes?.content ?? '').replace(/<[^>]*>/g, '').trim()

    return label || __('List item', 'gridpixl-blocks')
}

/**
 * List Content tab panel: lists the items, and adds, reorders, duplicates and removes them.
 *
 * @param {Object} props
 * @param {string} props.clientId List block client ID.
 * @return {JSX.Element} The panel.
 */
function TabContent ({ clientId }) {
    return (
        <AccordionPanel title={ __('List', 'gridpixl-blocks') } initialOpen>
            <ChildBlocksControl
                label={ __('Items', 'gridpixl-blocks') }
                clientId={ clientId }
                childBlockName="gridpixl/list-item"
                addLabel={ __('Add Item', 'gridpixl-blocks') }
                renderIcon={ (block) => <BlockIcon icon={ getBlockType(block.name)?.icon }/> }
                renderLabel={ getItemLabel }
                description={ __('Click a row to edit and style an item. Drag to reorder.', 'gridpixl-blocks') }
            />
        </AccordionPanel>
    )
}

export default TabContent
