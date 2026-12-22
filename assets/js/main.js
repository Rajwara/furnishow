( function () {
	const toggle = document.querySelector( '.nav-toggle' );
	const nav = document.getElementById( 'primary-nav' );

	if ( ! toggle || ! nav ) {
		return;
	}

	const setOpen = ( isOpen ) => {
		nav.classList.toggle( 'is-open', isOpen );
		toggle.setAttribute( 'aria-expanded', String( isOpen ) );
	};

	document.documentElement.classList.add( 'has-nav-toggle' );

	toggle.addEventListener( 'click', () => {
		setOpen( ! nav.classList.contains( 'is-open' ) );
	} );

	document.addEventListener( 'keydown', ( event ) => {
		if ( 'Escape' === event.key && nav.classList.contains( 'is-open' ) ) {
			setOpen( false );
			toggle.focus();
		}
	} );
}() );
