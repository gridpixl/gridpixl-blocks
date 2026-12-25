import { ImageControl, LinkControl, SelectControl, AccordionPanel, hasBlockLink, LinkConflictNotice, useLinkConflict } from '@gridpixl-blocks/shared'
import { useBlockEditContext } from '@wordpress/block-editor'
import { __ } from '@wordpress/i18n'

/**
 * Image Content tab panel: the image and its link (hidden while a parent or inner block holds a link).
 *
 * @param {Object}   props
 * @param {Object}   props.attributes    Block attributes.
 * @param {Function} props.setAttributes Attribute setter.
 * @return {JSX.Element} The panel.
 */
function TabContent ({ attributes, setAttributes }) {
    const { image, imgLink, imgCustomLink } = attributes
    const { clientId } = useBlockEditContext()
    const conflict = useLinkConflict(clientId)
    const hasLink = hasBlockLink('gridpixl/image', attributes)
    const isBlocked = Boolean(conflict.parentId || conflict.childId)

    return (
        <>
            <AccordionPanel title={ __('Image', 'gridpixl-blocks') } initialOpen>
                <ImageControl
                    label={ __('Choose Image', 'gridpixl-blocks') }
                    value={ image }
                    onChange={ (value) => setAttributes({ image: value }) }
                />
                { image?.url && (
                    <>
                        <LinkConflictNotice conflict={ conflict } hasLink={ hasLink }/>

                        { ( !isBlocked || hasLink ) && (
                            <SelectControl
                                label={ __('Link', 'gridpixl-blocks') }
                                value={ imgLink }
                                onChange={ (value) => setAttributes({ imgLink: value }) }
                                options={ [
                                    { label: 'None', value: 'none' },
                                    { label: 'Media File', value: 'media' },
                                    { label: 'Custom URL', value: 'custom' },
                                ] }
                                labelInline={ true }
                            />
                        ) }

                        { ( !isBlocked || hasLink ) && imgLink === 'custom' && (
                            <LinkControl
                                label={ false }
                                value={ imgCustomLink }
                                onChange={ (value) => setAttributes({ imgCustomLink: value }) }
                            />
                        ) }
                    </>
                ) }
            </AccordionPanel>
        </>
    )
}

export default TabContent