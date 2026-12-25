import { AccordionPanel, SelectControl, TextAreaControl } from '@gridpixl-blocks/shared'
import { __ } from '@wordpress/i18n'

export const TEXT_TAGS = ['p', 'div', 'span']

const TAG_OPTIONS = TEXT_TAGS.map((tag) => ( { label: tag, value: tag } ))

/**
 * Text Content tab panel: the content and the HTML tag.
 *
 * @param {Object}   props
 * @param {Object}   props.attributes    Block attributes.
 * @param {Function} props.setAttributes Attribute setter.
 * @param {boolean}  [props.isTagFixed=false] Hide the tag option; the tag is fixed to span.
 * @return {JSX.Element} The panel.
 */
function TabContent ({ attributes, setAttributes, isTagFixed = false }) {
    return (
        <AccordionPanel title={ __('Text', 'gridpixl-blocks') } initialOpen>
            <TextAreaControl
                label={ __('Content', 'gridpixl-blocks') }
                value={ attributes.content || '' }
                onChange={ (content) => setAttributes({ content }) }
            />
            { !isTagFixed && (
                <SelectControl
                    label={ __('HTML Tag', 'gridpixl-blocks') }
                    options={ TAG_OPTIONS }
                    value={ attributes.tag }
                    onChange={ (tag) => setAttributes({ tag: tag || 'p' }) }
                />
            ) }
        </AccordionPanel>
    )
}

export default TabContent
