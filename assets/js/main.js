(function () {
	'use strict';

	var root = document.documentElement;

	/* ---------- Theme toggle ---------- */
	var btn = document.getElementById('themeToggle');
	if (btn) {
		var icon = document.getElementById('themeIcon');
		var text = document.getElementById('themeText');

		var ui = function (theme) {
			// Button shows the theme you will switch TO
			if (theme === 'light') {
				icon.textContent = '🌙';
				text.textContent = btn.getAttribute('data-label-dark');
			} else {
				icon.textContent = '☀️';
				text.textContent = btn.getAttribute('data-label-light');
			}
		};

		ui(root.getAttribute('data-theme') === 'light' ? 'light' : 'dark');

		btn.addEventListener('click', function () {
			var next = root.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
			root.setAttribute('data-theme', next);
			try { localStorage.setItem('alsalam-theme', next); } catch (e) {}
			ui(next);
		});
	}

	/* ---------- Burger menu ---------- */
	var navToggle = document.getElementById('navToggle');
	var mainNav = document.getElementById('mainNav');
	var header = document.querySelector('.site-header');

	function closeNav() {
		if (!navToggle || !mainNav) { return; }
		navToggle.setAttribute('aria-expanded', 'false');
		mainNav.classList.remove('is-open');
		document.body.classList.remove('nav-open');
	}

	function openNav() {
		if (!navToggle || !mainNav) { return; }
		navToggle.setAttribute('aria-expanded', 'true');
		mainNav.classList.add('is-open');
		document.body.classList.add('nav-open');
	}

	function toggleNav() {
		if (!navToggle) { return; }
		if (navToggle.getAttribute('aria-expanded') === 'true') {
			closeNav();
		} else {
			openNav();
		}
	}

	if (navToggle && mainNav) {
		navToggle.addEventListener('click', function (e) {
			e.stopPropagation();
			toggleNav();
		});

		Array.prototype.forEach.call(mainNav.querySelectorAll('.nav-links a, .nav-link-btn'), function (el) {
			el.addEventListener('click', closeNav);
		});
	}

	/* ---------- Language dropdown ---------- */
	var langDropdown = document.getElementById('langDropdown');
	var langToggle = document.getElementById('langToggle');
	var langMenu = document.getElementById('langMenu');

	function closeLang() {
		if (!langToggle || !langMenu) { return; }
		langToggle.setAttribute('aria-expanded', 'false');
		langMenu.hidden = true;
		if (langDropdown) { langDropdown.classList.remove('is-open'); }
	}

	function openLang() {
		if (!langToggle || !langMenu) { return; }
		langToggle.setAttribute('aria-expanded', 'true');
		langMenu.hidden = false;
		if (langDropdown) { langDropdown.classList.add('is-open'); }
	}

	function toggleLang() {
		if (!langToggle) { return; }
		if (langToggle.getAttribute('aria-expanded') === 'true') {
			closeLang();
		} else {
			openLang();
		}
	}

	if (langToggle && langMenu) {
		langToggle.addEventListener('click', function (e) {
			e.stopPropagation();
			toggleLang();
		});
	}

	document.addEventListener('click', function (e) {
		if (langDropdown && !langDropdown.contains(e.target)) {
			closeLang();
		}
		if (header && navToggle && !header.contains(e.target) && navToggle.getAttribute('aria-expanded') === 'true') {
			closeNav();
		}
	});

	document.addEventListener('keydown', function (e) {
		if (e.key !== 'Escape') { return; }
		closeLang();
		closeNav();
	});

	/* ---------- Prayer-times modal ---------- */
	var modal = document.getElementById('prayerModal');
	if (!modal) { return; }

	var iframe = modal.querySelector('iframe');
	var closeBtn = modal.querySelector('.al-modal__close');
	var lastFocus = null;

	function openModal(e) {
		if (e) { e.preventDefault(); }
		closeNav();
		lastFocus = document.activeElement;
		if (iframe && !iframe.getAttribute('src')) {
			iframe.setAttribute('src', iframe.getAttribute('data-src')); // load lazily, only on first open
		}
		modal.hidden = false;
		document.body.classList.add('al-modal-open');
		closeBtn.focus();
	}

	function closeModal() {
		modal.hidden = true;
		document.body.classList.remove('al-modal-open');
		if (lastFocus && lastFocus.focus) { lastFocus.focus(); }
	}

	Array.prototype.forEach.call(document.querySelectorAll('[data-open-prayer]'), function (el) {
		el.addEventListener('click', openModal);
	});
	Array.prototype.forEach.call(modal.querySelectorAll('[data-close-prayer]'), function (el) {
		el.addEventListener('click', closeModal);
	});

	document.addEventListener('keydown', function (e) {
		if (modal.hidden) { return; }
		if (e.key === 'Escape') { closeModal(); return; }
		if (e.key === 'Tab') { // simple focus trap
			var f = modal.querySelectorAll('a[href], button:not([disabled]), iframe');
			if (!f.length) { return; }
			var first = f[0], last = f[f.length - 1];
			if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
			else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
		}
	});

	// Deep link: yoursite.de/#gebetszeiten opens the popup
	if (window.location.hash === '#gebetszeiten' || window.location.hash === '#prayer-times') {
		openModal();
	}
})();
