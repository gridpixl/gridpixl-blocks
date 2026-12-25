import { BlockInspectorTabs, IconsControl, sanitizeSvg, ContentTab, StyleTab, useBlockStyles, useUniqueBlockId } from '@gridpixl-blocks/shared'
import { useBlockProps } from '@wordpress/block-editor'
import { Placeholder } from '@wordpress/components'
import { useMemo } from '@wordpress/element'
import { __ } from '@wordpress/i18n'
import { starEmpty as placeholderIcon } from '@wordpress/icons'
import TabContent from './TabContent'
import { prepareIconSvg } from './utils'

/**
 * Icon block editor: the sanitized SVG, or a placeholder with an icon picker; linkable outside a Button.
 *
 * @param {Object}   props
 * @param {Object}   props.attributes    Block attributes.
 * @param {Function} props.setAttributes Attribute setter.
 * @param {Object}   props.context       Block context.
 * @return {JSX.Element} The block editor UI.
 */
function Edit (props) {
    const { attributes, setAttributes, context } = props
    const { icon } = attributes

    // Inside a Button or List Item the icon is a span and cannot have a link of its own.
    const isPart = context?.[ 'gridpixl/button' ] !== undefined || context?.[ 'gridpixl/list-item' ] !== undefined

    const blockClass = useUniqueBlockId(props)
    const styles = useBlockStyles(props)

    // Saved SVG may come from API clients, so sanitize before showing it.
    const svg = useMemo(() => prepareIconSvg(sanitizeSvg(icon?.svg)), [icon?.svg])

    // The block is the wrapper itself, like render.php: a span inside a Button or List Item, else a div.
    const Wrapper = isPart ? 'span' : 'div'

    const blockProps = useBlockProps({
        ref: styles.ref,
        className: [blockClass, !svg && 'gridpixl-icon-placeholder'].filter(Boolean).join(' '),
    })

    return (
        <>
            <BlockInspectorTabs
                content={
                    <ContentTab attributes={ attributes } setAttributes={ setAttributes } link={ !isPart }>
                        <TabContent attributes={ attributes } setAttributes={ setAttributes }/>
                    </ContentTab>
                }
                style={ <StyleTab attributes={ attributes } setAttributes={ setAttributes }/> }
            />

            { svg ? (
                <Wrapper { ...blockProps } dangerouslySetInnerHTML={ { __html: svg } }/>
            ) : (
                <>
                    {!isPart && (
                        <div { ...blockProps }>
                                <Placeholder
                                    icon={ placeholderIcon }
                                    label={ __('Icon', 'gridpixl-blocks') }
                                    instructions={ __('Choose an icon from the library or upload an SVG.', 'gridpixl-blocks') }
                                >
                                    <IconsControl
                                        value={ icon }
                                        onChange={ (value) => setAttributes({ icon: value }) }
                                    />
                                </Placeholder>
                        </div>
                    )}
                </>
            ) }
        </>
    )
}

export default Edit
