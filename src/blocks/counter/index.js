import { InnerBlocks } from '@wordpress/block-editor'
import { registerBlockType } from '@wordpress/blocks'
import metadata from './block.json'
import icon from './icon'
import Edit from './Edit'
import { EXAMPLE } from './parts'

registerBlockType(metadata.name, {
    icon,
    example: EXAMPLE,
    edit: Edit,
    // The wrapper is rendered by render.php; only the inner blocks are saved.
    save: () => <InnerBlocks.Content/>,
})
