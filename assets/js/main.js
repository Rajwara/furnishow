/* Menu, dialogs, sliders, videos, entrance animations and forms. */
( function () {
	const reducedMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	const all = ( selector, root = document ) => Array.from( root.querySelectorAll( selector ) );

	/* Menu */

	const nav = document.getElementById( 'primary-nav' );
	const toggle = document.querySelector( '.nav-toggle' );

	if ( nav && toggle ) {
		const setOpen = ( isOpen ) => {
			nav.classList.toggle( 'is-open', isOpen );
			toggle.setAttribute( 'aria-expanded', String( isOpen ) );
			( isOpen ? nav.querySelector( '.nav-close' ) : toggle ).focus();
		};

		document.addEventListener( 'click', ( event ) => {
			const isOpen = nav.classList.contains( 'is-open' );
			if ( toggle.contains( event.target ) ) {
				setOpen( true );
			} else if ( isOpen && ( event.target.closest( '.nav-close' ) || ! nav.contains( event.target ) ) ) {
				event.preventDefault();
				setOpen( false );
			}
		} );
		document.addEventListener( 'keydown', ( event ) => {
			if ( 'Escape' === event.key && nav.classList.contains( 'is-open' ) ) {
				setOpen( false );
			}
		} );

		// Dropdowns of product categories show a picture of the category under the mouse.
		all( '.sub-menu', nav ).forEach( ( menu ) => {
			const links = all( 'a[data-image]', menu ).filter( ( link ) => link.dataset.image );
			if ( ! links.length ) {
				return;
			}
			const preview = document.createElement( 'li' );
			const image = new Image();
			const title = document.createElement( 'p' );
			const explore = document.createElement( 'a' );
			preview.className = 'menu-preview';
			explore.className = 'menu-preview__link';
			explore.textContent = window.furnishow.explore;
			explore.tabIndex = -1;
			preview.setAttribute( 'aria-hidden', 'true' );
			preview.append( image, title, explore );
			// The panel repeats the name of the menu item as its heading.
			const heading = document.createElement( 'li' );
			heading.className = 'menu-heading';
			heading.setAttribute( 'aria-hidden', 'true' );
			heading.textContent = menu.previousElementSibling.textContent;
			menu.prepend( heading );
			menu.append( preview );
			menu.classList.add( 'has-preview' );

			const show = ( link ) => {
				image.src = link.dataset.image;
				title.textContent = link.textContent;
				explore.href = link.href;
				links.forEach( ( item ) => item.classList.toggle( 'is-active', item === link ) );
			};
			// Wait a moment, so that crossing other links on the way to the picture does not change it.
			let timer = 0;
			links.forEach( ( link ) => {
				link.addEventListener( 'mouseenter', () => {
					clearTimeout( timer );
					timer = setTimeout( show, 90, link );
				} );
				link.addEventListener( 'mouseleave', () => clearTimeout( timer ) );
				link.addEventListener( 'focus', () => show( link ) );
			} );
			// Load the first picture only when the menu is used.
			menu.parentElement.addEventListener( 'pointerenter', () => image.src || show( links[ 0 ] ) );
			menu.parentElement.addEventListener( 'focusin', () => image.src || show( links[ 0 ] ) );
		} );
	}

	/* Dialogs */

	document.addEventListener( 'click', ( event ) => {
		const opener = event.target.closest( '[data-dialog]' );
		const dialog = opener && document.getElementById( opener.dataset.dialog );
		if ( dialog ) {
			event.preventDefault();
			dialog.showModal();
		}
		if ( event.target.closest( '[data-close]' ) ) {
			event.target.closest( 'dialog' ).close();
		}
	} );

	// WooCommerce announces this through jQuery after a product was added.
	if ( window.jQuery ) {
		window.jQuery( document.body ).on( 'added_to_cart', () => {
			const cart = document.getElementById( 'cart-dialog' );
			if ( cart && ! cart.open ) {
				cart.showModal();
			}
		} );
	}

	/* Autoplay: stops while the visitor uses the element, and for reduced motion. */

	function autoplay( element, seconds, next ) {
		let isPaused = false;
		if ( reducedMotion || ! seconds ) {
			return () => {};
		}
		let timer;
		const restart = () => {
			clearInterval( timer );
			timer = setInterval( () => {
				if ( ! isPaused && ! document.hidden ) {
					next();
				}
			}, seconds * 1000 );
		};
		[ 'mouseenter', 'focusin', 'touchstart' ].forEach( ( name ) => element.addEventListener( name, () => {
			isPaused = true;
		}, { passive: true } ) );
		[ 'mouseleave', 'focusout', 'touchend' ].forEach( ( name ) => element.addEventListener( name, () => {
			isPaused = false;
			restart();
		}, { passive: true } ) );
		restart();
		return restart;
	}

	/* Hero: slides fade over each other */

	all( '[data-hero]' ).forEach( ( hero ) => {
		const slides = all( '.hero__slide', hero );
		const count = hero.querySelector( '[data-current]' );
		let current = 0;

		if ( slides.length < 2 ) {
			return;
		}
		const show = ( index ) => {
			current = ( index + slides.length ) % slides.length;
			slides.forEach( ( slide, i ) => {
				slide.classList.toggle( 'is-active', i === current );
				slide.inert = i !== current;
			} );
			count.textContent = String( current + 1 ).padStart( 2, '0' );
		};
		const restart = autoplay( hero, Number( hero.dataset.autoplay ), () => show( current + 1 ) );

		hero.querySelector( '[data-prev]' ).addEventListener( 'click', () => {
			show( current - 1 );
			restart();
		} );
		hero.querySelector( '[data-next]' ).addEventListener( 'click', () => {
			show( current + 1 );
			restart();
		} );

		// Swipe on touch screens.
		let startX = 0;
		hero.addEventListener( 'touchstart', ( event ) => {
			startX = event.touches[ 0 ].clientX;
		}, { passive: true } );
		hero.addEventListener( 'touchend', ( event ) => {
			const distance = event.changedTouches[ 0 ].clientX - startX;
			if ( Math.abs( distance ) > 50 ) {
				show( current + ( distance < 0 ? 1 : -1 ) );
			}
		}, { passive: true } );
	} );

	/* Sliders: the track is a normal scroll area, so touch and keyboard already work */

	all( '[data-slider]' ).forEach( ( slider ) => {
		const track = slider.querySelector( '[data-track]' );
		if ( ! track || ! track.children.length ) {
			return;
		}
		const counter = slider.querySelector( '[data-counter]' );
		const dots = slider.querySelector( '[data-dots]' );
		let itemWidth, perPage, pages;

		// By default a step is a full page of items. data-step="1" moves item by item.
		const step = () => ( slider.dataset.step ? 1 : perPage ) * itemWidth;
		const maxScroll = () => track.scrollWidth - track.clientWidth;
		const page = () => ( track.scrollLeft >= maxScroll() - 2 ? pages - 1 : Math.round( track.scrollLeft / step() ) );
		const go = ( left ) => track.scrollTo( { left, behavior: reducedMotion ? 'auto' : 'smooth' } );

		const update = () => {
			if ( counter ) {
				counter.textContent = `${ page() + 1 } / ${ pages }`;
			}
			if ( dots ) {
				Array.from( dots.children ).forEach( ( dot, i ) => dot.setAttribute( 'aria-current', String( i === page() ) ) );
			}
		};
		const measure = () => {
			const items = track.children;
			const width = items[ 0 ].offsetWidth;
			itemWidth = items.length > 1 ? Math.abs( items[ 1 ].offsetLeft - items[ 0 ].offsetLeft ) : width;
			perPage = Math.max( 1, Math.round( track.clientWidth / itemWidth ) );
			pages = slider.dataset.step ? Math.max( 1, items.length - perPage + 1 ) : Math.ceil( items.length / perPage );

			if ( dots && dots.children.length !== pages ) {
				dots.replaceChildren( ...Array.from( { length: pages }, ( _, i ) => {
					const dot = document.createElement( 'button' );
					dot.type = 'button';
					dot.setAttribute( 'aria-label', String( i + 1 ) );
					dot.addEventListener( 'click', () => go( i * step() ) );
					return dot;
				} ) );
				dots.hidden = pages < 2;
			}
			update();
		};
		const next = () => go( track.scrollLeft >= maxScroll() - 2 ? 0 : track.scrollLeft + step() );
		const previous = () => go( track.scrollLeft <= 2 ? maxScroll() : track.scrollLeft - step() );

		track.addEventListener( 'scroll', update, { passive: true } );
		new ResizeObserver( measure ).observe( track );
		measure();

		// Do not scroll sliders that are out of view.
		let isInView = false;
		new IntersectionObserver( ( entries ) => {
			isInView = entries[ entries.length - 1 ].isIntersecting;
		} ).observe( slider );
		const restart = autoplay( slider, Number( slider.dataset.autoplay ), () => isInView && next() );

		slider.querySelector( '[data-prev]' )?.addEventListener( 'click', () => {
			previous();
			restart();
		} );
		slider.querySelector( '[data-next]' )?.addEventListener( 'click', () => {
			next();
			restart();
		} );
	} );

	/* Videos load and play only while they are on screen */

	const videoObserver = new IntersectionObserver( ( entries ) => entries.forEach( ( { target, isIntersecting } ) => {
		if ( isIntersecting && ! reducedMotion ) {
			target.play().catch( () => {
				target.controls = true;
			} );
		} else {
			target.pause();
		}
	} ), { threshold: 0.2 } );
	all( '[data-autoplay-video]' ).forEach( ( video ) => {
		video.controls = reducedMotion;
		videoObserver.observe( video );
	} );

	/* Entrance animations */

	const animationObserver = new IntersectionObserver( ( entries ) => entries.forEach( ( { target, isIntersecting } ) => {
		if ( isIntersecting ) {
			target.classList.add( 'is-visible' );
			animationObserver.unobserve( target );
		}
	} ), { rootMargin: '0px 0px -8% 0px' } );
	all( '[data-animate]' ).forEach( ( element ) => animationObserver.observe( element ) );

	/* Shop: number of columns, remembered in the browser */

	const grid = document.querySelector( '[data-shop-grid]' );
	if ( grid ) {
		const list = document.querySelector( '.site-main--shop ul.products' );
		const setColumns = ( columns ) => {
			list?.style.setProperty( '--desktop-columns', columns );
			all( 'button', grid ).forEach( ( button ) => button.setAttribute( 'aria-pressed', String( button.value === columns ) ) );
		};
		grid.addEventListener( 'click', ( event ) => {
			const button = event.target.closest( 'button' );
			if ( button ) {
				setColumns( button.value );
				localStorage.setItem( 'furnishowColumns', button.value );
			}
		} );
		const saved = localStorage.getItem( 'furnishowColumns' );
		if ( saved ) {
			setColumns( saved );
		}
	}

	/* Countdown */

	all( '[data-countdown]' ).forEach( ( element ) => {
		const end = new Date( element.dataset.countdown + 'T00:00:00' ).getTime();
		const tick = () => {
			let seconds = Math.max( 0, Math.floor( ( end - Date.now() ) / 1000 ) );
			all( '[data-unit]', element ).forEach( ( part ) => {
				const unit = Number( part.dataset.unit );
				part.textContent = String( Math.floor( seconds / unit ) ).padStart( 2, '0' );
				seconds %= unit;
			} );
		};
		tick();
		setInterval( tick, 1000 );
	} );

	/* Forms */

	all( '.ajax-form' ).forEach( ( form ) => form.addEventListener( 'submit', async ( event ) => {
		event.preventDefault();
		const button = form.querySelector( '[type="submit"]' );
		const status = form.querySelector( '.form-status' );
		let result;

		button.disabled = true;
		try {
			// Not form.action: that is the hidden field with the name "action".
			const response = await fetch( form.getAttribute( 'action' ), { method: 'POST', body: new FormData( form ) } );
			result = await response.json();
		} catch ( error ) {
			result = { success: false, data: window.furnishow.error };
		}
		button.disabled = false;
		status.textContent = result.data;
		status.classList.toggle( 'is-error', ! result.success );
		form.classList.toggle( 'is-sent', result.success );
	} ) );
}() );
