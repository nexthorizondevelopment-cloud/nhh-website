/**
 * Editor registration for the NHH dynamic blocks: a live server preview plus a
 * few settings. Plain browser JavaScript (no build step) using WordPress globals.
 */
( function ( wp ) {
	const { registerBlockType } = wp.blocks;
	const { createElement: el, Fragment } = wp.element;
	const ServerSideRender = wp.serverSideRender;
	const { InspectorControls, useBlockProps } = wp.blockEditor;
	const { PanelBody, SelectControl, RangeControl, ToggleControl } = wp.components;
	const { __ } = wp.i18n;

	const preview = ( name ) =>
		function Edit( props ) {
			return el(
				'div',
				useBlockProps(),
				el( ServerSideRender, {
					block: name,
					attributes: props.attributes,
					urlQueryArgs: props.context && props.context.postId ? { post_id: props.context.postId } : {},
				} )
			);
		};

	const common = {
		apiVersion: 3,
		category: 'design',
		usesContext: [ 'postId', 'postType' ],
		supports: { html: false, align: [ 'wide', 'full' ] },
		save: () => null,
	};

	registerBlockType( 'nhh/project-grid', {
		...common,
		title: __( 'Project grid', 'nhh-core' ),
		description: __( 'Project cards: featured, related, latest, or the filtered Projects page.', 'nhh-core' ),
		icon: 'grid-view',
		attributes: {
			source: { type: 'string', default: 'featured' },
			count: { type: 'integer', default: 6 },
			columns: { type: 'integer', default: 3 },
			layout: { type: 'string', default: 'grid' },
		},
		edit( props ) {
			const { attributes: a, setAttributes: set } = props;
			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Projects to show', 'nhh-core' ) },
						el( SelectControl, {
							label: __( 'Source', 'nhh-core' ),
							value: a.source,
							options: [
								{ label: __( 'Featured projects', 'nhh-core' ), value: 'featured' },
								{ label: __( 'Latest projects', 'nhh-core' ), value: 'latest' },
								{ label: __( 'Related to this project', 'nhh-core' ), value: 'related' },
								{ label: __( 'Projects page (filtered)', 'nhh-core' ), value: 'archive' },
							],
							onChange: ( v ) => set( { source: v } ),
						} ),
						a.source !== 'archive' &&
							el( RangeControl, { label: __( 'Number of projects', 'nhh-core' ), min: 1, max: 12, value: a.count, onChange: ( v ) => set( { count: v } ) } ),
						el( SelectControl, {
							label: __( 'Columns', 'nhh-core' ),
							value: String( a.columns ),
							options: [ { label: '2', value: '2' }, { label: '3', value: '3' } ],
							onChange: ( v ) => set( { columns: parseInt( v, 10 ) } ),
						} ),
						el( ToggleControl, {
							label: __( 'First card large', 'nhh-core' ),
							checked: a.layout === 'feature',
							onChange: ( v ) => set( { layout: v ? 'feature' : 'grid' } ),
						} )
					)
				),
				preview( 'nhh/project-grid' )( props )
			);
		},
	} );

	const simple = [
		[ 'nhh/project-filters', __( 'Project filters', 'nhh-core' ), 'filter' ],
		[ 'nhh/project-meta', __( 'Project status · type · location', 'nhh-core' ), 'tag' ],
		[ 'nhh/project-summary', __( 'Project summary', 'nhh-core' ), 'editor-quote' ],
		[ 'nhh/spec-strip', __( 'Project specs', 'nhh-core' ), 'editor-table' ],
		[ 'nhh/project-gallery', __( 'Project gallery', 'nhh-core' ), 'format-gallery' ],
		[ 'nhh/project-video', __( 'Project video', 'nhh-core' ), 'video-alt3' ],
		[ 'nhh/inquiry-form', __( 'Inquiry form', 'nhh-core' ), 'email-alt' ],
	];
	simple.forEach( ( [ name, title, icon ] ) =>
		registerBlockType( name, {
			...common,
			title,
			icon,
			attributes:
				name === 'nhh/project-meta'
					? { withType: { type: 'boolean', default: true } }
					: name === 'nhh/inquiry-form'
					? { formId: { type: 'integer', default: 1 } }
					: {},
			edit: preview( name ),
		} )
	);
} )( window.wp );
