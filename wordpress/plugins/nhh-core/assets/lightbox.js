/**
 * Full-screen photo viewer, one per gallery (photos, floor plans).
 * Native <dialog>: Escape closes, arrow keys move, focus returns to the photo opened.
 */
( function () {
	if ( typeof HTMLDialogElement === 'undefined' ) {
		return;
	}
	document.querySelectorAll( '[data-nhh-gallery]' ).forEach( setup );
} )();

function setup( gallery ) {
	const items = Array.from( gallery.querySelectorAll( '.nhh-gallery__open' ) );
	if ( ! items.length ) {
		return;
	}

	const dialog = document.createElement( 'dialog' );
	dialog.className = 'nhh-lightbox';
	dialog.setAttribute( 'aria-label', 'Photo viewer' );
	dialog.innerHTML =
		'<figure class="nhh-lightbox__figure"><img class="nhh-lightbox__img" alt=""><figcaption class="nhh-lightbox__caption"></figcaption></figure>' +
		'<p class="nhh-lightbox__count" aria-live="polite"></p>' +
		'<button type="button" class="nhh-lightbox__btn nhh-lightbox__prev" aria-label="Previous photo">&#8592;</button>' +
		'<button type="button" class="nhh-lightbox__btn nhh-lightbox__next" aria-label="Next photo">&#8594;</button>' +
		'<button type="button" class="nhh-lightbox__btn nhh-lightbox__close" aria-label="Close">&#215;</button>';
	document.body.appendChild( dialog );

	const img = dialog.querySelector( '.nhh-lightbox__img' );
	const caption = dialog.querySelector( '.nhh-lightbox__caption' );
	const count = dialog.querySelector( '.nhh-lightbox__count' );
	let current = 0;
	let opener = null;

	function show( index ) {
		current = ( index + items.length ) % items.length;
		const item = items[ current ];
		img.src = item.dataset.nhhFull;
		img.alt = item.dataset.nhhAlt || '';
		caption.textContent = item.dataset.nhhCaption || '';
		count.textContent = current + 1 + ' / ' + items.length;
	}

	function open( index, from ) {
		opener = from || null;
		show( index );
		dialog.showModal();
		document.documentElement.classList.add( 'nhh-no-scroll' );
	}

	dialog.addEventListener( 'close', function () {
		document.documentElement.classList.remove( 'nhh-no-scroll' );
		if ( opener ) {
			opener.focus();
		}
	} );

	items.forEach( function ( button, index ) {
		button.addEventListener( 'click', function () {
			open( index, button );
		} );
	} );

	const all = gallery.querySelector( '[data-nhh-open-all]' );
	if ( all ) {
		all.addEventListener( 'click', function () {
			open( 0, all );
		} );
	}

	dialog.querySelector( '.nhh-lightbox__prev' ).addEventListener( 'click', function () {
		show( current - 1 );
	} );
	dialog.querySelector( '.nhh-lightbox__next' ).addEventListener( 'click', function () {
		show( current + 1 );
	} );
	dialog.querySelector( '.nhh-lightbox__close' ).addEventListener( 'click', function () {
		dialog.close();
	} );
	dialog.addEventListener( 'keydown', function ( event ) {
		if ( event.key === 'ArrowLeft' ) {
			show( current - 1 );
		} else if ( event.key === 'ArrowRight' ) {
			show( current + 1 );
		}
	} );
	dialog.addEventListener( 'click', function ( event ) {
		if ( event.target === dialog ) {
			dialog.close();
		}
	} );
}
