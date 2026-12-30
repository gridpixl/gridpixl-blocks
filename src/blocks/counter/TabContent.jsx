import { AccordionPanel, ChildBlocksControl, NumberControl } from '@gridpixl-blocks/shared'
import { BlockIcon, store as blockEditorStore } from '@wordpress/block-editor'
import { createBlock, getBlockType } from '@wordpress/blocks'
import { useDispatch, useSelect } from '@wordpress/data'
import { __, sprintf } from '@wordpress/i18n'
import { getMissingParts, getPartLabel, insertPart } from './parts'

/**
 * Counter Content tab panel: lists the parts, offers to add missing ones and sets the animation time.
 *
 * @param {Object}   props
 * @param {Object}   props.attributes    Block attributes.
 * @param {Function} props.setAttributes Attribute setter.
 * @param {string}   props.clientId      Block client ID.
 * @return {JSX.Element} The panel.
 */
function TabContent ({ attributes, setAttributes, clientId }) {
    const children = useSelect((select) => select(blockEditorStore).getBlocks(clientId), [clientId])
    const { replaceInnerBlocks, selectBlock } = useDispatch(blockEditorStore)

    // The Counter allows no inserted blocks, so the whole list is replaced instead.
    const addPart = ({ name, attributes: partAttributes }) => {
        const block = createBlock(name, partAttributes)

        replaceInnerBlocks(clientId, insertPart(children, block))
        selectBlock(block.clientId)
    }

    return (
        <AccordionPanel title={ __('Counter', 'gridpixl-blocks') } initialOpen>
            <ChildBlocksControl
                label={ __('Content', 'gridpixl-blocks') }
                clientId={ clientId }
                allowDuplicate={ false }
                allowReorder={ false }
                addOptions={ getMissingParts(children).map(({ name, label, attributes: partAttributes }) => ( {
                    name,
                    /* translators: %s: part name, e.g. "Prefix" */
                    label: sprintf(__('Add %s', 'gridpixl-blocks'), label),
                    attributes: partAttributes,
                } )) }
                onAdd={ addPart }
                renderIcon={ (block) => <BlockIcon icon={ getBlockType(block.name)?.icon }/> }
                renderLabel={ getPartLabel }
                description={ __('Click a row to edit and style it.', 'gridpixl-blocks') }
            />
            <NumberControl
                label={ __('Animation duration (seconds)', 'gridpixl-blocks') }
                value={ attributes.duration }
                onChange={ (duration) => setAttributes({ duration: duration === '' || duration === undefined ? 2 : duration }) }
                min={ 0 }
                max={ 30 }
                step={ 0.5 }
            />
        </AccordionPanel>
    )
}

export default TabContent
