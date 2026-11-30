( function ( wp ) {
	var el = wp.element.createElement;
	var useEffect = wp.element.useEffect;
	var useRef = wp.element.useRef;
	var useState = wp.element.useState;
	var registerBlockType = wp.blocks.registerBlockType;
	var Placeholder = wp.components.Placeholder;
	var ToolbarGroup = wp.components.ToolbarGroup;
	var ToolbarItem = wp.components.ToolbarItem;
	var ToolbarButton = wp.components.ToolbarButton;
	var BlockControls = wp.blockEditor.BlockControls;
	var ServerSideRender = wp.serverSideRender;
	var __ = wp.i18n.__;
	var useBlockProps = wp.blockEditor.useBlockProps;

	function templateState( templates, templateId ) {
		var options = [
			{
				label: __( 'Select a template', 'wp-google-reviews' ),
				value: '0'
			}
		];
		var selected = null;
		var i;

		for ( i = 0; i < templates.length; i++ ) {
			if ( String( templates[ i ].id ) === String( templateId ) ) {
				selected = templates[ i ];
			}
			options.push( {
				label: templates[ i ].title,
				value: String( templates[ i ].id )
			} );
		}

		if ( templateId > 0 && ! selected ) {
			options.push( {
				label: __( 'Saved template is no longer available', 'wp-google-reviews' ),
				value: String( templateId )
			} );
		}

		return {
			options: options,
			selected: selected
		};
	}

	function editTemplateUrl( editUrl, templateId ) {
		if ( ! editUrl || templateId < 1 ) {
			return '';
		}
		var url = editUrl.replace( /&amp;/g, '&' );
		return url + ( url.indexOf( '?' ) === -1 ? '?' : '&' ) + 'tid=' + encodeURIComponent( String( templateId ) );
	}

	function templateToolbar( templateId, options, onChange, editUrl, onRefresh ) {
		var href = editTemplateUrl( editUrl, templateId );

		return el(
			BlockControls,
			null,
			el(
				ToolbarGroup,
				{ className: 'wprev-google-toolbar-group' },
				el( ToolbarItem, null, function ( itemProps ) {
					var className = 'wprev-google-toolbar-select';
					if ( itemProps.className ) {
						className += ' ' + itemProps.className;
					}

					return el(
						'select',
						Object.assign( {}, itemProps, {
							className: className,
							value: String( templateId || 0 ),
							'aria-label': __( 'Review template', 'wp-google-reviews' ),
							onChange: function ( event ) {
								onChange( event.target.value );
							}
						} ),
						options.map( function ( option ) {
							return el(
								'option',
								{
									key: option.value,
									value: option.value
								},
								option.label
							);
						} )
					);
				} ),
				href
					? el(
						ToolbarButton,
						{
							className: 'wprev-google-toolbar-edit',
							onClick: function () {
								window.open( href, '_blank', 'noopener,noreferrer' );
							}
						},
						__( 'Edit Template', 'wp-google-reviews' )
					)
					: null,
				templateId > 0
					? el(
						ToolbarButton,
						{
							className: 'wprev-google-toolbar-refresh',
							icon: 'update',
							label: __( 'Refresh template', 'wp-google-reviews' ),
							onClick: onRefresh
						},
						__( 'Refresh', 'wp-google-reviews' )
					)
					: null
			)
		);
	}

	function ReviewPreview( props ) {
		var ref = useRef( null );
		var queryRef = useRef( null );

		if ( ! queryRef.current || queryRef.current.wprev_refresh !== props.previewKey ) {
			queryRef.current = { wprev_refresh: props.previewKey };
		}

		useEffect( function () {
			var node = ref.current;
			if ( ! node ) {
				return;
			}
			var win = node.ownerDocument.defaultView || window;

			function init() {
				if ( win.wprevInitReviewSliders ) {
					win.wprevInitReviewSliders( node );
				}
			}

			var observer = new win.MutationObserver( init );
			observer.observe( node, { childList: true, subtree: true } );
			init();

			return function () {
				observer.disconnect();
			};
		}, [] );

		return el(
			'div',
			{ ref: ref, className: 'wprev-google-block-preview' },
			el( ServerSideRender, {
				block: 'wp-google-reviews/template',
				attributes: props.attributes,
				urlQueryArgs: queryRef.current,
				EmptyResponsePlaceholder: function () {
					return el(
						'p',
						{ className: 'wprev-google-block-summary' },
						__( 'This template has no reviews to display. Check its source filter on the Templates page.', 'wp-google-reviews' )
					);
				}
			} )
		);
	}

	registerBlockType( 'wp-google-reviews/template', {
		edit: function ( props ) {
			var blockProps = useBlockProps();
			var config = window.wprevGoogleReviewsBlock || { templates: [], templatesUrl: '' };
			var templates = config.templates || [];
			var templateId = props.attributes.templateId || 0;
			var previewState = useState( 0 );
			var previewKey = previewState[ 0 ];
			var setPreviewKey = previewState[ 1 ];
			var state = templateState( templates, templateId );
			var onChange = function ( value ) {
				props.setAttributes( { templateId: parseInt( value, 10 ) || 0 } );
			};
			var refreshPreview = function () {
				setPreviewKey( function ( key ) {
					return key + 1;
				} );
			};

			var canvas;
			if ( ! templates.length ) {
				canvas = el(
					Placeholder,
					{
						icon: 'star-filled',
						label: __( 'WP Google Review Slider', 'wp-google-reviews' ),
						instructions: __( 'Create a review template first, then choose it from the block toolbar. Refresh this page after you create the template.', 'wp-google-reviews' )
					},
					config.templatesUrl
						? el(
							'a',
							{
								href: config.templatesUrl,
								target: '_blank',
								rel: 'noopener noreferrer'
							},
							__( 'Open Templates', 'wp-google-reviews' )
						)
						: null
				);
			} else if ( templateId < 1 ) {
				canvas = el(
					Placeholder,
					{
						icon: 'star-filled',
						label: __( 'WP Google Review Slider', 'wp-google-reviews' ),
						instructions: __( 'Choose a review template from the block toolbar.', 'wp-google-reviews' )
					}
				);
			} else {
				canvas = el( ReviewPreview, {
					attributes: props.attributes,
					previewKey: previewKey
				} );
			}

			return el(
				'div',
				blockProps,
				templates.length ? templateToolbar( templateId, state.options, onChange, config.editUrl || '', refreshPreview ) : null,
				canvas
			);
		},
		save: function () {
			return null;
		}
	} );
} )( window.wp );
