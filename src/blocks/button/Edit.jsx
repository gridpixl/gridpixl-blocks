import { BlockInspectorTabs, ContentTab, StyleTab, useBlockStyles, useUniqueBlockId } from '@gridpixl-blocks/shared'
import { store as blockEditorStore, useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor'
import { useSelect } from '@wordpress/data'
import { getMissingChildren, TEMPLATE } from './children'
import TabContent from './TabContent'

/**
 * Button block editor: a wrapper holding at most one Text and one Icon block.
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

    // Only missing child types may be added; with both present the appender is hidden.
    const childNames = useSelect(
        (select) => select(blockEditorStore).getBlocks(clientId).map((block) => block.name),
        [clientId],
    )
    const missing = getMissingChildren(childNames)

    // A <div> in the editor (an <a> on the front end), so clicks select blocks instead of navigating.
    const blockProps = useBlockProps({
        ref: styles.ref,
        className: blockClass,
    })

    const innerBlocksProps = useInnerBlocksProps(blockProps, {
        template: TEMPLATE,
        allowedBlocks: missing.map(({ name }) => name),
        renderAppender: missing.length ? undefined : false,
        orientation: 'horizontal',
        templateInsertUpdatesSelection: false,
    })

    return (
        <>
            <BlockInspectorTabs
                content={
                    <ContentTab attributes={ attributes } setAttributes={ setAttributes } link>
                        <TabContent
                            clientId={ clientId }
                            missing={ missing }
                        />
                    </ContentTab>
                }
                style={ <StyleTab attributes={ attributes } setAttributes={ setAttributes }/> }
            />

            <div { ...innerBlocksProps }/>
        </>
    )
}

export default Edit
