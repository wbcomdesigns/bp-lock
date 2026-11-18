/**
 * Lock-screen login: submit the real form over AJAX so the visitor stays on
 * the page and returns to it. Without JavaScript the same form posts to
 * wp-login.php.
 */
( function () {
	'use strict';

	var config = window.bplockLogin || {};

	function showNotice( form, type, text ) {
		var notice = form.querySelector( '.bplock-notice' );
		if ( ! notice ) {
			return;
		}
		var box = document.createElement( 'div' );
		var icon = document.createElement( 'span' );
		var message = document.createElement( 'p' );

		box.className = 'bp-feedback bp-messages ' + type;
		icon.className = 'bp-icon';
		icon.setAttribute( 'aria-hidden', 'true' );
		message.textContent = text;
		box.appendChild( icon );
		box.appendChild( message );

		notice.textContent = '';
		notice.appendChild( box );
		notice.hidden = false;
	}

	document.addEventListener( 'submit', function ( event ) {
		var form = event.target;
		if ( ! form.classList || ! form.classList.contains( 'bplock-form' ) || ! window.fetch || ! config.ajaxUrl ) {
			return;
		}
		event.preventDefault();

		var button = form.querySelector( '[type="submit"]' );
		var data = new FormData( form );
		data.append( 'action', 'bplock_login' );
		data.append( 'nonce', config.nonce );

		button.disabled = true;
		showNotice( form, 'loading', config.i18n.loggingIn );

		fetch( config.ajaxUrl, { method: 'POST', body: data, credentials: 'same-origin' } )
			.then( function ( response ) {
				return response.json();
			} )
			.then( function ( result ) {
				if ( result && result.success ) {
					showNotice( form, 'success', result.data.message );
					window.location.assign( result.data.redirect );
					return;
				}
				showNotice( form, 'error', ( result && result.data && result.data.message ) || config.i18n.failed );
				button.disabled = false;
			} )
			.catch( function () {
				showNotice( form, 'error', config.i18n.failed );
				button.disabled = false;
			} );
	} );
}() );
