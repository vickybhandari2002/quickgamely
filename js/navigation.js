/**
 * File navigation.js.
 *
 * Handles toggling the navigation menu for small screens and enables TAB key
 * navigation support for dropdown menus.
 */
( function () {
	const siteNavigation = document.getElementById( 'site-navigation' );

	if ( ! siteNavigation ) {
		return;
	}

	// --- Element References ---
	const menuToggle = siteNavigation.querySelector( '.menu-toggle' );
	const menuClose  = siteNavigation.querySelector( '.menu-close' );
	const drawer     = siteNavigation.querySelector( '.mobile-menu-drawer' );
	const backdrop   = siteNavigation.querySelector( '.menu-backdrop' );
	const menu       = siteNavigation.querySelector( 'ul' );
	const headerSearch = document.querySelector( '[data-header-search]' );
	const searchToggle = headerSearch ? headerSearch.querySelector( '.header-search-toggle' ) : null;
	const searchInput  = headerSearch ? headerSearch.querySelector( '.header-search-input' ) : null;

	// Hide toggle if there is no menu at all.
	if ( ! menu ) {
		if ( menuToggle ) menuToggle.style.display = 'none';
		return;
	}

	// Add nav-menu class used by toggleFocus walker.
	if ( ! menu.classList.contains( 'nav-menu' ) ) {
		menu.classList.add( 'nav-menu' );
	}

	// Track the last Tab direction + timestamp so focusin handlers can
	// confirm focus arrived from an ACTUAL recent Tab keypress, not a
	// touch tap or programmatic focus from a previous keyboard session.
	let lastTabDirection = 'forward';
	let lastTabTime      = 0;
	document.addEventListener( 'keydown', function ( e ) {
		if ( e.key === 'Tab' ) {
			lastTabDirection = e.shiftKey ? 'backward' : 'forward';
			lastTabTime      = Date.now();
		}
	} );

	// -----------------------------------------------------------------------
	// Helpers: open / close the mobile drawer
	// -----------------------------------------------------------------------

	function openMenu() {
		siteNavigation.classList.add( 'toggled' );
		menuToggle.setAttribute( 'aria-expanded', 'true' );

		if ( drawer ) {
			drawer.setAttribute( 'aria-hidden', 'false' );
			const firstFocusable = drawer.querySelector(
				'a, button, [tabindex]:not([tabindex="-1"])'
			);
			if ( firstFocusable ) firstFocusable.focus();
		}

		document.body.style.overflow = 'hidden';
	}

	function closeMenu() {
		siteNavigation.classList.remove( 'toggled' );
		menuToggle.setAttribute( 'aria-expanded', 'false' );

		if ( drawer ) {
			drawer.setAttribute( 'aria-hidden', 'true' );
		}

		// Collapse all open mobile submenus when the drawer closes.
		siteNavigation
			.querySelectorAll( '.menu-item-has-children.open, .page_item_has_children.open' )
			.forEach( li => {
				li.classList.remove( 'open' );
				const btn = li.querySelector( '.submenu-toggle' );
				if ( btn ) btn.setAttribute( 'aria-expanded', 'false' );
			} );

		document.body.style.overflow = '';
		menuToggle.focus();
	}

	function isDrawerOpen() {
		return siteNavigation.classList.contains( 'toggled' );
	}

	// -----------------------------------------------------------------------
	// Initial ARIA state
	// -----------------------------------------------------------------------
	if ( drawer ) {
		drawer.setAttribute( 'aria-hidden', 'true' );
	}
	menuToggle.setAttribute( 'aria-expanded', 'false' );

	// -----------------------------------------------------------------------
	// Button events
	// -----------------------------------------------------------------------

	menuToggle.addEventListener( 'click', function () {
		isDrawerOpen() ? closeMenu() : openMenu();
	} );

	if ( menuClose ) {
		menuClose.addEventListener( 'click', closeMenu );
	}

	if ( backdrop ) {
		backdrop.addEventListener( 'click', closeMenu );
	}

	// Header search toggle behavior.
	if ( headerSearch && searchToggle ) {
		function openSearch() {
			headerSearch.classList.add( 'is-open' );
			searchToggle.setAttribute( 'aria-expanded', 'true' );
			if ( searchInput ) {
				searchInput.focus();
			}
		}

		function closeSearch() {
			headerSearch.classList.remove( 'is-open' );
			searchToggle.setAttribute( 'aria-expanded', 'false' );
		}

		searchToggle.addEventListener( 'click', function ( event ) {
			event.preventDefault();
			event.stopPropagation();
			if ( headerSearch.classList.contains( 'is-open' ) ) {
				closeSearch();
			} else {
				openSearch();
			}
		} );

		document.addEventListener( 'click', function ( event ) {
			if ( ! headerSearch.contains( event.target ) ) {
				closeSearch();
			}
		} );

		document.addEventListener( 'keydown', function ( event ) {
			if ( event.key === 'Escape' ) {
				closeSearch();
			}
		} );
	}

	// -----------------------------------------------------------------------
	// Keyboard: Escape closes drawer; Tab traps focus inside it
	// -----------------------------------------------------------------------

	document.addEventListener( 'keydown', function ( event ) {
		if ( ! isDrawerOpen() ) return;

		if ( event.key === 'Escape' ) {
			closeMenu();
			return;
		}

		// Focus trap -- cycle Tab inside the drawer so focus never
		// escapes to the body while the mobile menu is open.
		if ( event.key === 'Tab' && drawer ) {
			const focusable = Array.from(
				drawer.querySelectorAll(
					'a, button, input, [tabindex]:not([tabindex="-1"])'
				)
			).filter( el => ! el.disabled && el.offsetParent !== null );

			if ( focusable.length === 0 ) return;

			const first = focusable[ 0 ];
			const last  = focusable[ focusable.length - 1 ];

			// If focus is inside an open submenu, let the submenu's own
			// keydown handler manage Tab -- intercepting here fires focusout
			// on the parentLi which collapses the submenu mid-navigation.
			const openSubmenuList = siteNavigation.querySelector(
				'.menu-item-has-children.open > ul, .page_item_has_children.open > ul'
			);
			if ( openSubmenuList && openSubmenuList.contains( document.activeElement ) ) {
				return;
			}

			// If focus is on a parent link or its toggle button, step aside
			// so parentLink's keydown listener can call openSubmenu() first.
			// BUT if it is the very last focusable item, still trap it so
			// Tab wraps back to the top of the drawer instead of escaping.
			const onParentItem = document.activeElement.closest(
				'.menu-item-has-children, .page_item_has_children'
			);
			if ( onParentItem && document.activeElement !== last ) {
				return;
			}

			// Trap: wrap focus at the drawer boundaries.
			if ( event.shiftKey && document.activeElement === first ) {
				event.preventDefault();
				last.focus();
			} else if ( ! event.shiftKey && document.activeElement === last ) {
				event.preventDefault();
				first.focus();
			}
		}
	} );

	// Close when clicking completely outside the navigation.
	document.addEventListener( 'click', function ( event ) {
		if ( isDrawerOpen() && ! siteNavigation.contains( event.target ) ) {
			closeMenu();
		}
	} );

	// -----------------------------------------------------------------------
	// toggleFocus - adds/removes CSS .focus class for hover-style dropdowns.
	//
	// FIX: On blur, completely skip any <li> that has .open on it.
	//      .open means keyboard navigation is actively controlling that
	//      submenu - toggling .focus off would collapse it mid-navigation.
	//      The focusout timer on each parentLi handles cleanup instead.
	// -----------------------------------------------------------------------
	const links             = menu.getElementsByTagName( 'a' );
	const linksWithChildren = menu.querySelectorAll(
		'.menu-item-has-children > a, .page_item_has_children > a'
	);

	// Only attach toggleFocus to top-level menu links - NOT submenu links.
	const topLevelLinks = menu.querySelectorAll( ':scope > li > a' );
	for ( const link of topLevelLinks ) {
		link.addEventListener( 'focus', toggleFocus, true );
		link.addEventListener( 'blur',  toggleFocus, true );
	}

	for ( const link of linksWithChildren ) {
		link.addEventListener( 'touchstart', toggleFocus, false );
	}

	function toggleFocus( event ) {
		if ( event.type === 'focus' || event.type === 'blur' ) {
			let self = this;
			while ( ! self.classList.contains( 'nav-menu' ) ) {
				if ( self.tagName.toLowerCase() === 'li' ) {
					// Skip .open items - focusout timer handles those.
					if ( ! self.classList.contains( 'open' ) ) {
						self.classList.toggle( 'focus' );
					}
				}
				self = self.parentNode;
			}
		}

		if ( event.type === 'touchstart' ) {
			const menuItem = this.parentNode;
			event.preventDefault();
			for ( const sibling of menuItem.parentNode.children ) {
				if ( menuItem !== sibling ) {
					sibling.classList.remove( 'focus' );
				}
			}
			menuItem.classList.toggle( 'focus' );
		}
	}

	// -----------------------------------------------------------------------
	// Submenu toggles - mobile expand/collapse + desktop keyboard nav
	// -----------------------------------------------------------------------

	const parentItems = siteNavigation.querySelectorAll(
		'.menu-item-has-children, .page_item_has_children'
	);

	parentItems.forEach( parentLi => {
		const parentLink = parentLi.querySelector( ':scope > a' );
		const submenu    = parentLi.querySelector( ':scope > ul' );

		if ( ! parentLink || ! submenu ) return;

		// Always query all <a> tags - no offsetParent filter here because
		// the submenu may still be display:none when we first call this.
		function getSubmenuLinks() {
			return Array.from( submenu.querySelectorAll( 'a' ) );
		}

		// ── Submenu toggle button (mobile only, hidden on desktop via CSS) ───
		const toggleBtn = document.createElement( 'button' );
		toggleBtn.classList.add( 'submenu-toggle' );
		toggleBtn.setAttribute( 'aria-expanded', 'false' );
		toggleBtn.setAttribute(
			'aria-label',
			'Toggle submenu for ' + ( parentLink.textContent.trim() || 'item' )
		);
		toggleBtn.innerHTML = '<span aria-hidden="true">▾</span>';
		parentLink.after( toggleBtn );

		// ── Open / close helpers ─────────────────────────────────────────────
		function openSubmenu() {
			parentLi.classList.add( 'open' );
			toggleBtn.setAttribute( 'aria-expanded', 'true' );
		}

		function closeSubmenu() {
			parentLi.classList.remove( 'open' );
			toggleBtn.setAttribute( 'aria-expanded', 'false' );
		}

		function isSubmenuOpen() {
			return parentLi.classList.contains( 'open' );
		}

		// ── Mobile: toggle button click ──────────────────────────────────────
		toggleBtn.addEventListener( 'click', ( e ) => {
			e.preventDefault();
			e.stopPropagation();
			isSubmenuOpen() ? closeSubmenu() : openSubmenu();
		} );

		// ── Mobile: parent link click → toggle submenu, don't navigate ───────
		parentLink.addEventListener( 'click', function ( e ) {
			if ( isDrawerOpen() ) {
				e.preventDefault();
				isSubmenuOpen() ? closeSubmenu() : openSubmenu();
			}
		} );

		// Track entry direction: 'forward' = tabbed in, 'backward' = shift+tabbed in.
		let submenuEntryDirection = 'forward';

		// ── Desktop only: Tab forward on parentLink → enter submenu ──────────
		parentLink.addEventListener( 'keydown', function ( e ) {
			if ( e.key !== 'Tab' || e.shiftKey ) return;
			// Desktop: Tab forward from parentLink → open submenu + focus first item.
			const items = getSubmenuLinks();
			if ( items.length === 0 ) return;

			e.preventDefault();
			submenuEntryDirection = 'forward';
			openSubmenu();
			items[ 0 ].focus();
		} );

		// ── Keyboard nav inside submenu ──────────────────────────────────────
		// Removed isDrawerOpen() bailout so Tab works on mobile too.
		submenu.addEventListener( 'keydown', function ( e ) {
			if ( e.key !== 'Tab' ) return;

			const items = getSubmenuLinks();
			if ( items.length === 0 ) return;

			const onFirst = document.activeElement === items[ 0 ];
			const onLast  = document.activeElement === items[ items.length - 1 ];

			if ( e.shiftKey && onFirst ) {
				// Shift+Tab on first item → go back to parent link.
				e.preventDefault();
				justExitedSubmenu = true;
				closeSubmenu();
				parentLink.focus();
			} else if ( ! e.shiftKey && onLast ) {
				// Tab on last item:
				// Desktop → close submenu and let focus move to next top-level item.
				// Mobile  → keep submenu open; the drawer focus-trap handles cycling.
				if ( ! isDrawerOpen() ) {
					closeSubmenu();
				}
				// On mobile we do nothing - the drawer-level focus trap (above)
				// will cycle focus back to the first focusable in the drawer if
				// the user Tabs past the very last item.
			}
		} );

		// ── Desktop only: Shift+Tab into parentLink from next sibling ────────
		// Opens submenu and jumps to last item so the user can Shift+Tab
		// back through it. Skipped entirely on mobile - not needed there.
		let justExitedSubmenu = false;

		parentLink.addEventListener( 'focusin', function () {
			// Skip on mobile - submenu entry is handled by the toggle button.
			if ( isDrawerOpen() ) return;

			// Just came back from inside the submenu - do not re-open.
			if ( justExitedSubmenu ) {
				justExitedSubmenu = false;
				return;
			}

			// Arrived via Shift+Tab from outside parentLi - open submenu and
			// focus the last item. Only act if a real Tab keypress happened
			// within the last 500 ms to avoid stale direction from touch taps.
			if (
				lastTabDirection === 'backward' &&
				! isSubmenuOpen() &&
				( Date.now() - lastTabTime < 500 )
			) {
				const items = getSubmenuLinks();
				if ( items.length === 0 ) return;
				submenuEntryDirection = 'backward';
				openSubmenu();
				setTimeout( () => items[ items.length - 1 ].focus(), 0 );
			}
		} );

		// ── Desktop: close submenu when focus truly leaves parentLi ──────────
		// On mobile the drawer focus-trap handles everything; we skip this
		// timer entirely to avoid accidentally collapsing open submenus while
		// the user is still tabbing through them inside the drawer.
		let closeTimer = null;

		parentLi.addEventListener( 'focusout', ( e ) => {
			// Mobile: don't auto-close on focusout - drawer focus-trap manages focus.
			if ( isDrawerOpen() ) return;

			clearTimeout( closeTimer );

			// Focus is just moving between submenu items - do nothing.
			if ( e.relatedTarget && parentLi.contains( e.relatedTarget ) ) {
				return;
			}

			// relatedTarget is null (Firefox) or outside parentLi.
			// Timer gives focusin a chance to fire first before we close.
			closeTimer = setTimeout( () => {
				if ( ! parentLi.contains( document.activeElement ) ) {
					closeSubmenu();
					parentLi.classList.remove( 'focus' );
				}
			}, 200 );
		} );

		parentLi.addEventListener( 'focusin', () => {
			clearTimeout( closeTimer );
		} );
	} );

}() );
