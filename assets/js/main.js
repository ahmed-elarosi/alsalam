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

	/* ---------- Prayer-times modal ---------- */
	var modal = document.getElementById('prayerModal');
	if (!modal) { return; }

	var iframe = modal.querySelector('iframe');
	var closeBtn = modal.querySelector('.al-modal__close');
	var lastFocus = null;

	function openModal(e) {
		if (e) { e.preventDefault(); }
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
