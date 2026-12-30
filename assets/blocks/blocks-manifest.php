<?php
// This file is generated. Do not modify it manually.
return array(
	'button' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'gridpixl/button',
		'title' => 'Button',
		'category' => 'gridpixl-blocks',
		'description' => 'A call-to-action button that links to any page, with an optional icon.',
		'keywords' => array(
			'button',
			'link',
			'cta',
			'gridpixl'
		),
		'supports' => array(
			'html' => false,
			'customClassName' => false,
			'customCSS' => false,
			'gridpixlOwnsChildren' => array(
				'text',
				'icon'
			)
		),
		'attributes' => array(
			'uniqueId' => array(
				'type' => 'string',
				'default' => ''
			),
			'preset' => array(
				'type' => 'string',
				'default' => ''
			),
			'part' => array(
				'type' => 'string',
				'default' => ''
			),
			'htmlAttributes' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'items' => array(
					'type' => 'object'
				)
			),
			'display' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'flexDirection' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'justifyContent' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'alignItems' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'flexWrap' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'gridColumns' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'justifyItems' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'columnGap' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'rowGap' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'margin' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'padding' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'width' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'height' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'minWidth' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'maxWidth' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'minHeight' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'maxHeight' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'aspectRatio' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'objectFit' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'objectPosition' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'overflow' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'position' => array(
				'type' => 'string',
				'default' => ''
			),
			'offset' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'zIndex' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'anchorOffset' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'typography' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'color' => array(
				'type' => 'string',
				'default' => ''
			),
			'textAlign' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'background' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'border' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'opacity' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'boxShadow' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'filter' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'backdropFilter' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'transition' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'items' => array(
					'type' => 'object'
				)
			),
			'hover' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'hoverChildren' => array(
				'type' => 'boolean',
				'default' => true
			),
			'link' => array(
				'type' => 'object',
				'default' => array(
					'url' => '',
					'isExternal' => false,
					'nofollow' => false
				)
			)
		),
		'allowedBlocks' => array(
			'gridpixl/text',
			'gridpixl/icon'
		),
		'providesContext' => array(
			'gridpixl/button' => 'uniqueId'
		),
		'example' => array(
			'innerBlocks' => array(
				array(
					'name' => 'gridpixl/text',
					'attributes' => array(
						'content' => 'Get started',
						'tag' => 'span'
					)
				),
				array(
					'name' => 'gridpixl/icon',
					'attributes' => array(
						'icon' => array(
							'library' => 'fa',
							'name' => 'FaArrowRight',
							'svg' => '<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 448 512" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z"></path></svg>'
						)
					)
				)
			)
		),
		'textdomain' => 'gridpixl-blocks',
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php',
		'editorStyle' => array(
			'gridpixl-blocks-shared'
		)
	),
	'container' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'gridpixl/container',
		'title' => 'Container',
		'category' => 'gridpixl-blocks',
		'description' => 'A flexible wrapper that groups blocks together so you can arrange them in rows, columns or grids.',
		'keywords' => array(
			'container',
			'group',
			'section',
			'wrapper',
			'row',
			'column',
			'gridpixl'
		),
		'supports' => array(
			'html' => false,
			'customClassName' => false,
			'customCSS' => false,
			'align' => array(
				'wide',
				'full'
			)
		),
		'attributes' => array(
			'uniqueId' => array(
				'type' => 'string',
				'default' => ''
			),
			'preset' => array(
				'type' => 'string',
				'default' => ''
			),
			'part' => array(
				'type' => 'string',
				'default' => ''
			),
			'htmlAttributes' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'items' => array(
					'type' => 'object'
				)
			),
			'display' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'flexDirection' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'justifyContent' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'alignItems' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'flexWrap' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'gridColumns' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'justifyItems' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'columnGap' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'rowGap' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'margin' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'padding' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'width' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'height' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'minWidth' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'maxWidth' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'minHeight' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'maxHeight' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'aspectRatio' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'objectFit' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'objectPosition' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'overflow' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'position' => array(
				'type' => 'string',
				'default' => ''
			),
			'offset' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'zIndex' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'anchorOffset' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'typography' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'color' => array(
				'type' => 'string',
				'default' => ''
			),
			'textAlign' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'background' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'border' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'opacity' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'boxShadow' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'filter' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'backdropFilter' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'transition' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'items' => array(
					'type' => 'object'
				)
			),
			'hover' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'hoverChildren' => array(
				'type' => 'boolean',
				'default' => false
			),
			'tag' => array(
				'type' => 'string',
				'enum' => array(
					'div',
					'section',
					'article',
					'aside',
					'header',
					'footer',
					'main',
					'nav'
				),
				'default' => 'div'
			),
			'link' => array(
				'type' => 'object',
				'default' => array(
					'url' => '',
					'isExternal' => false,
					'nofollow' => false
				)
			)
		),
		'example' => array(
			'innerBlocks' => array(
				array(
					'name' => 'gridpixl/heading',
					'attributes' => array(
						'content' => 'Design once, use everywhere',
						'tag' => 'h3'
					)
				),
				array(
					'name' => 'gridpixl/text',
					'attributes' => array(
						'content' => 'Group any blocks together and arrange them in rows, columns or grids.'
					)
				)
			)
		),
		'textdomain' => 'gridpixl-blocks',
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php',
		'editorStyle' => array(
			'gridpixl-blocks-shared'
		)
	),
	'counter' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'gridpixl/counter',
		'title' => 'Counter',
		'category' => 'gridpixl-blocks',
		'description' => 'A number that counts up when it scrolls into view, with an optional prefix, suffix and title.',
		'keywords' => array(
			'counter',
			'number',
			'count up',
			'stats',
			'gridpixl'
		),
		'supports' => array(
			'html' => false,
			'customClassName' => false,
			'customCSS' => false,
			'gridpixlOwnsChildren' => array(
				'text',
				'heading'
			)
		),
		'attributes' => array(
			'uniqueId' => array(
				'type' => 'string',
				'default' => ''
			),
			'preset' => array(
				'type' => 'string',
				'default' => ''
			),
			'part' => array(
				'type' => 'string',
				'default' => ''
			),
			'htmlAttributes' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'items' => array(
					'type' => 'object'
				)
			),
			'display' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'flexDirection' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'justifyContent' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'alignItems' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'flexWrap' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'gridColumns' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'justifyItems' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'columnGap' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'rowGap' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'margin' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'padding' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'width' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'height' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'minWidth' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'maxWidth' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'minHeight' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'maxHeight' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'aspectRatio' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'objectFit' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'objectPosition' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'overflow' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'position' => array(
				'type' => 'string',
				'default' => ''
			),
			'offset' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'zIndex' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'anchorOffset' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'typography' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'color' => array(
				'type' => 'string',
				'default' => ''
			),
			'textAlign' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'background' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'border' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'opacity' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'boxShadow' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'filter' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'backdropFilter' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'transition' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'items' => array(
					'type' => 'object'
				)
			),
			'hover' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'hoverChildren' => array(
				'type' => 'boolean',
				'default' => false
			),
			'duration' => array(
				'type' => 'number',
				'default' => 2
			)
		),
		'allowedBlocks' => array(
			'gridpixl/text',
			'gridpixl/heading'
		),
		'providesContext' => array(
			'gridpixl/counter' => 'uniqueId'
		),
		'textdomain' => 'gridpixl-blocks',
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php',
		'editorStyle' => array(
			'gridpixl-blocks-shared'
		)
	),
	'heading' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'gridpixl/heading',
		'title' => 'Heading',
		'category' => 'gridpixl-blocks',
		'description' => 'A title or section heading, from H1 to H6.',
		'keywords' => array(
			'heading',
			'title',
			'gridpixl'
		),
		'supports' => array(
			'html' => false,
			'customClassName' => false,
			'customCSS' => false,
			'splitting' => true
		),
		'attributes' => array(
			'uniqueId' => array(
				'type' => 'string',
				'default' => ''
			),
			'preset' => array(
				'type' => 'string',
				'default' => ''
			),
			'part' => array(
				'type' => 'string',
				'default' => ''
			),
			'htmlAttributes' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'items' => array(
					'type' => 'object'
				)
			),
			'display' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'flexDirection' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'justifyContent' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'alignItems' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'flexWrap' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'gridColumns' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'justifyItems' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'columnGap' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'rowGap' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'margin' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'padding' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'width' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'height' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'minWidth' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'maxWidth' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'minHeight' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'maxHeight' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'aspectRatio' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'objectFit' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'objectPosition' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'overflow' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'position' => array(
				'type' => 'string',
				'default' => ''
			),
			'offset' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'zIndex' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'anchorOffset' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'typography' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'color' => array(
				'type' => 'string',
				'default' => ''
			),
			'textAlign' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'background' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'border' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'opacity' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'boxShadow' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'filter' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'backdropFilter' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'transition' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'items' => array(
					'type' => 'object'
				)
			),
			'hover' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'hoverChildren' => array(
				'type' => 'boolean',
				'default' => false
			),
			'content' => array(
				'type' => 'string',
				'default' => '',
				'role' => 'content'
			),
			'tag' => array(
				'type' => 'string',
				'enum' => array(
					'h1',
					'h2',
					'h3',
					'h4',
					'h5',
					'h6'
				),
				'default' => 'h2'
			),
			'link' => array(
				'type' => 'object',
				'default' => array(
					'url' => '',
					'isExternal' => false,
					'nofollow' => false
				)
			)
		),
		'example' => array(
			'attributes' => array(
				'content' => 'Build pages faster with GridPixl',
				'tag' => 'h2'
			)
		),
		'textdomain' => 'gridpixl-blocks',
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php',
		'editorStyle' => array(
			'gridpixl-blocks-shared'
		)
	),
	'icon' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'gridpixl/icon',
		'title' => 'Icon',
		'category' => 'gridpixl-blocks',
		'description' => 'A scalable vector icon from the built-in library, or your own SVG.',
		'keywords' => array(
			'icon',
			'svg',
			'gridpixl'
		),
		'supports' => array(
			'html' => false,
			'customClassName' => false,
			'customCSS' => false
		),
		'attributes' => array(
			'uniqueId' => array(
				'type' => 'string',
				'default' => ''
			),
			'preset' => array(
				'type' => 'string',
				'default' => ''
			),
			'part' => array(
				'type' => 'string',
				'default' => ''
			),
			'htmlAttributes' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'items' => array(
					'type' => 'object'
				)
			),
			'display' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'flexDirection' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'justifyContent' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'alignItems' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'flexWrap' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'gridColumns' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'justifyItems' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'columnGap' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'rowGap' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'margin' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'padding' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'width' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'height' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'minWidth' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'maxWidth' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'minHeight' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'maxHeight' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'aspectRatio' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'objectFit' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'objectPosition' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'overflow' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'position' => array(
				'type' => 'string',
				'default' => ''
			),
			'offset' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'zIndex' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'anchorOffset' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'typography' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'color' => array(
				'type' => 'string',
				'default' => ''
			),
			'textAlign' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'background' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'border' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'opacity' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'boxShadow' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'filter' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'backdropFilter' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'transition' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'items' => array(
					'type' => 'object'
				)
			),
			'hover' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'hoverChildren' => array(
				'type' => 'boolean',
				'default' => false
			),
			'icon' => array(
				'type' => array(
					'object',
					'null'
				),
				'default' => array(
					'library' => 'fa',
					'name' => 'FaStar',
					'svg' => '<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 576 512" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path d="M316.9 18C311.6 7 300.4 0 288.1 0s-23.4 7-28.8 18L195 150.3 51.4 171.5c-12 1.8-22 10.2-25.7 21.7s-.7 24.2 7.9 32.7L137.8 329 113.2 474.7c-2 12 3 24.2 12.9 31.3s23 8 33.8 2.3l128.3-68.5 128.3 68.5c10.8 5.7 23.9 4.9 33.8-2.3s14.9-19.3 12.9-31.3L438.5 329 542.7 225.9c8.6-8.5 11.7-21.2 7.9-32.7s-13.7-19.9-25.7-21.7L381.2 150.3 316.9 18z"></path></svg>'
				)
			),
			'link' => array(
				'type' => 'object',
				'default' => array(
					'url' => '',
					'isExternal' => false,
					'nofollow' => false
				)
			)
		),
		'usesContext' => array(
			'gridpixl/button',
			'gridpixl/list-item'
		),
		'example' => array(
			'attributes' => array(
				'color' => '#f59e0b'
			)
		),
		'textdomain' => 'gridpixl-blocks',
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php',
		'editorStyle' => array(
			'gridpixl-blocks-shared'
		)
	),
	'image' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'gridpixl/image',
		'title' => 'Image',
		'category' => 'gridpixl-blocks',
		'description' => 'An image with responsive sizing, an optional link and full styling control.',
		'keywords' => array(
			'media',
			'image',
			'gridpixl'
		),
		'supports' => array(
			'html' => false,
			'customClassName' => false,
			'customCSS' => false
		),
		'attributes' => array(
			'uniqueId' => array(
				'type' => 'string',
				'default' => ''
			),
			'preset' => array(
				'type' => 'string',
				'default' => ''
			),
			'part' => array(
				'type' => 'string',
				'default' => ''
			),
			'htmlAttributes' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'items' => array(
					'type' => 'object'
				)
			),
			'display' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'flexDirection' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'justifyContent' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'alignItems' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'flexWrap' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'gridColumns' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'justifyItems' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'columnGap' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'rowGap' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'margin' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'padding' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'width' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'height' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'minWidth' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'maxWidth' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'minHeight' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'maxHeight' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'aspectRatio' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'objectFit' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'objectPosition' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'overflow' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'position' => array(
				'type' => 'string',
				'default' => ''
			),
			'offset' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'zIndex' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'anchorOffset' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'typography' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'color' => array(
				'type' => 'string',
				'default' => ''
			),
			'textAlign' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'background' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'border' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'opacity' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'boxShadow' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'filter' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'backdropFilter' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'transition' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'items' => array(
					'type' => 'object'
				)
			),
			'hover' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'hoverChildren' => array(
				'type' => 'boolean',
				'default' => false
			),
			'image' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'imgLink' => array(
				'type' => 'string',
				'default' => 'none',
				'enum' => array(
					'none',
					'media',
					'custom'
				)
			),
			'imgCustomLink' => array(
				'type' => 'object',
				'default' => array(
					'url' => '#',
					'isExternal' => false,
					'nofollow' => false
				)
			)
		),
		'example' => array(
			'attributes' => array(
				'image' => array(
					'url' => 'data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%22640%22%20height=%22400%22%20viewBox=%220%200%20640%20400%22%3E%3Crect%20width=%22640%22%20height=%22400%22%20fill=%22%23e5e7eb%22/%3E%3Cpath%20d=%22M0%20320l140-110%20110%2080%20130-130%20260%20200v40H0z%22%20fill=%22%23cbd5e1%22/%3E%3Ccircle%20cx=%22470%22%20cy=%22110%22%20r=%2238%22%20fill=%22%23f8fafc%22/%3E%3C/svg%3E',
					'size' => 'full'
				)
			)
		),
		'textdomain' => 'gridpixl-blocks',
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php',
		'editorStyle' => array(
			'gridpixl-blocks-shared'
		)
	),
	'list' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'gridpixl/list',
		'title' => 'List',
		'category' => 'gridpixl-blocks',
		'description' => 'A list of items, each with an icon and text.',
		'keywords' => array(
			'list',
			'bullets',
			'items',
			'ul',
			'gridpixl'
		),
		'supports' => array(
			'html' => false,
			'customClassName' => false,
			'customCSS' => false,
			'gridpixlOwnsChildren' => array(
				'list-item',
				'icon',
				'text'
			)
		),
		'attributes' => array(
			'uniqueId' => array(
				'type' => 'string',
				'default' => ''
			),
			'preset' => array(
				'type' => 'string',
				'default' => ''
			),
			'part' => array(
				'type' => 'string',
				'default' => ''
			),
			'htmlAttributes' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'items' => array(
					'type' => 'object'
				)
			),
			'display' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'flexDirection' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'justifyContent' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'alignItems' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'flexWrap' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'gridColumns' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'justifyItems' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'columnGap' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'rowGap' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'margin' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'padding' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'width' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'height' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'minWidth' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'maxWidth' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'minHeight' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'maxHeight' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'aspectRatio' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'objectFit' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'objectPosition' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'overflow' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'position' => array(
				'type' => 'string',
				'default' => ''
			),
			'offset' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'zIndex' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'anchorOffset' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'typography' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'color' => array(
				'type' => 'string',
				'default' => ''
			),
			'textAlign' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'background' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'border' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'opacity' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'boxShadow' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'filter' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'backdropFilter' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'transition' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'items' => array(
					'type' => 'object'
				)
			),
			'hover' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'hoverChildren' => array(
				'type' => 'boolean',
				'default' => false
			)
		),
		'allowedBlocks' => array(
			'gridpixl/list-item'
		),
		'providesContext' => array(
			'gridpixl/list' => 'uniqueId'
		),
		'example' => array(
			'innerBlocks' => array(
				array(
					'name' => 'gridpixl/list-item',
					'innerBlocks' => array(
						array(
							'name' => 'gridpixl/icon',
							'attributes' => array(
								'icon' => array(
									'library' => 'fa',
									'name' => 'FaCheck',
									'svg' => '<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 448 512" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path d="M438.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L160 338.7 393.4 105.4c12.5-12.5 32.8-12.5 45.3 0z"></path></svg>'
								)
							)
						),
						array(
							'name' => 'gridpixl/text',
							'attributes' => array(
								'content' => 'Global colors and fonts',
								'tag' => 'span'
							)
						)
					)
				),
				array(
					'name' => 'gridpixl/list-item',
					'innerBlocks' => array(
						array(
							'name' => 'gridpixl/icon',
							'attributes' => array(
								'icon' => array(
									'library' => 'fa',
									'name' => 'FaCheck',
									'svg' => '<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 448 512" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path d="M438.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L160 338.7 393.4 105.4c12.5-12.5 32.8-12.5 45.3 0z"></path></svg>'
								)
							)
						),
						array(
							'name' => 'gridpixl/text',
							'attributes' => array(
								'content' => 'Reusable presets',
								'tag' => 'span'
							)
						)
					)
				),
				array(
					'name' => 'gridpixl/list-item',
					'innerBlocks' => array(
						array(
							'name' => 'gridpixl/icon',
							'attributes' => array(
								'icon' => array(
									'library' => 'fa',
									'name' => 'FaCheck',
									'svg' => '<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 448 512" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><path d="M438.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L160 338.7 393.4 105.4c12.5-12.5 32.8-12.5 45.3 0z"></path></svg>'
								)
							)
						),
						array(
							'name' => 'gridpixl/text',
							'attributes' => array(
								'content' => 'One Style tab for every block',
								'tag' => 'span'
							)
						)
					)
				)
			)
		),
		'textdomain' => 'gridpixl-blocks',
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php',
		'editorStyle' => array(
			'gridpixl-blocks-shared'
		)
	),
	'list-item' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'gridpixl/list-item',
		'title' => 'List Item',
		'category' => 'gridpixl-blocks',
		'description' => 'One item of a list, with an icon and text.',
		'keywords' => array(
			'list item',
			'li',
			'bullet',
			'gridpixl'
		),
		'parent' => array(
			'gridpixl/list'
		),
		'supports' => array(
			'html' => false,
			'customClassName' => false,
			'customCSS' => false
		),
		'attributes' => array(
			'uniqueId' => array(
				'type' => 'string',
				'default' => ''
			),
			'preset' => array(
				'type' => 'string',
				'default' => ''
			),
			'part' => array(
				'type' => 'string',
				'default' => ''
			),
			'htmlAttributes' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'items' => array(
					'type' => 'object'
				)
			),
			'display' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'flexDirection' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'justifyContent' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'alignItems' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'flexWrap' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'gridColumns' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'justifyItems' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'columnGap' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'rowGap' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'margin' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'padding' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'width' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'height' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'minWidth' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'maxWidth' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'minHeight' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'maxHeight' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'aspectRatio' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'objectFit' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'objectPosition' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'overflow' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'position' => array(
				'type' => 'string',
				'default' => ''
			),
			'offset' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'zIndex' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'anchorOffset' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'typography' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'color' => array(
				'type' => 'string',
				'default' => ''
			),
			'textAlign' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'background' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'border' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'opacity' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'boxShadow' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'filter' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'backdropFilter' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'transition' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'items' => array(
					'type' => 'object'
				)
			),
			'hover' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'hoverChildren' => array(
				'type' => 'boolean',
				'default' => false
			)
		),
		'allowedBlocks' => array(
			'gridpixl/icon',
			'gridpixl/text'
		),
		'usesContext' => array(
			'gridpixl/list'
		),
		'providesContext' => array(
			'gridpixl/list-item' => 'uniqueId'
		),
		'example' => array(
			'innerBlocks' => array(
				array(
					'name' => 'gridpixl/icon'
				),
				array(
					'name' => 'gridpixl/text',
					'attributes' => array(
						'content' => 'Reusable presets',
						'tag' => 'span'
					)
				)
			)
		),
		'textdomain' => 'gridpixl-blocks',
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php',
		'editorStyle' => array(
			'gridpixl-blocks-shared'
		)
	),
	'text' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'gridpixl/text',
		'title' => 'Text',
		'category' => 'gridpixl-blocks',
		'description' => 'A paragraph or short piece of text with rich formatting.',
		'keywords' => array(
			'text',
			'paragraph',
			'gridpixl'
		),
		'supports' => array(
			'html' => false,
			'customClassName' => false,
			'customCSS' => false,
			'splitting' => true
		),
		'attributes' => array(
			'uniqueId' => array(
				'type' => 'string',
				'default' => ''
			),
			'preset' => array(
				'type' => 'string',
				'default' => ''
			),
			'part' => array(
				'type' => 'string',
				'default' => ''
			),
			'htmlAttributes' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'items' => array(
					'type' => 'object'
				)
			),
			'display' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'flexDirection' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'justifyContent' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'alignItems' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'flexWrap' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'gridColumns' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'justifyItems' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'columnGap' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'rowGap' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'margin' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'padding' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'width' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'height' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'minWidth' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'maxWidth' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'minHeight' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'maxHeight' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'aspectRatio' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'objectFit' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'objectPosition' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'overflow' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'position' => array(
				'type' => 'string',
				'default' => ''
			),
			'offset' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'zIndex' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'anchorOffset' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'typography' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'color' => array(
				'type' => 'string',
				'default' => ''
			),
			'textAlign' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'background' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'border' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'opacity' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'boxShadow' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'filter' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'backdropFilter' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'transition' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'items' => array(
					'type' => 'object'
				)
			),
			'hover' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'hoverChildren' => array(
				'type' => 'boolean',
				'default' => false
			),
			'content' => array(
				'type' => 'string',
				'default' => '',
				'role' => 'content'
			),
			'tag' => array(
				'type' => 'string',
				'enum' => array(
					'p',
					'div',
					'span'
				),
				'default' => 'p'
			),
			'link' => array(
				'type' => 'object',
				'default' => array(
					'url' => '',
					'isExternal' => false,
					'nofollow' => false
				)
			)
		),
		'usesContext' => array(
			'gridpixl/button',
			'gridpixl/counter',
			'gridpixl/list-item'
		),
		'example' => array(
			'attributes' => array(
				'content' => 'GridPixl blocks share one Style tab, so every block can be styled the same way.',
				'tag' => 'p'
			)
		),
		'textdomain' => 'gridpixl-blocks',
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php',
		'editorStyle' => array(
			'gridpixl-blocks-shared'
		)
	)
);
