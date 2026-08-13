/**
 * Private Community (bp-lock): card-panel admin JS.
 *
 * Provides toast + confirm helpers (no native alert()/confirm() — skill
 * Part 6 rules 10 + 12) and all admin behaviour previously living in
 * inline <script> blocks: whitelist show/hide, reset/clear (via confirm
 * modal), add-all-pages AJAX, remove-duplicates, protection-rules radio
 * toggle, FAQ accordion, and the unsaved-changes guard.
 *
 * @since 2.3.0
 */
( function ( $ ) {
	'use strict';

	var cfg  = window.bplockAdmin || {};
	var i18n = cfg.i18n || {};

	/* ─── Toast ─────────────────────────────────────────────── */

	function getToastHost() {
		var host = document.querySelector( '.bplock-toast-host' );
		if ( ! host ) {
			host = document.createElement( 'div' );
			host.className = 'bplock-toast-host';
			document.body.appendChild( host );
		}
		return host;
	}

	function toast( message, tone ) {
		tone = tone || 'info';
		var host = getToastHost();
		var el   = document.createElement( 'div' );
		el.className   = 'bplock-toast bplock-toast--' + tone;
		el.setAttribute( 'role', 'status' );
		el.textContent = String( message );
		host.appendChild( el );

		requestAnimationFrame( function () {
			el.classList.add( 'bplock-toast--visible' );
		} );

		window.setTimeout( function () {
			el.classList.remove( 'bplock-toast--visible' );
			window.setTimeout( function () {
				if ( el.parentNode ) {
					el.parentNode.removeChild( el );
				}
			}, 250 );
		}, 3600 );
	}

	window.bplockToast = toast;

	/* ─── Confirm modal (returns a Promise) ──────────────────── */

	function confirmModal( opts ) {
		opts = opts || {};
		return new Promise( function ( resolve ) {
			var backdrop = document.createElement( 'div' );
			backdrop.className = 'bplock-confirm-backdrop';

			var card = document.createElement( 'div' );
			card.className = 'bplock-confirm';
			card.setAttribute( 'role', 'dialog' );
			card.setAttribute( 'aria-modal', 'true' );

			if ( opts.title ) {
				var title = document.createElement( 'h2' );
				title.className = 'bplock-confirm__title';
				title.textContent = opts.title;
				card.appendChild( title );
			}

			if ( opts.message ) {
				var desc = document.createElement( 'p' );
				desc.className = 'bplock-confirm__desc';
				desc.textContent = opts.message;
				card.appendChild( desc );
			}

			var actions = document.createElement( 'div' );
			actions.className = 'bplock-confirm__actions';

			var cancelBtn = document.createElement( 'button' );
			cancelBtn.type = 'button';
			cancelBtn.className = 'bplock-btn bplock-btn-secondary';
			cancelBtn.textContent = opts.cancelLabel || i18n.confirmCancel || 'Cancel';

			var confirmBtn = document.createElement( 'button' );
			confirmBtn.type = 'button';
			confirmBtn.className = 'bplock-btn ' + ( 'danger' === opts.tone ? 'bplock-btn-danger' : 'bplock-btn-primary' );
			confirmBtn.textContent = opts.confirmLabel || i18n.confirmContinue || 'Continue';

			actions.appendChild( cancelBtn );
			actions.appendChild( confirmBtn );
			card.appendChild( actions );
			backdrop.appendChild( card );
			document.body.appendChild( backdrop );

			function cleanup( result ) {
				document.removeEventListener( 'keydown', onKey );
				if ( backdrop.parentNode ) {
					backdrop.parentNode.removeChild( backdrop );
				}
				resolve( result );
			}

			function onKey( e ) {
				if ( 'Escape' === e.key ) { cleanup( false ); }
				if ( 'Enter' === e.key ) { cleanup( true ); }
			}

			cancelBtn.addEventListener( 'click', function () { cleanup( false ); } );
			confirmBtn.addEventListener( 'click', function () { cleanup( true ); } );
			backdrop.addEventListener( 'click', function ( e ) {
				if ( e.target === backdrop ) { cleanup( false ); }
			} );
			document.addEventListener( 'keydown', onKey );
			confirmBtn.focus();
		} );
	}

	window.bplockConfirm = confirmModal;

	/* ─── Whitelist helpers (Full Protection tab) ────────────── */

	var defaultWhitelist = cfg.defaultWhitelist || '';

	function format( tpl, value ) {
		return String( tpl || '' ).replace( '%d', value );
	}

	$( function () {

		/* Show/hide the whitelist card based on the complete-site toggle. */
		$( document ).on( 'change', '#bplock-complete-site', function () {
			var $section = $( '#bplock-whitelist-section' );
			if ( $( this ).is( ':checked' ) ) {
				$section.slideDown();
				var $ta = $( '#bplock-whitelist-urls' );
				if ( $ta.length && '' === $ta.val().trim() ) {
					$ta.val( defaultWhitelist );
				}
			} else {
				$section.slideUp();
			}
		} );

		/* Reset to defaults (confirm modal — no native confirm). */
		$( document ).on( 'click', '#bplock-reset-whitelist', function ( e ) {
			e.preventDefault();
			confirmModal( {
				message: i18n.resetWhitelist,
				tone: 'primary'
			} ).then( function ( ok ) {
				if ( ok ) {
					$( '#bplock-whitelist-urls' ).val( defaultWhitelist ).trigger( 'change' );
				}
			} );
		} );

		/* Clear all (confirm modal — destructive). */
		$( document ).on( 'click', '#bplock-clear-whitelist', function ( e ) {
			e.preventDefault();
			confirmModal( {
				message: i18n.clearWhitelist,
				tone: 'danger'
			} ).then( function ( ok ) {
				if ( ok ) {
					$( '#bplock-whitelist-urls' ).val( '' ).trigger( 'change' );
				}
			} );
		} );

		/* Add all current pages (AJAX, with duplicate prevention). */
		$( document ).on( 'click', '#bplock-add-current-pages', function ( e ) {
			e.preventDefault();
			var $button     = $( this );
			var originalHtml = $button.html();
			$button.text( i18n.loadingPages || 'Loading…' ).prop( 'disabled', true );

			$.post( cfg.ajaxUrl, {
				action: 'bplock_get_all_pages',
				nonce: cfg.nonce
			}, function ( response ) {
				// Since 2.4.0 the handler returns { urls, truncated, limit }.
				// Older builds returned a bare array, so accept both shapes.
				var payload = ( response && response.data ) || null;
				var urls    = payload && payload.urls ? payload.urls : payload;

				if ( response && response.success && $.isArray( urls ) ) {
					var $ta        = $( '#bplock-whitelist-urls' );
					var currentVal = $ta.val();
					var existing   = [];
					var lines      = currentVal.split( '\n' );
					var i, line;
					for ( i = 0; i < lines.length; i++ ) {
						line = lines[ i ].trim();
						if ( line && 0 !== line.indexOf( '#' ) ) {
							existing.push( line );
						}
					}
					var newUrls = [];
					for ( i = 0; i < urls.length; i++ ) {
						var pageUrl = urls[ i ];
						var found   = false;
						for ( var k = 0; k < existing.length; k++ ) {
							// Exact comparison only. A substring test treated
							// "/secret-area/" as already present whenever
							// "/secret-area/payroll/" was in the list.
							if ( existing[ k ] === pageUrl ) {
								found = true;
								break;
							}
						}
						if ( ! found ) { newUrls.push( pageUrl ); }
					}
					if ( newUrls.length > 0 ) {
						$ta.val( currentVal + '\n\n# Pages added (' + newUrls.length + ' new)\n' + newUrls.join( '\n' ) ).trigger( 'change' );
						toast( format( i18n.pagesAdded, newUrls.length ), 'success' );
					} else {
						toast( i18n.allPagesAdded, 'info' );
					}
					if ( payload && payload.truncated ) {
						toast( format( i18n.pagesTruncated, payload.limit ), 'info' );
					}
				} else {
					toast( i18n.errorLoading, 'error' );
				}
				$button.html( originalHtml ).prop( 'disabled', false );
			} ).fail( function () {
				toast( i18n.connectionError, 'error' );
				$button.html( originalHtml ).prop( 'disabled', false );
			} );
		} );

		/* Remove duplicate URLs. */
		$( document ).on( 'click', '#bplock-remove-duplicates', function ( e ) {
			e.preventDefault();
			var $ta   = $( '#bplock-whitelist-urls' );
			var lines = $ta.val().split( '\n' );
			var out   = [];
			var seen  = {};
			var dupes = 0;
			for ( var i = 0; i < lines.length; i++ ) {
				var raw  = lines[ i ];
				var line = raw.trim();
				if ( '' === line || 0 === line.indexOf( '#' ) ) {
					out.push( raw );
					continue;
				}
				if ( ! seen[ line ] ) {
					seen[ line ] = true;
					out.push( raw );
				} else {
					dupes++;
				}
			}
			if ( dupes > 0 ) {
				$ta.val( out.join( '\n' ) ).trigger( 'change' );
				toast( format( i18n.duplicatesGone, dupes ), 'success' );
			} else {
				toast( i18n.noDuplicates, 'info' );
			}
		} );

		/* ─── Protection Rules: show the control for the chosen method. */
		function updateProtectionRulesUI() {
			var selected = $( '.lr-form:checked' ).data( 'id' );
			if ( 'custom_form' === selected ) {
				$( '.custom_form' ).show();
				$( '#wp-bplock-locked-content-wrap-view' ).hide();
				$( '#logout_redirect_page' ).hide();
			} else if ( 'page_redirect' === selected ) {
				$( '#logout_redirect_page' ).show();
				$( '.custom_form' ).hide();
				$( '#wp-bplock-locked-content-wrap-view' ).hide();
			} else {
				$( '#wp-bplock-locked-content-wrap-view' ).show();
				$( '.custom_form' ).hide();
				$( '#logout_redirect_page' ).hide();
			}
		}
		if ( $( '.lr-form' ).length ) {
			updateProtectionRulesUI();
			$( document ).on( 'change', '.lr-form', updateProtectionRulesUI );
		}

		/* ─── FAQ accordion. */
		$( document ).on( 'click', '.bplock-faq__q', function () {
			var $btn   = $( this );
			var $panel = $( '#' + $btn.attr( 'aria-controls' ) );
			var open   = 'true' === $btn.attr( 'aria-expanded' );
			$btn.attr( 'aria-expanded', open ? 'false' : 'true' );
			$btn.toggleClass( 'bplock-faq__q--open', ! open );
			$panel.prop( 'hidden', open );
		} );

		/* ─── Unsaved-changes guard on the settings form. */
		var formChanged = false;
		$( document ).on( 'change input', '#bplock-settings-form :input', function () {
			formChanged = true;
		} );
		$( document ).on( 'submit', '#bplock-settings-form', function () {
			formChanged = false;
		} );
		$( window ).on( 'beforeunload', function ( e ) {
			if ( formChanged ) {
				e.returnValue = i18n.unsavedLeave;
				return i18n.unsavedLeave;
			}
		} );
	} );

} )( jQuery );
