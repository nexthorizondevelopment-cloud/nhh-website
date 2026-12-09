/**
 * Luxury landing pages: campaign fields, smooth scroll to the form, and GA4 events.
 *
 * - utm_*, gclid and fbclid from the address are kept for the visit (sessionStorage)
 *   and written into the form's hidden fields, also after Gravity Forms redraws the form.
 * - generate_lead is sent once per successful submission (the thank-you message carries
 *   data-nhh-lead, and the event is only sent the first time it appears).
 * - phone_call_click is sent for every tap on a tel: link.
 * Both events carry landing_page (custom or renovation). Nothing is sent if GA4 is absent.
 */
( function () {
	'use strict';

	var cfg = window.nhhLanding || {};
	var page = cfg.page || '';
	var KEYS = [ 'utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'fbclid' ];
	var store = {};

	function send( name, params ) {
		params = params || {};
		params.landing_page = page;
		if ( typeof window.gtag === 'function' ) {
			window.gtag( 'event', name, params );
		} else if ( Array.isArray( window.dataLayer ) ) {
			window.dataLayer.push( Object.assign( { event: name }, params ) );
		}
	}

	// Campaign parameters: from the address, else from earlier in this visit.
	try {
		var saved = JSON.parse( window.sessionStorage.getItem( 'nhhCampaign' ) || '{}' );
		var q = new URLSearchParams( window.location.search );
		KEYS.forEach( function ( k ) {
			var v = q.get( k );
			store[ k ] = v ? v.slice( 0, 200 ) : ( saved[ k ] || '' );
		} );
		window.sessionStorage.setItem( 'nhhCampaign', JSON.stringify( store ) );
	} catch ( e ) {
		KEYS.forEach( function ( k ) {
			store[ k ] = store[ k ] || '';
		} );
	}

	function fillCampaign() {
		KEYS.forEach( function ( k ) {
			document.querySelectorAll( '.nhh-track-' + k + ' input' ).forEach( function ( input ) {
				if ( store[ k ] && ! input.value ) {
					input.value = store[ k ];
				}
			} );
		} );
	}

	// One generate_lead per submission: the thank-you message replaces the form once.
	var sent = false;
	function checkThanks() {
		var thanks = document.querySelector( '.nhh-thanks[data-nhh-lead]' );
		if ( thanks && ! sent && ! thanks.hasAttribute( 'data-nhh-counted' ) ) {
			sent = true;
			thanks.setAttribute( 'data-nhh-counted', '1' );
			send( 'generate_lead', { form: thanks.getAttribute( 'data-nhh-lead' ) } );
		}
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		fillCampaign();
		checkThanks();
	} );
	// Gravity Forms redraws the form (validation errors, conditional fields) and shows the thank-you.
	if ( window.jQuery ) {
		window.jQuery( document ).on( 'gform_post_render', fillCampaign );
		window.jQuery( document ).on( 'gform_confirmation_loaded', checkThanks );
	}

	// Phone taps, and smooth scrolling to the form.
	document.addEventListener( 'click', function ( e ) {
		var a = e.target.closest ? e.target.closest( 'a' ) : null;
		if ( ! a ) {
			return;
		}
		var href = a.getAttribute( 'href' ) || '';
		if ( href.indexOf( 'tel:' ) === 0 ) {
			send( 'phone_call_click', { link_location: a.closest( '.nhh-lp-sticky' ) ? 'sticky_bar' : ( a.closest( 'header' ) ? 'header' : 'page' ) } );
			return;
		}
		if ( href === '#inquiry' ) {
			// On phones the form sits below the intro text: go straight to the form.
			var target = document.getElementById( 'inquiry' );
			if ( target && window.innerWidth < 782 && target.querySelector( '.nhh-lp-form-card' ) ) {
				target = target.querySelector( '.nhh-lp-form-card' );
			}
			if ( target ) {
				e.preventDefault();
				var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
				target.scrollIntoView( { behavior: reduce ? 'auto' : 'smooth', block: 'start' } );
				var first = target.querySelector( 'input:not([type=hidden]), select, textarea' );
				if ( first ) {
					window.setTimeout( function () {
						first.focus( { preventScroll: true } );
					}, reduce ? 0 : 600 );
				}
				if ( window.history && window.history.replaceState ) {
					window.history.replaceState( null, '', '#inquiry' );
				}
			}
		}
	} );
} )();
