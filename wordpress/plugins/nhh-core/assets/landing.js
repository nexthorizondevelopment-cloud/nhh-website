/**
 * Luxury landing pages: campaign fields, smooth scroll to the form, and GA4 events.
 *
 * - utm_*, gclid and fbclid from the address are kept for the visit (sessionStorage)
 *   and written into the form's hidden fields, also after Gravity Forms redraws the form.
 * - generate_lead is sent once per successful inquiry (the thank-you message carries
 *   data-nhh-lead); guide_download once per guide request (data-nhh-guide, with the county).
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

	// One event per submission: each thank-you message replaces its form once.
	// Inquiry forms send generate_lead; the county guide form sends guide_download.
	function checkThanks() {
		document.querySelectorAll( '.nhh-thanks[data-nhh-lead], .nhh-thanks[data-nhh-guide]' ).forEach( function ( thanks ) {
			if ( thanks.hasAttribute( 'data-nhh-counted' ) ) {
				return;
			}
			thanks.setAttribute( 'data-nhh-counted', '1' );
			if ( thanks.hasAttribute( 'data-nhh-guide' ) ) {
				send( 'guide_download', { county: thanks.getAttribute( 'data-nhh-guide' ) } );
			} else {
				send( 'generate_lead', { form: thanks.getAttribute( 'data-nhh-lead' ) } );
			}
		} );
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
		if ( href === '#inquiry' || href === '#guide' ) {
			// Go straight to the form card (on phones the intro text sits above it).
			var target = document.getElementById( href.slice( 1 ) );
			if ( target && target.querySelector( '.nhh-lp-form-card' ) && ( href === '#inquiry' || window.innerWidth < 782 ) ) {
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
					window.history.replaceState( null, '', href );
				}
			}
		}
	} );
} )();
