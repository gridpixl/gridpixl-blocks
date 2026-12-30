import { BlockInspectorTabs, ContentTab, isStyleOnly, StyleTab, useBlockStyles, useUniqueBlockId } from '@gridpixl-blocks/shared'
import { RichText, useBlockProps } from '@wordpress/block-editor'
import { __ } from '@wordpress/i18n'
import TabContent from './TabContent'

/**
 * Text block editor: rich text in the selected tag; links are disabled inside a Button or Counter. On the Design page
 * (style-only mode) the text is a fixed preview that cannot be edited.
 *
 * @param {Object}   props
 * @param {Object}   props.attributes    Block attributes.
 * @param {Function} props.setAttributes Attribute setter.
 * @param {Function} props.mergeBlocks   Merges with an adjacent block.
 * @param {Function} props.onReplace     Replaces the block.
 * @param {Function} props.onRemove      Removes the block.
 * @param {Object}   props.context       Block context.
 * @return {JSX.Element} The block editor UI.
 */
function Edit (props) {
    const { attributes, setAttributes, mergeBlocks, onReplace, onRemove, context } = props
    const { content, tag } = attributes

    // Inside a Button the text cannot hold links or have a link of its own.
    const isInButton = context?.[ 'gridpixl/button' ] !== undefined
    // Inside a List Item the text is always a span; links are allowed.
    const isInListItem = context?.[ 'gridpixl/list-item' ] !== undefined
    // Inside a Counter the text is a span without links; the number takes digits only.
    const isInCounter = context?.[ 'gridpixl/counter' ] !== undefined
    const isNumber = isInCounter && attributes.part === 'counter-number'
    const isSpan = isInButton || isInListItem || isInCounter
    const Tag = isSpan ? 'span' : tag

    const blockClass = useUniqueBlockId(props)
    const styles = useBlockStyles(props)

    // The block is the text element itself (p, div or span), like render.php.
    const blockProps = useBlockProps({
        ref: styles.ref,
        className: blockClass,
    })

    return (
        <>
            <BlockInspectorTabs
                content={
                    <ContentTab attributes={ attributes } setAttributes={ setAttributes } link={ !isInButton && !isInCounter }>
                        <TabContent attributes={ attributes } setAttributes={ setAttributes } isTagFixed={ isSpan }/>
                    </ContentTab>
                }
                style={ <StyleTab attributes={ attributes } setAttributes={ setAttributes }/> }
            />

            { isStyleOnly() ? (
                // The block's own rich text, shown as fixed markup; the ref of blockProps must reach the element.
                // eslint-disable-next-line react/no-danger
                <Tag { ...blockProps } dangerouslySetInnerHTML={ { __html: content } }/>
            ) : (
                // No allowedFormats: the full inline format toolbar is available.
                <RichText
                    identifier="content"
                    tagName={ isSpan ? 'span' : tag }
                    value={ content }
                    onChange={ (value) => setAttributes({ content: isNumber ? value.replace(/\D+/g, '') : value }) }
                    onMerge={ mergeBlocks }
                    onReplace={ onReplace }
                    onRemove={ onRemove }
                    withoutInteractiveFormatting={ isInButton || isInCounter }
                    allowedFormats={ isNumber ? [] : undefined }
                    disableLineBreaks={ isInCounter }
                    placeholder={ isInButton ? __('Button text', 'gridpixl-blocks') : isInListItem ? __('List item text', 'gridpixl-blocks') : isNumber ? __('Number', 'gridpixl-blocks') : __('Type text…', 'gridpixl-blocks') }
                    { ...blockProps }
                />
            ) }
        </>
    )
}

export default Edit
