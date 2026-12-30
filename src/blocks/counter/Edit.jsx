import { BlockInspectorTabs, ContentTab, StyleTab, useBlockStyles, useUniqueBlockId } from '@gridpixl-blocks/shared'
import { useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor'
import { TEMPLATE } from './parts'
import TabContent from './TabContent'

/**
 * Counter block editor: a wrapper holding at most one prefix, number, suffix and title. Missing parts are added from
 * the Content tab.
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

    const blockProps = useBlockProps({
        ref: styles.ref,
        className: blockClass,
    })

    const innerBlocksProps = useInnerBlocksProps(blockProps, {
        template: TEMPLATE,
        // The inserter, paste and duplicate cannot set a part, so only the Content tab adds blocks.
        allowedBlocks: [],
        renderAppender: false,
        templateInsertUpdatesSelection: false,
    })

    return (
        <>
            <BlockInspectorTabs
                content={
                    <ContentTab attributes={ attributes } setAttributes={ setAttributes }>
                        <TabContent attributes={ attributes } setAttributes={ setAttributes } clientId={ clientId }/>
                    </ContentTab>
                }
                style={ <StyleTab attributes={ attributes } setAttributes={ setAttributes }/> }
            />

            <div { ...innerBlocksProps }/>
        </>
    )
}

export default Edit
