import { BlockInspectorTabs, ContentTab, isStyleOnly, StyleTab, useBlockStyles, useUniqueBlockId } from '@gridpixl-blocks/shared'
import { BlockControls, HeadingLevelDropdown, RichText, useBlockProps } from '@wordpress/block-editor'
import { __ } from '@wordpress/i18n'
import TabContent from './TabContent'

/**
 * Heading block editor: rich text in the selected heading tag. On the Design page (style-only mode) the text is a
 * fixed preview that cannot be edited.
 *
 * @param {Object}   props
 * @param {Object}   props.attributes    Block attributes.
 * @param {Function} props.setAttributes Attribute setter.
 * @param {Function} props.mergeBlocks   Merges with an adjacent block.
 * @param {Function} props.onReplace     Replaces the block.
 * @param {Function} props.onRemove      Removes the block.
 * @return {JSX.Element} The block editor UI.
 */
function Edit (props) {
    const { attributes, setAttributes, mergeBlocks, onReplace, onRemove } = props
    const { content, tag } = attributes

    const Tag = tag
    const blockClass = useUniqueBlockId(props)
    const styles = useBlockStyles(props)

    // The block is the heading element itself, like render.php.
    const blockProps = useBlockProps({
        ref: styles.ref,
        className: blockClass,
    })

    return (
        <>
            <BlockInspectorTabs
                content={
                    <ContentTab attributes={ attributes } setAttributes={ setAttributes } link>
                        <TabContent attributes={ attributes } setAttributes={ setAttributes }/>
                    </ContentTab>
                }
                style={ <StyleTab attributes={ attributes } setAttributes={ setAttributes }/> }
            />

            <BlockControls group="block">
                <HeadingLevelDropdown
                    value={ Number(tag.slice(1)) }
                    onChange={ (level) => setAttributes({ tag: `h${ level }` }) }
                />
            </BlockControls>

            { isStyleOnly() ? (
                // The block's own rich text, shown as fixed markup; the ref of blockProps must reach the element.
                // eslint-disable-next-line react/no-danger
                <Tag { ...blockProps } dangerouslySetInnerHTML={ { __html: content } }/>
            ) : (
                // No allowedFormats: the full inline format toolbar is available.
                <RichText
                    identifier="content"
                    tagName={ tag }
                    value={ content }
                    onChange={ (value) => setAttributes({ content: value }) }
                    onMerge={ mergeBlocks }
                    onReplace={ onReplace }
                    onRemove={ onRemove }
                    placeholder={ __('Heading', 'gridpixl-blocks') }
                    { ...blockProps }
                />
            ) }
        </>
    )
}

export default Edit
