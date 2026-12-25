import { registerBlockType } from '@wordpress/blocks'
import metadata from './block.json'
import icon from './icon'
import Edit from './Edit'

// Rendered on the server by render.php, so nothing is saved in post content.
registerBlockType(metadata.name, {
    icon,
    edit: Edit,
    save: () => null,
})
