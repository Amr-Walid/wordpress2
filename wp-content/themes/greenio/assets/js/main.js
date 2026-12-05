/**
 * Greenio theme front-end interactions.
 * Vanilla JS — no dependencies.
 */
(function () {
	'use strict';

	document.addEventListener('DOMContentLoaded', function () {

		/* ---------- Hero slider ---------- */
		var slides = Array.prototype.slice.call(document.querySelectorAll('.hero-slide'));
		var dots   = Array.prototype.slice.call(document.querySelectorAll('.hero-dots button'));
		var prev   = document.querySelector('.hero-arrow.prev');
		var next   = document.querySelector('.hero-arrow.next');
		var current = 0;
		var timer   = null;

		function showSlide(i) {
			if (!slides.length) return;
			current = (i + slides.length) % slides.length;
			slides.forEach(function (s, idx) { s.classList.toggle('active', idx === current); });
			dots.forEach(function (d, idx) { d.classList.toggle('active', idx === current); });
		}
		function nextSlide() { showSlide(current + 1); }
		function startAuto() { if (slides.length > 1) { timer = setInterval(nextSlide, 6000); } }
		function stopAuto() { if (timer) { clearInterval(timer); timer = null; } }

		if (next) next.addEventListener('click', function () { stopAuto(); nextSlide(); startAuto(); });
		if (prev) prev.addEventListener('click', function () { stopAuto(); showSlide(current - 1); startAuto(); });
		dots.forEach(function (d) {
			d.addEventListener('click', function () {
				stopAuto();
				showSlide(parseInt(d.getAttribute('data-dot'), 10));
				startAuto();
			});
		});
		startAuto();

		/* ---------- Mobile menu toggle ---------- */
		var toggle = document.querySelector('.menu-toggle');
		var menu   = document.querySelector('.main-nav .primary-menu');
		if (toggle && menu) {
			toggle.addEventListener('click', function () {
				var open = menu.classList.toggle('open');
				toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			});
		}

		/* ---------- Testimonials carousel (pages of 2) ---------- */
		var testiCards = Array.prototype.slice.call(document.querySelectorAll('.testi-card'));
		var testiDots  = Array.prototype.slice.call(document.querySelectorAll('.testi-dots button'));
		var perPage = 2;
		function showTestiPage(page) {
			testiCards.forEach(function (c, idx) {
				var show = idx >= page * perPage && idx < (page + 1) * perPage;
				c.style.display = show ? '' : 'none';
			});
			testiDots.forEach(function (d, idx) { d.classList.toggle('active', idx === page); });
		}
		testiDots.forEach(function (d) {
			d.addEventListener('click', function () {
				showTestiPage(parseInt(d.getAttribute('data-tdot'), 10));
			});
		});
		if (testiDots.length) { showTestiPage(0); }

		/* ---------- Smooth-scroll for in-page anchors ---------- */
		document.querySelectorAll('a[href^="#"]').forEach(function (a) {
			a.addEventListener('click', function (e) {
				var id = a.getAttribute('href');
				if (id.length > 1) {
					var el = document.querySelector(id);
					if (el) { e.preventDefault(); el.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
				}
			});
		});
	});
})();
