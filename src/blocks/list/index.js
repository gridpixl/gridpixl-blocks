import { InnerBlocks } from '@wordpress/block-editor'
import { registerBlockType } from '@wordpress/blocks'
import metadata from './block.json'
import icon from './icon'
import Edit from './Edit'
import './editor.scss'

registerBlockType(metadata.name, {
    icon,
    edit: Edit,
    // The wrapper is rendered by render.php; only the inner blocks are saved.
    save: () => <InnerBlocks.Content/>,
})
