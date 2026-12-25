import { BlockInspectorTabs, ContentTab, StyleTab, useBlockStyles, useUniqueBlockId } from '@gridpixl-blocks/shared'
import { InnerBlocks, store as blockEditorStore, useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor'
import { useSelect } from '@wordpress/data'
import TabContent from './TabContent'

/** Inner blocks template: three list items, each filling itself with an icon and text. */
const TEMPLATE = [['gridpixl/list-item'], ['gridpixl/list-item'], ['gridpixl/list-item']]

/**
 * List block editor: a <ul> that accepts List Item blocks only.
 *
 * @param {Object}   props
 * @param {Object}   props.attributes    Block attributes.
 * @param {Function} props.setAttributes Attribute setter.
 * @param {string}   props.clientId      Block client ID.
 * @return {JSX.Element} The block editor UI.
 */
function Edit (props) {
    const { attributes, setAttributes, clientId } = props

    const blockClass = useUniqueBlockId(props)
    const styles = useBlockStyles(props)

    const hasItems = useSelect((select) => select(blockEditorStore).getBlockCount(clientId) > 0, [clientId])

    const blockProps = useBlockProps({
        ref: styles.ref,
        className: blockClass,
    })

    // An empty list shows a large "+" appender; otherwise the default one.
    const innerBlocksProps = useInnerBlocksProps(blockProps, {
        template: TEMPLATE,
        allowedBlocks: ['gridpixl/list-item'],
        renderAppender: hasItems ? undefined : InnerBlocks.ButtonBlockAppender,
        templateInsertUpdatesSelection: false,
    })

    return (
        <>
            <BlockInspectorTabs
                content={
                    <ContentTab attributes={ attributes } setAttributes={ setAttributes }>
                        <TabContent clientId={ clientId }/>
                    </ContentTab>
                }
                style={ <StyleTab attributes={ attributes } setAttributes={ setAttributes }/> }
            />

            <ul { ...innerBlocksProps }/>
        </>
    )
}

export default Edit
