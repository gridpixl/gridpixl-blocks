import { AccordionPanel, SelectControl, TextAreaControl } from '@gridpixl-blocks/shared'
import { __ } from '@wordpress/i18n'

export const HEADING_TAGS = ['h1', 'h2', 'h3', 'h4', 'h5', 'h6']

const TAG_OPTIONS = HEADING_TAGS.map((tag) => ( { label: tag.toUpperCase(), value: tag } ))

/**
 * Heading Content tab panel: the content and the HTML tag.
 *
 * @param {Object}   props
 * @param {Object}   props.attributes    Block attributes.
 * @param {Function} props.setAttributes Attribute setter.
 * @return {JSX.Element} The panel.
 */
function TabContent ({ attributes, setAttributes }) {
    return (
        <AccordionPanel title={ __('Heading', 'gridpixl-blocks') } initialOpen>
            <TextAreaControl
                label={ __('Content', 'gridpixl-blocks') }
                value={ attributes.content || '' }
                onChange={ (content) => setAttributes({ content }) }
            />
            <SelectControl
                label={ __('HTML Tag', 'gridpixl-blocks') }
                options={ TAG_OPTIONS }
                value={ attributes.tag }
                onChange={ (tag) => setAttributes({ tag: tag || 'h2' }) }
            />
        </AccordionPanel>
    )
}

export default TabContent
