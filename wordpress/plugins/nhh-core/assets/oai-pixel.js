/**
 * OpenAI Ads Pixel: lead conversions (0.6.80).
 *
 * Sends one lead_created event per successful lead form submission: the main inquiry form,
 * the land review form and the two luxury landing forms (IDs come from nhhOai.leadForms).
 * Works for AJAX forms (gform_confirmation_loaded) and for forms that reload the page with
 * the thank-you message. The Pixel itself is set up in <head> by ai-visibility.php.
 * Nothing is sent if the Pixel is missing.
 */
( function () {
	'use strict';

	var cfg = window.nhhOai || {};
	var leadForms = ( cfg.leadForms || [] ).map( Number );
	var sent = {};

	function measure( formId ) {
		if ( typeof window.oaiq !== 'function' || sent[ formId ] ) {
			return;
		}
		sent[ formId ] = true;
		var id = 'lead-' + formId + '-' + Date.now() + '-' + Math.random().toString( 36 ).slice( 2, 10 );
		window.oaiq( 'measure', 'lead_created', { type: 'customer_action' }, { event_id: id } );
	}

	// Page reloaded with the thank-you message (non-AJAX forms).
	function checkPage() {
		leadForms.forEach( function ( formId ) {
			if ( document.getElementById( 'gform_confirmation_wrapper_' + formId ) || document.getElementById( 'gform_confirmation_message_' + formId ) ) {
				measure( formId );
			}
		} );
	}

	function bindAjax() {
		// AJAX forms. jQuery may load after this script, so bind once the page is parsed.
		if ( window.jQuery ) {
			window.jQuery( document ).on( 'gform_confirmation_loaded', function ( e, formId ) {
				if ( leadForms.indexOf( Number( formId ) ) !== -1 ) {
					measure( Number( formId ) );
				}
			} );
		}
	}

	function start() {
		checkPage();
		bindAjax();
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', start );
	} else {
		start();
	}
} )();
