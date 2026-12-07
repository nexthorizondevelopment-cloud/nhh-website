/**
 * Video tour facade: the page shows the plan's own photo with a play button and
 * loads YouTube's privacy-enhanced player only after the visitor presses play.
 * Without JavaScript the button is a link to the video on YouTube.
 */
( function () {
	document.querySelectorAll( '[data-nhh-youtube]' ).forEach( function ( box ) {
		const link = box.querySelector( '.nhh-video__play' );
		if ( ! link ) {
			return;
		}
		link.addEventListener( 'click', function ( event ) {
			event.preventDefault();
			const frame = document.createElement( 'iframe' );
			frame.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent( box.dataset.nhhYoutube ) + '?autoplay=1&rel=0&modestbranding=1';
			frame.title = box.dataset.nhhTitle || 'Video tour';
			frame.allow = 'accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture';
			frame.allowFullscreen = true;
			box.innerHTML = '';
			box.appendChild( frame );
			box.classList.add( 'is-playing' );
			frame.focus();
		} );
	} );
} )();
