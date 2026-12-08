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
			type: { type: 'string', default: '' },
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
						( a.source === 'featured' || a.source === 'latest' ) &&
							el( SelectControl, {
								label: __( 'Project type', 'nhh-core' ),
								value: a.type,
								options: [
									{ label: __( 'All types', 'nhh-core' ), value: '' },
									{ label: __( 'Custom homes', 'nhh-core' ), value: 'custom-home' },
									{ label: __( 'Renovations', 'nhh-core' ), value: 'renovation' },
									{ label: __( 'Outdoor living', 'nhh-core' ), value: 'outdoor-living' },
								],
								onChange: ( v ) => set( { type: v } ),
							} ),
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

	const typeControl = ( a, set ) =>
		el( SelectControl, {
			label: __( 'Plan type', 'nhh-core' ),
			value: a.postType,
			options: [
				{ label: __( 'Home plans', 'nhh-core' ), value: 'property' },
				{ label: __( 'ADU plans', 'nhh-core' ), value: 'adu-pages' },
			],
			onChange: ( v ) => set( { postType: v } ),
		} );

	registerBlockType( 'nhh/plan-grid', {
		...common,
		title: __( 'Plan grid', 'nhh-core' ),
		description: __( 'Home plan or ADU plan cards, filtered by the address on hub pages.', 'nhh-core' ),
		icon: 'layout',
		attributes: {
			postType: { type: 'string', default: 'property' },
			collection: { type: 'string', default: '' },
			count: { type: 'integer', default: 12 },
			useFilters: { type: 'boolean', default: true },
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
						{ title: __( 'Plans to show', 'nhh-core' ) },
						typeControl( a, set ),
						a.postType === 'property' &&
							el( SelectControl, {
								label: __( 'Collection', 'nhh-core' ),
								value: a.collection,
								options: [
									{ label: __( 'All', 'nhh-core' ), value: '' },
									{ label: __( 'Luxury', 'nhh-core' ), value: 'luxury' },
									{ label: __( 'Lake house', 'nhh-core' ), value: 'lake' },
								],
								onChange: ( v ) => set( { collection: v } ),
							} ),
						el( RangeControl, { label: __( 'Plans per page', 'nhh-core' ), min: 1, max: 48, value: a.count, onChange: ( v ) => set( { count: v } ) } ),
						el( ToggleControl, {
							label: __( 'Use filters from the address', 'nhh-core' ),
							checked: a.useFilters,
							onChange: ( v ) => set( { useFilters: v } ),
						} )
					)
				),
				preview( 'nhh/plan-grid' )( props )
			);
		},
	} );

	registerBlockType( 'nhh/plan-filters', {
		...common,
		title: __( 'Plan filters', 'nhh-core' ),
		icon: 'filter',
		attributes: { postType: { type: 'string', default: 'property' } },
		edit( props ) {
			return el(
				Fragment,
				null,
				el( InspectorControls, null, el( PanelBody, { title: __( 'Filters', 'nhh-core' ) }, typeControl( props.attributes, props.setAttributes ) ) ),
				preview( 'nhh/plan-filters' )( props )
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
		[ 'nhh/breadcrumbs', __( 'Breadcrumbs', 'nhh-core' ), 'arrow-right-alt2' ],
		[ 'nhh/plan-meta', __( 'Plan type · number · collection', 'nhh-core' ), 'tag' ],
		[ 'nhh/plan-specs', __( 'Plan specs', 'nhh-core' ), 'editor-table' ],
		[ 'nhh/plan-features', __( 'Plan features', 'nhh-core' ), 'editor-ul' ],
		[ 'nhh/plan-video', __( 'Plan video tour', 'nhh-core' ), 'video-alt3' ],
		[ 'nhh/plan-floor-plans', __( 'Floor plans', 'nhh-core' ), 'layout' ],
		[ 'nhh/plan-credit', __( 'Plan designer credit', 'nhh-core' ), 'info' ],
		[ 'nhh/team', __( 'Team', 'nhh-core' ), 'groups' ],
		[ 'nhh/remote-image', __( 'Photo from the current site', 'nhh-core' ), 'format-image' ],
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
					? { formId: { type: 'integer', default: 1 }, form: { type: 'string', default: '' } }
					: name === 'nhh/remote-image'
					? { url: { type: 'string', default: '' }, alt: { type: 'string', default: '' }, ratio: { type: 'string', default: '' }, width: { type: 'string', default: '' } }
					: {},
			edit: preview( name ),
		} )
	);
} )( window.wp );
