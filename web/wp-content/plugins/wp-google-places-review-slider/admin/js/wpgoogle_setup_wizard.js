/**
 * Setup wizard screen (admin.php?page=wp_google-setup).
 *
 * Steps: get reviews, choose a look (saves a real template and shows its
 * preview), add to the site, finish.
 */
( function ( $ ) {
	'use strict';

	var cfg = window.wpgoogleWizard || {};
	var i18n = cfg.i18n || {};
	var state = cfg.state || {};
	var steps = [ 'source', 'look', 'place', 'finish' ];

	var current = 0;
	var furthest = 0;
	var savedKey = '';
	var saveTimer = null;
	var saveRequest = null;

	var $root;

	function text( key ) {
		return i18n[ key ] || '';
	}

	function post( action, data ) {
		return $.post( cfg.ajaxurl, $.extend( { action: action, nonce: cfg.nonce }, data ) );
	}

	// The Get Google Reviews page's download actions, with the nonce they check.
	function postDfs( action, data ) {
		return $.post( cfg.ajaxurl, $.extend( { action: action, nonce: cfg.dfsNonce }, data ) );
	}

	function setStatus( $el, message, type ) {
		$el.removeClass( 'is-error is-success is-info' ).addClass( 'is-' + ( type || 'info' ) );
		$el.text( message ).prop( 'hidden', ! message );
	}

	// Ajax replies are { success, data }, but a failed request (or a PHP notice
	// printed first) can leave the JSON inside a string.
	function parseResponse( response ) {
		if ( 'string' === typeof response ) {
			var start = response.indexOf( '{' );
			try {
				return start > -1 ? JSON.parse( response.slice( start ) ) : null;
			} catch ( e ) {
				return null;
			}
		}
		return response;
	}

	// The download actions answer errors with data.message, the task check with data.error.
	function errorMessage( response ) {
		response = parseResponse( response );
		if ( response && response.data && response.data.message ) {
			return response.data.message;
		}
		if ( response && response.data && response.data.error ) {
			return response.data.error;
		}
		return text( 'requestFailed' );
	}

	/* ---------- Step 1: reviews ---------- */

	function findSource( id ) {
		var list = state.sources || [];
		for ( var i = 0; i < list.length; i++ ) {
			if ( list[ i ].id === id ) {
				return list[ i ];
			}
		}
		return null;
	}

	// The Google business downloaded (or downloading) in this visit, for "Add a different Google business".
	var downloadedSource = '';

	// Search terms or Place ID waiting for "Yes, download the reviews".
	var confirmQuery = null;

	// Google reviews come from DataForSEO, which takes from a few seconds to many minutes.
	// The site keeps checking on its own (WP-Cron), so this page only follows along while it's
	// open: often at first, then every 20 seconds.
	var follow = { source: '', query: '', started: 0, timer: null };

	function nextCheckIn() {
		return ( Date.now() - follow.started ) < 2 * 60 * 1000 ? 5000 : 20000;
	}

	function elapsed( since ) {
		var secs = Math.max( 0, Math.round( ( Date.now() - since ) / 1000 ) );
		var mins = Math.floor( secs / 60 );
		if ( mins >= 60 ) {
			return Math.floor( mins / 60 ) + 'h ' + ( mins % 60 ) + 'm';
		}
		return mins + ':' + ( '0' + ( secs % 60 ) ).slice( -2 );
	}

	function setBusy( busy ) {
		$root.find( '[data-find], [data-get-reviews], [data-change-query]' ).prop( 'disabled', busy );
		$root.find( '[data-get-spinner]' ).toggleClass( 'is-active', busy );
	}

	function updateSourceNote( src ) {
		if ( ! src ) {
			return;
		}
		// Source ids hold search terms, so compare them instead of building a selector.
		$root.find( '[data-source-note]' ).filter( function () {
			return $( this ).attr( 'data-source-note' ) === src.id;
		} ).text(
			src.count > 0 ? text( 'savedNote' ).replace( '%s', src.count ) : text( 'downloadingNote' )
		);
	}

	function pickedRadio() {
		return $root.find( 'input[name="wpgoogle-wiz-source"]:checked' );
	}

	function showWaiting() {
		var $status = $root.find( '[data-source-status]' );
		setStatus( $status, text( 'downloading' ).replace( '%s', elapsed( follow.started ) ) + ' ' + text( 'canContinue' ), 'info' );
		$root.find( '[data-finish-pending]' ).prop( 'hidden', false );
	}

	// Back from "Check that this is your business" to the search box.
	function showQueryForm() {
		confirmQuery = null;
		$root.find( '[data-confirm]' ).prop( 'hidden', true );
		$root.find( '[data-query-form]' ).prop( 'hidden', false );
	}

	// Whether the followed download is the one picked in step 1 (or a new business being added).
	function followsSelection() {
		var $radio = pickedRadio();
		return ! $radio.length || 'new' === $radio.val() || $radio.val() === follow.source || ! follow.source;
	}

	// Handle any reply about the download: still running, saved, or failed.
	function handleDownload( response ) {
		response = parseResponse( response );
		var $status = $root.find( '[data-source-status]' );
		if ( response && response.data && response.data.sources ) {
			state.sources = response.data.sources;
		}
		if ( response && response.success && response.data.pending ) {
			follow.source = response.data.source;
			var src = findSource( follow.source );
			follow.query = src ? src.query : follow.query;
			follow.started = ( response.data.started || 0 ) * 1000 || follow.started || Date.now();
			updateSourceNote( src );
			setBusy( false );
			if ( followsSelection() ) {
				state.source = follow.source;
				downloadedSource = follow.source;
				setNavMessage( '' );
				showQueryForm();
				showWaiting();
			}
			window.clearTimeout( follow.timer );
			follow.timer = window.setTimeout( checkDownload, nextCheckIn() );
			return;
		}

		var followed = follow.source;
		var shown = followsSelection();
		follow.source = '';
		follow.query = '';
		setBusy( false );
		$root.find( '[data-finish-pending]' ).prop( 'hidden', true );
		if ( ! shown ) {
			// Finished for a business that isn't picked right now: just update its label.
			updateSourceNote( findSource( followed ) );
			return;
		}
		if ( response && response.success ) {
			state.source = response.data.source;
			downloadedSource = response.data.source;
			updateSourceNote( findSource( state.source ) );
			setStatus( $status, response.data.message, 'success' );
			setNavMessage( '' );
			// The reviews just arrived: redraw the preview with them.
			if ( state.tid ) {
				savedKey = '';
				queueSave( 0 );
			}
		} else {
			setStatus( $status, errorMessage( response ), 'error' );
		}
	}

	function checkDownload() {
		if ( ! follow.source ) {
			return;
		}
		post( 'wpgoogle_wizard_poll_reviews', { source: follow.source } )
			.done( handleDownload )
			.fail( function ( xhr ) {
				// A dropped check isn't fatal; the task is still running. Try again.
				if ( ! xhr || ! xhr.responseText ) {
					follow.timer = window.setTimeout( checkDownload, nextCheckIn() );
					return;
				}
				handleDownload( xhr.responseText );
			} );
	}

	// What goes to DataForSEO: search terms (they have a space) or a Place ID (no space).
	function readQuery() {
		var query = $.trim( $( '#wpgoogle-wiz-query' ).val() ).replace( /\s+/g, ' ' );
		if ( /^https?:\/\//i.test( query ) ) {
			// A Google link only helps when it carries the Place ID.
			var match = query.match( /[?&](?:placeid|place_id|query_place_id)=([^&#]+)/i );
			if ( ! match ) {
				return { error: text( 'notALink' ) };
			}
			try {
				query = decodeURIComponent( match[ 1 ] );
			} catch ( e ) {
				query = match[ 1 ];
			}
		}
		if ( '' === query ) {
			return { error: text( 'needQuery' ) };
		}
		var isPlace = -1 === query.indexOf( ' ' );
		if ( isPlace && query.length < 20 ) {
			// One word is sent as a Place ID, and a business name alone isn't one.
			return { error: text( 'needCity' ) };
		}
		return { query: query, isPlace: isPlace };
	}

	// "Check that this is your business": show what will be searched, with a link to see it on Google.
	function showConfirm() {
		var $status = $root.find( '[data-source-status]' );
		var q = readQuery();
		if ( q.error ) {
			setStatus( $status, q.error, 'error' );
			$( '#wpgoogle-wiz-query' ).trigger( 'focus' );
			return;
		}
		if ( follow.source && follow.query === q.query ) {
			// Already on its way; a second download would only use up the daily limit.
			showWaiting();
			return;
		}
		if ( state.atLimit ) {
			setStatus( $status, text( 'atLimit' ), 'error' );
			return;
		}
		setStatus( $status, '', 'info' );
		confirmQuery = {
			query: q.query,
			sort: $root.find( 'input[name="wpgoogle-wiz-sort"]:checked' ).val() || 'newest'
		};

		var parts = text( q.isPlace ? 'confirmPlace' : 'confirmSearch' ).split( '%s' );
		$root.find( '[data-confirm-text]' ).empty()
			.append( document.createTextNode( parts[ 0 ] ) )
			.append( $( '<strong>' ).text( q.query ) )
			.append( document.createTextNode( parts.slice( 1 ).join( '%s' ) ) );
		$root.find( '[data-confirm-link]' )
			.attr( 'href', q.isPlace
				? 'https://search.google.com/local/reviews?placeid=' + encodeURIComponent( q.query )
				: 'https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent( q.query ) )
			.text( text( q.isPlace ? 'checkPlace' : 'checkSearch' ) );
		$root.find( '[data-query-form]' ).prop( 'hidden', true );
		$root.find( '[data-confirm]' ).prop( 'hidden', false );
		$root.find( '[data-get-reviews]' ).trigger( 'focus' );
	}

	function editQuery() {
		showQueryForm();
		setStatus( $root.find( '[data-source-status]' ), '', 'info' );
		$( '#wpgoogle-wiz-query' ).trigger( 'focus' );
	}

	// One of the Get Google Reviews page's actions, as a promise of its data or an error message.
	function dfsStep( action, data ) {
		var deferred = $.Deferred();
		postDfs( action, data )
			.done( function ( response ) {
				response = parseResponse( response );
				if ( response && response.success ) {
					deferred.resolve( response.data || {} );
				} else {
					deferred.reject( errorMessage( response ) );
				}
			} )
			.fail( function ( xhr ) {
				deferred.reject( errorMessage( xhr && xhr.responseText ? xhr.responseText : null ) );
			} );
		return deferred.promise();
	}

	function getReviews() {
		if ( ! confirmQuery ) {
			showConfirm();
			return;
		}
		var q = confirmQuery;
		var $status = $root.find( '[data-source-status]' );

		window.clearTimeout( follow.timer );
		follow.source = '';
		follow.query = '';
		follow.started = Date.now();
		setBusy( true );
		setStatus( $status, text( 'starting' ), 'info' );

		// The same three steps as the Get Google Reviews page: save the business,
		// start the DataForSEO task, and save the task id so it can be finished later.
		dfsStep( 'wpfbr_dfs_save_place_id', { place_id: q.query, sort_option: q.sort } )
			.then( function () {
				return dfsStep( 'wpfbr_dfs_test_search', {
					search_terms: q.query,
					location: 'US',
					language: 'en',
					sort_option: q.sort,
					edit_place: ''
				} );
			} )
			.then( function ( started ) {
				if ( ! started.task_id ) {
					return $.Deferred().reject( text( 'noTask' ) ).promise();
				}
				return dfsStep( 'wpfbr_dfs_save_task_id', { place_id: q.query, task_id: started.task_id } );
			} )
			.then(
				function () {
					// From here on, follow it like any download that's on its way.
					post( 'wpgoogle_wizard_poll_reviews', { query: q.query, just_started: 1 } )
						.done( handleDownload )
						.fail( function ( xhr ) {
							handleDownload( xhr && xhr.responseText ? xhr.responseText : null );
						} );
				},
				function ( message ) {
					setBusy( false );
					setStatus( $status, message || text( 'requestFailed' ), 'error' );
				}
			);
	}

	// Reviews saved, or on their way: either way setup can go on.
	function usable( src ) {
		return !! ( src && ( src.count > 0 || src.pending || follow.source === src.id ) );
	}

	function canLeaveSource() {
		var $radio = pickedRadio();
		if ( $radio.length && 'new' !== $radio.val() ) {
			state.source = $radio.val();
		} else if ( $radio.length || downloadedSource ) {
			// "Add a different Google business" counts once its download worked or started.
			if ( ! downloadedSource ) {
				return false;
			}
			state.source = downloadedSource;
		}
		return usable( findSource( state.source ) );
	}

	/* ---------- Step 2: look ---------- */

	function lookValues() {
		return {
			source: state.source,
			style: $root.find( 'input[name="wpgoogle-wiz-style"]:checked' ).val() || '1',
			layout: $root.find( 'input[name="wpgoogle-wiz-layout"]:checked' ).val() || 'slider',
			per_row: $root.find( 'input[name="wpgoogle-wiz-perrow"]:checked' ).val() || '3',
			rows: $root.find( 'input[name="wpgoogle-wiz-rows"]:checked' ).val() || '1',
			badge: $root.find( 'input[name="wpgoogle-wiz-badge"]:checked' ).val() || 'above',
			read_more: $root.find( 'input[name="wpgoogle-wiz-readmore"]:checked' ).val() || '30'
		};
	}

	// A badge beside the reviews leaves little room for 3 or 4 reviews per row.
	function updateBadgeHint() {
		var values = lookValues();
		var side = 'left' === values.badge || 'right' === values.badge;
		$root.find( '[data-badge-hint]' ).prop( 'hidden', ! ( side && parseInt( values.per_row, 10 ) >= 3 ) );
	}

	function queueSave( delay ) {
		updateBadgeHint();
		window.clearTimeout( saveTimer );
		saveTimer = window.setTimeout( saveTemplate, delay );
	}

	function saveTemplate() {
		var values = lookValues();
		var key = JSON.stringify( values );
		if ( key === savedKey && state.tid ) {
			return;
		}
		if ( saveRequest ) {
			saveRequest.abort();
		}

		var $spin = $root.find( '[data-preview-spinner]' );
		var $msg = $root.find( '[data-preview-msg]' );
		$spin.addClass( 'is-active' );
		$msg.text( text( 'saving' ) );
		$root.find( '[data-preview-wrap]' ).addClass( 'is-loading' );

		saveRequest = post( 'wpgoogle_wizard_save_template', $.extend( { tid: state.tid || 0 }, values ) )
			.done( function ( response ) {
				if ( ! response || ! response.success ) {
					$msg.text( errorMessage( response ) );
					return;
				}
				savedKey = key;
				state.tid = response.data.tid;
				state.title = response.data.title;
				state.shortcode = response.data.shortcode;
				// Before the real reviews arrive, the preview uses sample reviews; say so.
				$msg.text( response.data.sample ? text( 'sampleNote' ) : '' );
				$root.find( '[data-preview-wrap]' ).toggleClass( 'is-sample', !! response.data.sample );
				var $preview = $root.find( '[data-preview]' );
				if ( ! response.data.html ) {
					$preview.html( $( '<p class="wpgoogle-wiz__waiting">' ).text( text( 'previewWaiting' ) ) );
				} else {
					$preview.html( response.data.html );
				}
				if ( typeof window.wprevInitReviewSliders === 'function' ) {
					window.wprevInitReviewSliders( $preview[ 0 ] );
				}
				fillTemplateDetails();
			} )
			.fail( function ( xhr, status ) {
				if ( 'abort' !== status ) {
					$msg.text( text( 'requestFailed' ) );
				}
			} )
			.always( function ( a, status ) {
				if ( 'abort' === status ) {
					return;
				}
				saveRequest = null;
				$spin.removeClass( 'is-active' );
				$root.find( '[data-preview-wrap]' ).removeClass( 'is-loading' );
			} );
	}

	/* ---------- Step 3: place ---------- */

	function fillTemplateDetails() {
		$root.find( '[data-template-title]' ).text( state.title ? '“' + state.title + '”' : '' );
		$root.find( '[data-shortcode]' ).text( state.tid ? ( state.shortcode || '[wprevpro_usetemplate tid="' + state.tid + '"]' ) : '' );
	}

	function showPage( page ) {
		if ( ! page ) {
			return;
		}
		state.page = page;
		$root.find( '[data-page-edit]' ).attr( 'href', page.edit );
		$root.find( '[data-page-view]' ).attr( 'href', page.view );
		$root.find( '[data-page-links]' ).prop( 'hidden', false );
		// One page is enough; the form would only make a duplicate.
		$root.find( '[data-page-form]' ).prop( 'hidden', true );
	}

	function createPage() {
		var $btn = $root.find( '[data-create-page]' );
		var $spin = $root.find( '[data-page-spinner]' );
		var $status = $root.find( '[data-page-status]' );

		$btn.prop( 'disabled', true );
		$spin.addClass( 'is-active' );
		setStatus( $status, text( 'creatingPage' ), 'info' );

		post( 'wpgoogle_wizard_create_page', { tid: state.tid, title: $.trim( $( '#wpgoogle-wiz-pagetitle' ).val() ) } )
			.done( function ( response ) {
				if ( response && response.success ) {
					setStatus( $status, response.data.message, 'success' );
					showPage( response.data.page );
				} else {
					setStatus( $status, errorMessage( response ), 'error' );
				}
			} )
			.fail( function () {
				setStatus( $status, text( 'requestFailed' ), 'error' );
			} )
			.always( function () {
				$btn.prop( 'disabled', false );
				$spin.removeClass( 'is-active' );
			} );
	}

	function copyShortcode() {
		var value = $root.find( '[data-shortcode]' ).text();
		var $btn = $root.find( '[data-copy-shortcode]' );
		var done = function () {
			$btn.text( text( 'copied' ) );
			window.setTimeout( function () {
				$btn.text( text( 'copy' ) );
			}, 1500 );
		};
		if ( navigator.clipboard && window.isSecureContext ) {
			navigator.clipboard.writeText( value ).then( done );
			return;
		}
		var $tmp = $( '<textarea readonly>' ).val( value ).css( { position: 'absolute', left: '-9999px' } ).appendTo( 'body' );
		$tmp[ 0 ].select();
		try {
			document.execCommand( 'copy' );
			done();
		} catch ( e ) {}
		$tmp.remove();
	}

	/* ---------- Navigation ---------- */

	function setNavMessage( message ) {
		$root.find( '[data-nav-msg]' ).text( message );
	}

	function show( index, focus ) {
		current = index;
		furthest = Math.max( furthest, index );
		var key = steps[ index ];

		$root.find( '[data-step]' ).each( function () {
			$( this ).prop( 'hidden', $( this ).attr( 'data-step' ) !== key );
		} );
		$root.find( '[data-step-item]' ).each( function ( i ) {
			$( this ).toggleClass( 'is-current', i === index ).toggleClass( 'is-done', i < index );
			$( this ).find( '[data-goto]' ).prop( 'disabled', i > furthest ).attr( 'aria-current', i === index ? 'step' : null );
		} );

		$root.find( '[data-prev]' ).prop( 'hidden', 0 === index );
		$root.find( '[data-next]' ).text( index === steps.length - 1 ? text( 'finish' ) : text( 'continue' ) );
		$root.find( '[data-count]' ).text( text( 'stepOf' ).replace( '%1$d', index + 1 ).replace( '%2$d', steps.length ) );
		setNavMessage( '' );

		if ( 'look' === key ) {
			queueSave( 0 );
		}
		if ( 'place' === key ) {
			fillTemplateDetails();
		}
		if ( focus ) {
			$root.find( '[data-step="' + key + '"] h2' ).trigger( 'focus' );
		}
	}

	function next() {
		var key = steps[ current ];
		if ( 'source' === key && ! canLeaveSource() ) {
			setNavMessage( text( 'needReviews' ) );
			return;
		}
		if ( 'look' === key && ( ! state.tid || saveRequest ) ) {
			setNavMessage( text( 'noTemplate' ) );
			return;
		}
		if ( current === steps.length - 1 ) {
			finish();
			return;
		}
		show( current + 1, true );
	}

	function finish() {
		var $btn = $root.find( '[data-next]' ).prop( 'disabled', true );
		post( 'wpgoogle_wizard_finish', {} )
			.done( function ( response ) {
				if ( response && response.success && response.data.redirect ) {
					window.location.href = response.data.redirect;
					return;
				}
				setNavMessage( errorMessage( response ) );
				$btn.prop( 'disabled', false );
			} )
			.fail( function () {
				setNavMessage( text( 'requestFailed' ) );
				$btn.prop( 'disabled', false );
			} );
	}

	$( function () {
		$root = $( '[data-wpgoogle-wizard]' );
		if ( ! $root.length ) {
			return;
		}

		$root.on( 'change', 'input[name="wpgoogle-wiz-source"]', function () {
			var isNew = 'new' === $( this ).val();
			$root.find( '[data-new-source]' ).prop( 'hidden', ! isNew );
			setStatus( $root.find( '[data-source-status]' ), '', 'info' );
			setNavMessage( '' );
			if ( ! isNew ) {
				state.source = $( this ).val();
				var picked = findSource( state.source );
				if ( picked && picked.pending && ! picked.count && follow.source !== picked.id ) {
					// Its reviews are still on their way: show that and follow along.
					follow.source = picked.id;
					follow.query = picked.query;
					follow.started = picked.pending * 1000;
					showWaiting();
					checkDownload();
				} else if ( picked && picked.pending && ! picked.count ) {
					showWaiting();
				}
			} else {
				showQueryForm();
				$( '#wpgoogle-wiz-query' ).trigger( 'focus' );
			}
		} );
		$root.on( 'click', '[data-find]', showConfirm );
		$root.on( 'click', '[data-get-reviews]', getReviews );
		$root.on( 'click', '[data-change-query]', editQuery );
		$root.on( 'keydown', '#wpgoogle-wiz-query', function ( e ) {
			if ( 13 === e.which ) {
				e.preventDefault();
				showConfirm();
			}
		} );

		$root.on( 'change', 'input[name="wpgoogle-wiz-style"], input[name="wpgoogle-wiz-layout"], input[name="wpgoogle-wiz-perrow"], input[name="wpgoogle-wiz-rows"], input[name="wpgoogle-wiz-badge"], input[name="wpgoogle-wiz-readmore"]', function () {
			queueSave( 250 );
		} );

		$root.on( 'click', '[data-create-page]', createPage );
		$root.on( 'click', '[data-copy-shortcode]', copyShortcode );

		$root.on( 'click', '[data-next]', next );
		$root.on( 'click', '[data-prev]', function () {
			if ( current > 0 ) {
				show( current - 1, true );
			}
		} );
		$root.on( 'click', '[data-goto]', function () {
			var index = steps.indexOf( $( this ).attr( 'data-goto' ) );
			if ( index > -1 && index <= furthest && index !== current ) {
				if ( index > current ) {
					// Moving forward through the stepper follows the same checks as Continue.
					while ( current < index ) {
						var before = current;
						next();
						if ( current === before ) {
							return;
						}
					}
					return;
				}
				show( index, true );
			}
		} );

		if ( state.page ) {
			showPage( state.page );
		}
		// Not named "current": that would hide the step counter from the handlers above.
		var resumeSource = findSource( state.source );
		if ( resumeSource && resumeSource.pending ) {
			follow.source = resumeSource.id;
			follow.query = resumeSource.query;
			follow.started = resumeSource.pending * 1000;
			downloadedSource = resumeSource.id;
			showWaiting();
			checkDownload();
		}
		show( 0, false );
	} );
}( window.jQuery ) );
