import { IconsControl, AccordionPanel } from '@gridpixl-blocks/shared'
import { __ } from '@wordpress/i18n'

/**
 * Icon Content tab panel: the icon picker.
 *
 * @param {Object}   props
 * @param {Object}   props.attributes    Block attributes.
 * @param {Function} props.setAttributes Attribute setter.
 * @return {JSX.Element} The panel.
 */
function TabContent ({ attributes, setAttributes }) {
    return (
        <AccordionPanel title={ __('Icon', 'gridpixl-blocks') } initialOpen>
            <IconsControl
                label={ __('Icon', 'gridpixl-blocks') }
                value={ attributes.icon }
                onChange={ (icon) => setAttributes({ icon }) }
                description={ __('Size it with Style → Size and color it with Style → Typography → Text Color.', 'gridpixl-blocks') }
            />
        </AccordionPanel>
    )
}

export default TabContent
