/**
 * Shop page: filters, sorting, saved products and quick view.
 */
( () => {
	const shop = document.querySelector( '[data-shop]' );
	if ( ! shop ) {
		return;
	}

	const text = window.furnishowShop;
	const $ = ( selector, root = shop ) => root.querySelector( selector );
	const all = ( selector, root = shop ) => [ ...root.querySelectorAll( selector ) ];
	const grid = $( '.sa-grid' );
	const items = all( '.pcard' ).map( ( card, index ) => ( { card, index, ...JSON.parse( card.dataset.product ) } ) );
	const names = new Map( all( '[data-cat][value]' ).map( ( input ) => [ input.value, input.nextElementSibling.textContent ] ) );
	all( '.sa-cat[data-cat]' ).forEach( ( link ) => names.set( link.dataset.cat, $( 'b', link ).textContent ) );
	const flagNames = new Map( all( '.sa-flags [data-flag]' ).map( ( button ) => [ button.dataset.flag, $( 'span', button ).textContent ] ) );

	/* Saved products, kept in this browser */

	const storageKey = 'furnishowSaved';
	let saved = new Set();
	try {
		saved = new Set( JSON.parse( localStorage.getItem( storageKey ) ) || [] );
	} catch {
		// Storage is blocked or holds something else: start empty.
	}
	const hasHearts = !! $( '[data-heart]' );

	/* State */

	const search = $( '[data-search]' );
	const [ minRange, maxRange ] = all( '.sa-range input' );
	const [ minInput, maxInput ] = all( '.sa-price-vals input' );
	const floor = minRange ? Number( minRange.min ) : 0;
	const ceil = minRange ? Number( minRange.max ) : Infinity;
	const state = { query: '', cats: new Set(), flags: new Set(), attrs: {}, min: floor, max: ceil, sort: 'featured' };

	const toggle = ( set, value ) => ( set.has( value ) ? set.delete( value ) : set.add( value ) );
	const hasFlag = ( item, flag ) => ( 'saved' === flag ? saved.has( item.id ) : item[ flag ] );
	const hasAttr = ( item, label, value ) => ( item.attrs[ label ] || [] ).includes( value );
	const money = ( amount ) => text.price.replace( /\d+/, amount.toLocaleString( 'en-US' ) );
	const amount = ( count ) => ( 1 === count ? text.one : text.many.replace( '%s', count ) );

	// "skip" leaves one filter out, so that the numbers next to its options stay useful.
	const matches = ( item, skip = '' ) => {
		const query = state.query.trim().toLowerCase();
		const words = [ item.name, item.category, ...Object.values( item.attrs ).flat() ].join( ' ' ).toLowerCase();
		return (
			( ! query || words.includes( query ) ) &&
			( 'cats' === skip || ! state.cats.size || item.cats.some( ( cat ) => state.cats.has( cat ) ) ) &&
			( 'flags' === skip || [ ...state.flags ].every( ( flag ) => hasFlag( item, flag ) ) ) &&
			item.price >= state.min && item.price <= state.max &&
			Object.entries( state.attrs ).every( ( [ label, values ] ) => skip === label || ! values.size || [ ...values ].some( ( value ) => hasAttr( item, label, value ) ) )
		);
	};
	const count = ( skip, test ) => items.filter( ( item ) => matches( item, skip ) && test( item ) ).length;

	const sorts = {
		featured: ( a, b ) => a.index - b.index,
		new: ( a, b ) => b.new - a.new || a.index - b.index,
		low: ( a, b ) => a.price - b.price,
		high: ( a, b ) => b.price - a.price,
		az: ( a, b ) => a.name.localeCompare( b.name ),
	};

	const clear = () => {
		state.query = '';
		state.cats.clear();
		state.flags.clear();
		state.attrs = {};
		state.min = floor;
		state.max = ceil;
	};

	const groupValues = ( input ) => all( '[data-cat]', input.closest( '.sa-group' ) ).map( ( child ) => child.value );

	/* Draw everything from the state */

	const drawChips = () => {
		const list = [];
		const add = ( label, remove ) => list.push( { label, remove } );
		state.cats.forEach( ( cat ) => add( names.get( cat ) || cat, () => state.cats.delete( cat ) ) );
		Object.values( state.attrs ).forEach( ( values ) => values.forEach( ( value ) => add( value, () => values.delete( value ) ) ) );
		state.flags.forEach( ( flag ) => add( flagNames.get( flag ), () => state.flags.delete( flag ) ) );
		if ( state.min > floor || state.max < ceil ) {
			add( `${ money( state.min ) } – ${ money( state.max ) }`, () => {
				state.min = floor;
				state.max = ceil;
			} );
		}
		if ( state.query.trim() ) {
			add( `“${ state.query.trim() }”`, () => {
				state.query = '';
			} );
		}

		const box = $( '[data-chips]' );
		box.replaceChildren(
			...list.map( ( chip ) => {
				const button = document.createElement( 'button' );
				button.type = 'button';
				button.textContent = chip.label;
				button.addEventListener( 'click', () => {
					chip.remove();
					draw();
				} );
				return button;
			} )
		);
		if ( list.length ) {
			const button = $( '.sa-clear' ).cloneNode( true );
			button.className = 'sa-active-clear';
			button.hidden = false;
			box.append( button );
		}
		box.hidden = ! list.length;
		$( '.sa-clear' ).hidden = ! list.length;
		$( '[data-filter-label]' ).textContent = text.filters + ( list.length ? ` (${ list.length })` : '' );
	};

	const press = ( button, isOn ) => {
		if ( button.matches( 'a' ) ) {
			button.classList.toggle( 'on', isOn );
			button.toggleAttribute( 'aria-current', isOn );
		} else {
			button.setAttribute( 'aria-pressed', String( isOn ) );
		}
	};

	function draw() {
		const shown = new Set( items.filter( ( item ) => matches( item ) ) );
		grid.append( ...[ ...items ].sort( sorts[ state.sort ] ).map( ( item ) => item.card ) );
		items.forEach( ( item ) => {
			item.card.hidden = ! shown.has( item );
			const heart = $( '[data-heart]', item.card );
			if ( heart ) {
				press( heart, saved.has( item.id ) );
			}
		} );
		$( '[data-total]' ).textContent = amount( shown.size );
		$( '.sa-show' ).textContent = text.show.replace( '%s', amount( shown.size ) );
		$( '[data-empty]' ).hidden = shown.size > 0;

		// Categories.
		all( 'input[data-cat]' ).forEach( ( input ) => {
			input.checked = state.cats.has( input.value );
			$( 'small', input.parentElement ).textContent = count( 'cats', ( item ) => item.cats.includes( input.value ) );
		} );
		all( '[data-group]' ).forEach( ( input ) => {
			const values = groupValues( input );
			const on = values.filter( ( value ) => state.cats.has( value ) ).length;
			input.checked = on === values.length;
			input.indeterminate = on > 0 && on < values.length;
			$( 'small', input.parentElement ).textContent = count( 'cats', ( item ) => item.cats.some( ( cat ) => values.includes( cat ) ) );
		} );
		all( '.sa-cat[data-cat]' ).forEach( ( link ) => press( link, state.cats.has( link.dataset.cat ) ) );
		all( '[data-all]' ).forEach( ( link ) => press( link, ! state.cats.size && ! state.flags.size ) );

		// Highlights.
		all( '[data-flag]' ).forEach( ( button ) => {
			const flag = button.dataset.flag;
			press( button, state.flags.has( flag ) );
			if ( button.matches( 'button' ) ) {
				$( 'small', button ).textContent = count( 'flags', ( item ) => hasFlag( item, flag ) );
			}
			if ( 'saved' === flag ) {
				button.hidden = ! hasHearts || ( ! saved.size && ! state.flags.has( flag ) );
			}
		} );
		const flagButtons = all( '.sa-flags button' );
		flagButtons[ 0 ].closest( '.sa-sec' ).hidden = flagButtons.every( ( button ) => button.hidden );

		// Attributes such as size and colour.
		all( '[data-attr]' ).forEach( ( button ) => {
			const label = button.dataset.attr;
			const isOn = !! state.attrs[ label ]?.has( button.value );
			const number = count( label, ( item ) => hasAttr( item, label, button.value ) );
			press( button, isOn );
			button.disabled = ! number && ! isOn;
			if ( $( 'small', button ) ) {
				$( 'small', button ).textContent = number;
			}
		} );

		// Price.
		if ( minRange ) {
			minRange.value = minInput.value = state.min;
			maxRange.value = maxInput.value = state.max;
			const position = ( value ) => `${ ( ( value - floor ) / ( ceil - floor ) ) * 100 }%`;
			minRange.parentElement.style.setProperty( '--a', position( state.min ) );
			minRange.parentElement.style.setProperty( '--b', position( state.max ) );
			all( '[data-from]' ).forEach( ( button ) => press( button, Number( button.dataset.from ) === state.min && Number( button.dataset.to ) === state.max ) );
		}

		if ( search.value !== state.query ) {
			search.value = state.query;
		}

		all( '[data-count]' ).forEach( ( badge ) => {
			const key = badge.dataset.count;
			const number = 'price' === key ? Number( state.min > floor || state.max < ceil ) : ( state[ key ] || state.attrs[ key ] )?.size || 0;
			badge.textContent = number;
			badge.hidden = ! number;
		} );
		drawChips();

		// Keep the main filters in the address, so that "back" and shared links show the same list.
		const url = new URL( location.href );
		const params = { category: [ ...state.cats ].join(), filter: [ ...state.flags ].join(), q: state.query.trim() };
		Object.entries( params ).forEach( ( [ key, value ] ) => ( value ? url.searchParams.set( key, value ) : url.searchParams.delete( key ) ) );
		history.replaceState( history.state, '', url );
	}

	/* Events */

	const drawer = $( '.sa-side' );
	const setDrawer = ( isOpen ) => {
		drawer.classList.toggle( 'open', isOpen );
		document.body.classList.toggle( 'sa-lock', isOpen );
		$( '.sa-scrim' ).hidden = ! isOpen;
		$( isOpen ? '.sa-close' : '.sa-filter-btn' ).focus();
	};
	document.addEventListener( 'keydown', ( event ) => {
		if ( 'Escape' === event.key && drawer.classList.contains( 'open' ) ) {
			setDrawer( false );
		}
	} );

	shop.addEventListener( 'click', ( event ) => {
		const target = event.target.closest( 'button, a.sa-cat' );
		if ( ! target || ( target.matches( 'a' ) && ( event.ctrlKey || event.metaKey || event.shiftKey ) ) ) {
			return;
		}
		const data = target.dataset;

		if ( data.drawer ) {
			setDrawer( 'open' === data.drawer );
			return;
		}
		if ( target.closest( '.sa-density' ) ) {
			grid.style.setProperty( '--cols', target.value );
			all( '.sa-density button' ).forEach( ( button ) => press( button, button === target ) );
			return;
		}
		if ( 'clear' in data ) {
			clear();
		} else if ( 'all' in data ) {
			state.cats.clear();
			state.flags.clear();
		} else if ( data.flag ) {
			toggle( state.flags, data.flag );
		} else if ( data.cat ) {
			toggle( state.cats, data.cat );
		} else if ( data.from ) {
			const isOn = 'true' === target.getAttribute( 'aria-pressed' );
			state.min = isOn ? floor : Number( data.from );
			state.max = isOn ? ceil : Number( data.to );
		} else if ( data.attr ) {
			state.attrs[ data.attr ] ??= new Set();
			toggle( state.attrs[ data.attr ], target.value );
		} else if ( 'heart' in data ) {
			toggle( saved, items.find( ( item ) => item.card.contains( target ) ).id );
			try {
				localStorage.setItem( storageKey, JSON.stringify( [ ...saved ] ) );
			} catch {
				// Storage is blocked: the heart works until the page closes.
			}
		} else {
			return;
		}
		event.preventDefault();
		draw();
	} );

	shop.addEventListener( 'change', ( { target } ) => {
		if ( target.matches( 'input[data-cat]' ) ) {
			toggle( state.cats, target.value );
		} else if ( target.matches( '[data-group]' ) ) {
			groupValues( target ).forEach( ( value ) => state.cats[ target.checked ? 'add' : 'delete' ]( value ) );
		} else if ( target.matches( '[data-sort]' ) ) {
			state.sort = target.value;
		} else if ( target === minInput ) {
			state.min = Math.max( floor, Math.min( Math.round( target.value ) || floor, state.max ) );
		} else if ( target === maxInput ) {
			state.max = Math.min( ceil, Math.max( Math.round( target.value ) || ceil, state.min ) );
		} else {
			return;
		}
		draw();
	} );

	shop.addEventListener( 'input', ( { target } ) => {
		if ( target === search ) {
			state.query = target.value;
		} else if ( target === minRange ) {
			state.min = Math.min( Number( target.value ), state.max );
		} else if ( target === maxRange ) {
			state.max = Math.max( Number( target.value ), state.min );
		} else {
			return;
		}
		draw();
	} );

	/* Quick view */

	const dialog = document.getElementById( 'quick-view' );
	const view = ( selector ) => $( selector, dialog );
	const add = view( '[data-add]' );
	const quantity = view( '.qty input' );
	let current = null;

	const setLabel = ( label ) => {
		const span = $( '.am-roll > span', add );
		span.textContent = label;
		span.dataset.t = label;
	};

	const updateWhatsapp = () => {
		const message = text.message.replace( '%1$s', current.name ).replace( '%2$s', quantity.value ).replace( '%3$s', current.url );
		view( '[data-whatsapp]' ).href = `${ text.whatsapp }?text=${ encodeURIComponent( message ) }`;
	};

	const showPhoto = ( index ) => {
		view( '.qv-main' ).src = current.images[ index ] || $( 'img', current.card ).src;
		all( '.qv-thumbs button', dialog ).forEach( ( button, position ) => press( button, position === index ) );
	};

	const openQuickView = ( item ) => {
		current = item;
		view( '.eyebrow' ).textContent = item.category;
		view( 'h2' ).textContent = item.name;
		view( '.qv-price' ).innerHTML = $( '.pcard-price', item.card ).innerHTML;
		view( '.qv-main' ).alt = item.name;
		view( '.qv-more' ).href = item.url;
		view( '.qty' ).hidden = 'add' !== item.buy;
		view( '[data-added]' ).hidden = view( '[data-failed]' ).hidden = true;
		view( '[data-whatsapp]' ).hidden = ! text.whatsapp;
		quantity.value = 1;
		add.disabled = 'no' === item.buy;
		setLabel( { add: text.add, options: text.options, no: text.unavailable }[ item.buy ] );
		view( '.qv-thumbs' ).replaceChildren(
			...item.images.map( ( source, index ) => {
				const button = document.createElement( 'button' );
				const image = document.createElement( 'img' );
				button.type = 'button';
				button.setAttribute( 'aria-label', `${ text.photo } ${ index + 1 }` );
				button.addEventListener( 'click', () => showPhoto( index ) );
				image.src = source;
				image.alt = '';
				button.append( image );
				return button;
			} )
		);
		showPhoto( 0 );
		updateWhatsapp();
		dialog.showModal();
	};

	dialog.addEventListener( 'click', async ( event ) => {
		if ( event.target === dialog ) {
			dialog.close();
			return;
		}

		const step = event.target.closest( '[data-qty]' );
		if ( step ) {
			quantity.value = Math.max( 1, Number( quantity.value ) + Number( step.dataset.qty ) );
			updateWhatsapp();
			return;
		}

		if ( ! event.target.closest( '[data-add]' ) ) {
			return;
		}
		if ( 'options' === current.buy ) {
			location.href = current.url;
			return;
		}

		add.disabled = true;
		view( '[data-added]' ).hidden = view( '[data-failed]' ).hidden = true;
		try {
			const response = await fetch( text.cartUrl, { method: 'POST', body: new URLSearchParams( { product_id: current.id, quantity: quantity.value } ) } );
			const result = await response.json();
			if ( result.error ) {
				throw new Error( 'refused' );
			}
			view( '[data-added]' ).hidden = false;
			// Updates the cart in the header without opening the cart panel.
			window.jQuery?.( document.body ).trigger( 'wc_fragment_refresh' );
		} catch {
			view( '[data-failed]' ).textContent = text.error;
			view( '[data-failed]' ).hidden = false;
		}
		add.disabled = false;
	} );

	// With a mouse, a round "Quick view" button follows the pointer over the photo and a click opens the window.
	// Touch screens and keyboards keep the normal link and the button on the card.
	items.forEach( ( item ) => {
		const media = $( '.pcard-media', item.card );
		const dot = $( '.qva-dot', media );
		const isOwn = ( event ) => event.target.closest( 'button, .pcard-heart' );

		media.addEventListener( 'pointermove', ( event ) => {
			if ( 'mouse' === event.pointerType ) {
				const box = media.getBoundingClientRect();
				dot.style.transform = `translate3d(${ event.clientX - box.left }px, ${ event.clientY - box.top }px, 0)`;
				media.classList.toggle( 'qva-on', ! isOwn( event ) );
			}
		} );
		media.addEventListener( 'pointerleave', () => media.classList.remove( 'qva-on' ) );
		media.addEventListener( 'click', ( event ) => {
			const isPhoto = media.classList.contains( 'qva-on' ) && ! isOwn( event ) && ! event.ctrlKey && ! event.metaKey;
			if ( isPhoto || event.target.closest( '[data-quick]' ) ) {
				event.preventDefault();
				media.classList.remove( 'qva-on' );
				openQuickView( item );
			}
		} );
	} );

	/* Start: links such as /shop/?category=beds, ?filter=new and ?q=sofa */

	const params = new URLSearchParams( location.search );
	const list = ( key ) => ( params.get( key ) || '' ).split( ',' ).filter( Boolean );
	list( 'category' ).filter( ( cat ) => names.has( cat ) ).forEach( ( cat ) => state.cats.add( cat ) );
	list( 'filter' ).filter( ( flag ) => flagNames.has( flag ) ).forEach( ( flag ) => state.flags.add( flag ) );
	state.query = params.get( 'q' ) || '';
	draw();
} )();
