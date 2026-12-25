import { createBlock, registerBlockType } from '@wordpress/blocks'
import metadata from './block.json'
import icon from './icon'
import Edit from './Edit'

registerBlockType(metadata.name, {
    icon,
    edit: Edit,
    // Rendered on the server by render.php, so nothing is saved in post content.
    save: () => null,

    // Backspace at the start of the next block joins its text onto this one.
    merge: (attributes, attributesToMerge) => ( {
        content: ( attributes.content || '' ) + ( attributesToMerge.content || '' ),
    } ),

    transforms: {
        from: [
            {
                // Keeps every shared (Style tab) setting; only the tag differs.
                type: 'block',
                blocks: ['gridpixl/text'],
                transform: ({ tag, ...attributes }) => createBlock(metadata.name, attributes),
            },
            {
                type: 'block',
                blocks: ['core/heading'],
                transform: ({ content, level }) => createBlock(metadata.name, {
                    content,
                    tag: level >= 1 && level <= 6 ? `h${ level }` : 'h2',
                }),
            },
            {
                type: 'block',
                blocks: ['core/paragraph'],
                transform: ({ content }) => createBlock(metadata.name, { content }),
            },
        ],
    },
})
