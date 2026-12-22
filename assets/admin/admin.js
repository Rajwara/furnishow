/* Repeaters, ordering and media pickers for Furnishow fields. */
( function () {
	let counter = Date.now();

	document.addEventListener( 'click', ( event ) => {
		const button = event.target.closest( '.fsf-add, .fsf-remove, .fsf-move, .fsf-pick, .fsf-clear' );
		if ( ! button ) {
			return;
		}
		event.preventDefault();

		if ( button.matches( '.fsf-add' ) ) {
			const repeater = button.closest( '.fsf-repeater' );
			const template = repeater.querySelector( ':scope > template' );
			const rows = repeater.querySelector( ':scope > .fsf-rows' );
			counter++;
			rows.insertAdjacentHTML( 'beforeend', template.innerHTML.replaceAll( repeater.dataset.token, counter ) );
			rows.lastElementChild.querySelector( 'input:not([type=hidden]), textarea, select' )?.focus();
		} else if ( button.matches( '.fsf-remove' ) ) {
			button.closest( '.fsf-row' ).remove();
		} else if ( button.matches( '.fsf-move' ) ) {
			// The saved order is the order of the inputs in the form.
			const item = button.closest( '.fsf-row, .fsf-section' );
			if ( 'up' === button.dataset.move ) {
				item.previousElementSibling?.before( item );
			} else {
				item.nextElementSibling?.after( item );
			}
			button.focus();
		} else if ( button.matches( '.fsf-pick' ) ) {
			pick( button );
		} else {
			const media = button.closest( '.fsf-media' );
			media.querySelector( 'input' ).value = '';
			media.querySelector( 'img' ).hidden = true;
		}
	} );

	function pick( button ) {
		const media = button.closest( '.fsf-media' );
		const kind = button.dataset.kind;
		const frame = window.wp.media( { library: { type: kind }, multiple: false } );

		frame.on( 'select', () => {
			const file = frame.state().get( 'selection' ).first().toJSON();
			media.querySelector( 'input' ).value = 'image' === kind ? file.id : file.url;

			if ( 'image' === kind ) {
				const image = media.querySelector( 'img' );
				image.src = file.sizes?.medium?.url || file.url;
				image.hidden = false;
			}
		} );
		frame.open();
	}
}() );
