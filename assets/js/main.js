/* GStore (desarrollado por GMETI): menú lateral, filtros en móvil y menús del buscador. */
(function () {
	'use strict';

	var body = document.body;

	// Menú lateral «Todas las categorías».
	// Accesible con teclado: el foco entra al abrir, no sale del panel y vuelve al botón al cerrar.
	var drawer = document.querySelector('[data-gmk-drawer-panel]');
	var drawerTrigger = null;
	var focusables = function () {
		var panel = drawer.querySelector('.gmk-drawer__panel') || drawer;
		return Array.prototype.filter.call(
			panel.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'),
			function (el) { return el.offsetWidth || el.offsetHeight || el.getClientRects().length; }
		);
	};
	var setDrawer = function (open, trigger) {
		if (!drawer || open === !drawer.hidden) { return; }
		drawer.hidden = !open;
		drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
		body.classList.toggle('gmk-lock', open);
		document.querySelectorAll('[data-gmk-drawer="open"]').forEach(function (b) {
			b.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
		if (open) {
			drawerTrigger = trigger || document.activeElement;
			var f = focusables();
			if (f.length) { f[0].focus(); }
		} else if (drawerTrigger && drawerTrigger.focus) {
			drawerTrigger.focus();
			drawerTrigger = null;
		}
	};
	document.addEventListener('click', function (e) {
		var t = e.target.closest('[data-gmk-drawer]');
		if (t && drawer) {
			setDrawer(t.getAttribute('data-gmk-drawer') === 'open', t);
		}
		var f = e.target.closest('[data-gmk-filters]');
		if (f) {
			body.classList.toggle('gmk-filters-open', f.getAttribute('data-gmk-filters') === 'open');
		}
	});
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape') {
			if (drawer && !drawer.hidden) { setDrawer(false); }
			body.classList.remove('gmk-lock', 'gmk-filters-open');
		}
		// Tab no sale del menú lateral mientras está abierto.
		if (e.key === 'Tab' && drawer && !drawer.hidden) {
			var f = focusables();
			if (!f.length) { e.preventDefault(); return; }
			var first = f[0], last = f[f.length - 1];
			if (e.shiftKey && (document.activeElement === first || !drawer.contains(document.activeElement))) {
				e.preventDefault(); last.focus();
			} else if (!e.shiftKey && (document.activeElement === last || !drawer.contains(document.activeElement))) {
				e.preventDefault(); first.focus();
			}
		}
	});

	// Botón flotante para volver arriba.
	var toTop = document.querySelector('.gmk-totop');
	if (toTop) {
		var onScroll = function () { toTop.hidden = window.scrollY < 500; };
		window.addEventListener('scroll', onScroll, { passive: true });
		onScroll();
		toTop.addEventListener('click', function (e) {
			e.preventDefault();
			window.scrollTo({ top: 0, behavior: 'smooth' });
		});
	}

	// Menús emergentes (categorías del buscador y «Más»): se cierran al tocar fuera o con Escape.
	function closePops(except) {
		document.querySelectorAll('.gmk-menu-pop').forEach(function (m) {
			if (m === except) { return; }
			m.hidden = true;
			var b = m.previousElementSibling;
			if (b) { b.setAttribute('aria-expanded', 'false'); }
		});
	}
	function togglePop(btn, menu) {
		var open = menu.hidden;
		closePops(menu);
		menu.hidden = !open;
		btn.setAttribute('aria-expanded', open ? 'true' : 'false');
		return open;
	}
	document.addEventListener('click', function (e) {
		if (!e.target.closest('.gmk-picker, .gmk-nav__more')) { closePops(); }
	});
	document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { closePops(); } });

	// Selector de categoría del buscador (estilo macOS).
	var picker = document.querySelector('.gmk-picker');
	if (picker) {
		var pBtn = picker.querySelector('.gmk-picker__btn');
		var pMenu = picker.querySelector('.gmk-picker__menu');
		var pLabel = picker.querySelector('.gmk-picker__label');
		var pSelect = document.querySelector('.gmk-search__cat');
		var pItems = pMenu.querySelectorAll('[role="option"]');
		var choose = function (li) {
			pItems.forEach(function (o) { o.setAttribute('aria-selected', o === li ? 'true' : 'false'); });
			pLabel.textContent = li.textContent;
			pSelect.value = li.getAttribute('data-value');
			pSelect.dispatchEvent(new Event('change', { bubbles: true }));
			closePops();
			pBtn.focus();
		};
		pBtn.addEventListener('click', function () {
			if (togglePop(pBtn, pMenu)) {
				var sel = pMenu.querySelector('[aria-selected="true"]') || pItems[0];
				sel.classList.add('is-active');
			}
		});
		pItems.forEach(function (li) {
			li.addEventListener('click', function () { choose(li); });
			li.addEventListener('mouseenter', function () {
				pItems.forEach(function (o) { o.classList.toggle('is-active', o === li); });
			});
		});
		pMenu.addEventListener('mouseleave', function () { pItems.forEach(function (o) { o.classList.remove('is-active'); }); });
		pBtn.addEventListener('keydown', function (e) {
			if (e.key !== 'ArrowDown' && e.key !== 'ArrowUp' && e.key !== 'Enter') { return; }
			if (pMenu.hidden) { if (e.key !== 'Enter') { e.preventDefault(); pBtn.click(); } return; }
			e.preventDefault();
			var list = Array.prototype.slice.call(pItems);
			var i = list.findIndex(function (o) { return o.classList.contains('is-active'); });
			if (e.key === 'Enter') { if (i > -1) { choose(list[i]); } return; }
			i = (i + (e.key === 'ArrowDown' ? 1 : -1) + list.length) % list.length;
			list.forEach(function (o, n) { o.classList.toggle('is-active', n === i); });
			list[i].scrollIntoView({ block: 'nearest' });
		});
	}

	// Listas desplegables de la tienda (ordenar) con el mismo estilo macOS.
	document.querySelectorAll('select.orderby').forEach(function (select) {
		select.classList.add('gmk-enhanced');
		var wrap = document.createElement('div');
		wrap.className = 'gmk-picker gmk-picker--select';
		var btn = document.createElement('button');
		btn.type = 'button';
		btn.className = 'gmk-picker__btn';
		btn.setAttribute('aria-haspopup', 'listbox');
		btn.setAttribute('aria-expanded', 'false');
		btn.innerHTML = '<span class="gmk-picker__label"></span><svg class="gmk-picker__arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 10l5 5 5-5" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>';
		var menu = document.createElement('ul');
		menu.className = 'gmk-menu-pop gmk-picker__menu';
		menu.setAttribute('role', 'listbox');
		menu.hidden = true;
		Array.prototype.forEach.call(select.options, function (opt) {
			var li = document.createElement('li');
			li.setAttribute('role', 'option');
			li.setAttribute('aria-selected', opt.selected ? 'true' : 'false');
			li.textContent = opt.textContent;
			li.addEventListener('mouseenter', function () {
				menu.querySelectorAll('li').forEach(function (o) { o.classList.toggle('is-active', o === li); });
			});
			li.addEventListener('click', function () {
				select.value = opt.value;
				btn.querySelector('.gmk-picker__label').textContent = opt.textContent;
				closePops();
				select.dispatchEvent(new Event('change', { bubbles: true }));
			});
			menu.appendChild(li);
		});
		btn.querySelector('.gmk-picker__label').textContent = select.options[select.selectedIndex].textContent;
		btn.addEventListener('click', function () { togglePop(btn, menu); });
		wrap.appendChild(btn);
		wrap.appendChild(menu);
		select.parentNode.insertBefore(wrap, select.nextSibling);
	});

	// Barra de categorías: lo que no cabe en una línea pasa al menú «Más».
	var navList = document.querySelector('.gmk-nav__list');
	var more = document.querySelector('.gmk-nav__more');
	if (navList && more) {
		var moreBtn = more.querySelector('.gmk-nav__more-btn');
		var moreList = more.querySelector('.gmk-nav__more-list');
		var navItems = Array.prototype.slice.call(navList.children);
		var layout = function () {
			navItems.forEach(function (li) { li.hidden = false; });
			moreList.innerHTML = '';
			// Primero se mide sin «Más»: si todo cabe, no hace falta el botón.
			more.hidden = true;
			var hiddenItems = [];
			if (navList.scrollWidth <= navList.clientWidth + 1) {
				return;
			}
			more.hidden = false;
			for (var i = navItems.length - 1; i >= 0 && navList.scrollWidth > navList.clientWidth + 1; i--) {
				navItems[i].hidden = true;
				hiddenItems.unshift(navItems[i]);
			}
			hiddenItems.forEach(function (li) {
				var a = li.querySelector('a');
				var item = document.createElement('li');
				var link = document.createElement('a');
				link.href = a.href;
				link.textContent = a.textContent;
				item.appendChild(link);
				moreList.appendChild(item);
			});
			more.hidden = !hiddenItems.length;
		};
		moreBtn.addEventListener('click', function () { togglePop(moreBtn, moreList); });
		var t;
		window.addEventListener('resize', function () { clearTimeout(t); t = setTimeout(layout, 120); });
		if (document.fonts && document.fonts.ready) { document.fonts.ready.then(layout); }
		layout();
	}

	// En pantallas estrechas el texto de ayuda del buscador es más corto.
	var searchInput = document.querySelector('.gmk-search__input');
	if (searchInput && window.GSTORE && GSTORE.short) {
		var longPlaceholder = searchInput.getAttribute('placeholder');
		var setPlaceholder = function () {
			searchInput.setAttribute('placeholder', window.innerWidth < 768 ? GSTORE.short : longPlaceholder);
		};
		window.addEventListener('resize', setPlaceholder);
		setPlaceholder();
	}
})();
