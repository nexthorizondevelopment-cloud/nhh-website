/**
 * Service Areas map.
 *
 * The towns and neighborhoods are plain links in the page (editable in the
 * block editor). Each list item carries data-lat / data-lng; this script
 * places one marker per item on a Leaflet map and keeps the list and the map
 * in step. Without JavaScript the list still works on its own.
 */
( function () {
	'use strict';

	var TILE_URL = 'https://tile.openstreetmap.org/{z}/{x}/{y}.png';
	var ATTRIBUTION = '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors';

	function icon( kind ) {
		var size = kind === 'town' ? 18 : kind === 'office' ? 34 : 13;
		var inner = kind === 'office'
			? '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 3 10.5V21h6.5v-6h5v6H21V10.5z" fill="currentColor"/></svg>'
			: '';
		return L.divIcon( {
			className: 'nhh-map__pin nhh-map__pin--' + kind,
			html: '<span>' + inner + '</span>',
			iconSize: [ size, size ],
			iconAnchor: [ size / 2, size / 2 ],
			popupAnchor: [ 0, -size / 2 ],
			tooltipAnchor: [ size / 2, 0 ]
		} );
	}

	function popupHtml( li ) {
		var links = li.querySelectorAll( 'a' );
		var title = li.getAttribute( 'data-name' ) || ( links[ 0 ] ? links[ 0 ].textContent : '' );
		var note = li.querySelector( '.nhh-map__note' );
		var html = '<strong class="nhh-map__popup-title">' + escapeHtml( title ) + '</strong>';
		if ( note ) {
			html += '<span class="nhh-map__popup-note">' + escapeHtml( note.textContent ) + '</span>';
		}
		for ( var i = 0; i < links.length; i++ ) {
			html += '<a class="nhh-map__popup-link" href="' + links[ i ].getAttribute( 'href' ) + '">' +
				escapeHtml( links[ i ].getAttribute( 'data-cta' ) || ( 'See ' + links[ i ].textContent ) ) + ' &rarr;</a>';
		}
		return html;
	}

	function escapeHtml( s ) {
		return String( s ).replace( /[&<>"']/g, function ( c ) {
			return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ c ];
		} );
	}

	function build( root ) {
		if ( root.getAttribute( 'data-ready' ) ) {
			return;
		}
		root.setAttribute( 'data-ready', '1' );
		var canvas = root.querySelector( '.nhh-map__canvas' );
		var map = L.map( canvas, {
			scrollWheelZoom: false,
			zoomControl: false,
			attributionControl: true
		} );
		L.control.zoom( { position: 'topright' } ).addTo( map );
		L.tileLayer( TILE_URL, { attribution: ATTRIBUTION, maxZoom: 18, className: 'nhh-map__tiles' } ).addTo( map );

		// Let the page scroll past the map until someone clicks into it.
		map.on( 'click focus', function () {
			map.scrollWheelZoom.enable();
		} );
		canvas.addEventListener( 'mouseleave', function () {
			map.scrollWheelZoom.disable();
		} );

		var area = root.getAttribute( 'data-area' );
		if ( area ) {
			try {
				L.polygon( JSON.parse( area ), {
					color: '#1d75a3',
					weight: 1.5,
					dashArray: '6 6',
					fillColor: '#1d75a3',
					fillOpacity: 0.07,
					interactive: false
				} ).addTo( map );
			} catch ( e ) {}
		}

		var labelKind = root.getAttribute( 'data-labels' ) || 'town';
		var items = root.querySelectorAll( '[data-lat][data-lng]' );
		var bounds = [];
		var entries = [];
		for ( var i = 0; i < items.length; i++ ) {
			( function ( li ) {
				var lat = parseFloat( li.getAttribute( 'data-lat' ) );
				var lng = parseFloat( li.getAttribute( 'data-lng' ) );
				if ( isNaN( lat ) || isNaN( lng ) ) {
					return;
				}
				var kind = li.getAttribute( 'data-kind' ) || 'town';
				var name = li.getAttribute( 'data-name' ) || li.textContent.trim();
				var marker = L.marker( [ lat, lng ], {
					icon: icon( kind ),
					title: name,
					alt: name,
					keyboard: true,
					riseOnHover: true,
					zIndexOffset: kind === 'office' ? 1000 : kind === 'town' ? 500 : 0
				} ).addTo( map );
				marker.bindPopup( popupHtml( li ), { closeButton: true, maxWidth: 260, className: 'nhh-map__popup' } );
				if ( labelKind === kind ) {
					var left = li.getAttribute( 'data-label' ) === 'left';
					marker.bindTooltip( name, { permanent: true, direction: left ? 'left' : 'right', className: 'nhh-map__label', offset: left ? [ -14, 0 ] : [ 4, 0 ] } );
				}
				bounds.push( [ lat, lng ] );
				entries.push( { li: li, marker: marker, kind: kind } );

				function on() {
					li.classList.add( 'is-active' );
					var el = marker.getElement();
					if ( el ) {
						el.classList.add( 'is-active' );
					}
				}
				function off() {
					li.classList.remove( 'is-active' );
					var el = marker.getElement();
					if ( el ) {
						el.classList.remove( 'is-active' );
					}
				}
				li.addEventListener( 'mouseenter', on );
				li.addEventListener( 'mouseleave', off );
				li.addEventListener( 'focusin', on );
				li.addEventListener( 'focusout', off );
				marker.on( 'mouseover', on );
				marker.on( 'mouseout', off );
				marker.on( 'popupopen', function () {
					li.scrollIntoView && li.closest( '.nhh-map__panel' ) && li.closest( '.nhh-map__panel' ).scrollHeight > li.closest( '.nhh-map__panel' ).clientHeight && li.scrollIntoView( { block: 'nearest' } );
				} );

				var pinBtn = li.querySelector( '.nhh-map__locate' );
				if ( pinBtn ) {
					pinBtn.addEventListener( 'click', function () {
						map.flyTo( [ lat, lng ], Math.max( map.getZoom(), 12 ), { duration: 0.6 } );
						marker.openPopup();
					} );
				}
			} )( items[ i ] );
		}

		function fit() {
			if ( bounds.length ) {
				map.fitBounds( bounds, { padding: [ 36, 36 ] } );
			}
		}
		fit();

		// Filters: All / Towns / Neighborhoods.
		var filters = root.querySelectorAll( '[data-filter]' );
		for ( var f = 0; f < filters.length; f++ ) {
			filters[ f ].addEventListener( 'click', function () {
				var want = this.getAttribute( 'data-filter' );
				for ( var k = 0; k < filters.length; k++ ) {
					filters[ k ].setAttribute( 'aria-pressed', filters[ k ] === this ? 'true' : 'false' );
				}
				for ( var j = 0; j < entries.length; j++ ) {
					var e = entries[ j ];
					var show = want === 'all' || e.kind === want || e.kind === 'office';
					if ( show ) {
						e.marker.addTo( map );
					} else {
						map.removeLayer( e.marker );
					}
				}
				var groups = root.querySelectorAll( '[data-group]' );
				for ( var g = 0; g < groups.length; g++ ) {
					groups[ g ].hidden = ! ( want === 'all' || groups[ g ].getAttribute( 'data-group' ) === want );
				}
			} );
		}
		var bar = root.querySelector( '.nhh-map__filters' );
		if ( bar ) {
			bar.hidden = false;
		}

		var reset = root.querySelector( '.nhh-map__reset' );
		if ( reset ) {
			reset.hidden = false;
			reset.addEventListener( 'click', function () {
				map.closePopup();
				fit();
			} );
		}

		window.addEventListener( 'resize', function () {
			map.invalidateSize();
		} );
	}

	function init() {
		if ( typeof L === 'undefined' ) {
			return;
		}
		var maps = document.querySelectorAll( '.nhh-map' );
		for ( var i = 0; i < maps.length; i++ ) {
			( function ( root ) {
				if ( 'IntersectionObserver' in window ) {
					var io = new IntersectionObserver( function ( list ) {
						if ( list[ 0 ].isIntersecting ) {
							io.disconnect();
							build( root );
						}
					}, { rootMargin: '300px' } );
					io.observe( root );
				} else {
					build( root );
				}
			} )( maps[ i ] );
		}
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
}() );
