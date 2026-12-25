import { BlockInspectorTabs, ContentTab, StyleTab, useBlockStyles, useUniqueBlockId } from '@gridpixl-blocks/shared'
import { InnerBlocks, store as blockEditorStore, useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor'
import { useSelect } from '@wordpress/data'
import { __ } from '@wordpress/i18n'
import TabContent, { CONTAINER_TAGS } from './TabContent'

/**
 * Container block editor: a wrapper element that accepts any inner blocks.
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

    const hasChildren = useSelect((select) => select(blockEditorStore).getBlockCount(clientId) > 0, [clientId])

    // Same tag as render.php, without the link, so clicks select blocks instead of navigating.
    const TagName = CONTAINER_TAGS.includes(attributes.tag) ? attributes.tag : 'div'

    const blockProps = useBlockProps({
        ref: styles.ref,
        className: blockClass,
    })

    // An empty container shows a large "+" appender; otherwise the default one.
    const innerBlocksProps = useInnerBlocksProps(blockProps, {
        renderAppender: hasChildren ? undefined : InnerBlocks.ButtonBlockAppender,
    })

    return (
        <>
            <BlockInspectorTabs
                content={
                    <ContentTab
                        attributes={ attributes }
                        setAttributes={ setAttributes }
                        link={ {
                            description: __('Makes the whole container a link: it renders as <a> instead of the chosen tag.', 'gridpixl-blocks'),
                        } }
                    >
                        <TabContent attributes={ attributes } setAttributes={ setAttributes } clientId={ clientId }/>
                    </ContentTab>
                }
                style={ <StyleTab attributes={ attributes } setAttributes={ setAttributes }/> }
            />

            <TagName { ...innerBlocksProps }/>
        </>
    )
}

export default Edit
