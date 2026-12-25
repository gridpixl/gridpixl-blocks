import { ChildBlocksControl, AccordionPanel } from '@gridpixl-blocks/shared'
import { BlockIcon } from '@wordpress/block-editor'
import { getBlockType } from '@wordpress/blocks'
import { __, sprintf } from '@wordpress/i18n'

/**
 * Builds a child row label: the plain text of a Text block or the name of an Icon block.
 *
 * @param {Object} block Child block.
 * @return {string} Row label.
 */
function getChildLabel (block) {
    if (block.name === 'gridpixl/text') {
        const text = String(block.attributes.content ?? '').replace(/<[^>]*>/g, '').trim()

        return text || __('Text (empty)', 'gridpixl-blocks')
    }

    if (block.name === 'gridpixl/icon') {
        const name = block.attributes.icon?.name

        /* translators: %s: icon name, e.g. "FaArrowRight" */
        return name ? sprintf(__('Icon: %s', 'gridpixl-blocks'), name) : __('Icon (none)', 'gridpixl-blocks')
    }

    return getBlockType(block.name)?.title || block.name
}

/**
 * Button Content tab panel: lists the child blocks and offers to add missing ones.
 *
 * @param {Object} props
 * @param {string} props.clientId Button block client ID.
 * @param {Array}  props.missing  Child types that may be added ({ name, label, attributes }).
 * @return {JSX.Element} The panel.
 */
function TabContent ({ clientId, missing }) {
    return (
        <>
            <AccordionPanel title={ __('Button', 'gridpixl-blocks') } initialOpen>
                <ChildBlocksControl
                    label={ __('Content', 'gridpixl-blocks') }
                    clientId={ clientId }
                    allowDuplicate={ false }
                    addOptions={ missing.map(({ name, label, attributes: childAttributes }) => ( {
                        name,
                        /* translators: %s: block name, e.g. "Icon" */
                        label: sprintf(__('Add %s', 'gridpixl-blocks'), label),
                        attributes: childAttributes,
                    } )) }
                    renderIcon={ (block) => <BlockIcon icon={ getBlockType(block.name)?.icon }/> }
                    renderLabel={ getChildLabel }
                    description={ __('Click a row to edit and style it. Drag to put the icon before or after the text.', 'gridpixl-blocks') }
                />
            </AccordionPanel>
        </>
    )
}

export default TabContent
