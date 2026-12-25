import { BlockInspectorTabs, useMediaImage, ContentTab, StyleTab, useBlockStyles, useUniqueBlockId } from '@gridpixl-blocks/shared'
import { BlockControls, MediaPlaceholder, MediaReplaceFlow, useBlockProps } from '@wordpress/block-editor'
import { ToolbarGroup } from '@wordpress/components'
import { __ } from '@wordpress/i18n'
import TabContent from './TabContent'

/**
 * Image block editor: the selected image, or a media placeholder.
 *
 * @param {Object}   props
 * @param {Object}   props.attributes    Block attributes.
 * @param {Function} props.setAttributes Attribute setter.
 * @return {JSX.Element} The block editor UI.
 */
function Edit (props) {
    const { attributes, setAttributes } = props
    const { image = {} } = attributes

    const blockClass = useUniqueBlockId(props)
    const styles = useBlockStyles(props)

    // Keep in sync with render.php.
    const blockProps = useBlockProps({
        ref: styles.ref,
        className: blockClass,
    })

    const { src: imageUrl, alt } = useMediaImage(image)

    // Same value shape as ImageControl: { id, url, size }.
    const handleSelectImage = (media) => {
        setAttributes({
            image: {
                id: media.id,
                url: media.url,
                size: 'full',
            },
        })
    }

    const handleRemoveImage = () => {
        setAttributes({ image: {} })
    }

    return (
        <>
            <BlockInspectorTabs
                content={
                    <ContentTab attributes={ attributes } setAttributes={ setAttributes }>
                        <TabContent attributes={ attributes } setAttributes={ setAttributes }/>
                    </ContentTab>
                }
                style={ <StyleTab attributes={ attributes } setAttributes={ setAttributes }/> }
            />

            { imageUrl && (
                <BlockControls>
                    <ToolbarGroup>
                        <MediaReplaceFlow
                            mediaId={ image.id }
                            mediaURL={ imageUrl }
                            allowedTypes={ ['image'] }
                            accept="image/*"
                            onSelect={ handleSelectImage }
                            onReset={ handleRemoveImage }
                        />
                    </ToolbarGroup>
                </BlockControls>
            ) }

            { imageUrl ? (
                // The block is the <img> itself; the link is front-end only, so clicks select the block.
                <img { ...blockProps } src={ imageUrl } alt={ alt } draggable={ false }/>
            ) : (
                <div { ...blockProps }>
                    <MediaPlaceholder
                        icon="format-image"
                        labels={ {
                            title: __('Image', 'gridpixl-blocks'),
                            instructions: __('Drag and drop an image, upload, or choose from your library.', 'gridpixl-blocks'),
                        } }
                        onSelect={ handleSelectImage }
                        accept="image/*"
                        allowedTypes={ ['image'] }
                    />
                </div>
            ) }
        </>
    )
}

export default Edit
