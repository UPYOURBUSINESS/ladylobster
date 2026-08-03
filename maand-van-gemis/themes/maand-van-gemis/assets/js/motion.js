/*!
 * Maand van Gemis — motion.js
 * Progressive enhancement voor beweging en menu-gedrag. < 4 kB, ongebundeld.
 * Zonder dit script of bij prefers-reduced-motion staat alles direct in beeld
 * en werkt het menu als gewone <details>-uitklap. Zie MOTION.md.
 */
(function () {
	"use strict";
	var root = document.documentElement;
	var reduce = window.matchMedia("(prefers-reduced-motion: reduce)");

	/* 1. Reveals + signatuur — alleen als beweging gewenst is. */
	if (!reduce.matches) {
		root.classList.add("js-motion");

		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (e) {
				if (e.isIntersecting) {
					e.target.classList.add("is-visible");
					io.unobserve(e.target); // speelt één keer af
				}
			});
		}, { rootMargin: "0px 0px -12% 0px", threshold: 0.15 });

		document.querySelectorAll("[data-reveal], .mvg-signature").forEach(function (el) {
			io.observe(el);
		});
	}

	/* 2. Header comprimeren — IntersectionObserver op sentinel, geen scroll-listener. */
	var header = document.querySelector(".mvg-header");
	var sentinel = document.querySelector(".mvg-header-sentinel");
	if (header && sentinel && "IntersectionObserver" in window) {
		new IntersectionObserver(function (entries) {
			header.classList.toggle("is-compact", !entries[0].isIntersecting);
		}, { threshold: 0 }).observe(sentinel);
	}

	/* 3. Sticky CTA-balk (mobiel): tonen vanaf 60% scrolldiepte, verbergen zodra
	      het formulier in beeld is. rAF-throttled scroll (passive), layout gecachet. */
	var bar = document.querySelector(".mvg-sticky-cta");
	if (bar) {
		var formInView = false;
		var target = document.querySelector("#aanmeldformulier, .mvg-form");
		if (target && "IntersectionObserver" in window) {
			new IntersectionObserver(function (entries) {
				formInView = entries[0].isIntersecting;
				if (formInView) bar.classList.remove("is-visible");
			}, { threshold: 0 }).observe(target);
		}
		var ticking = false;
		var onScroll = function () {
			if (ticking) return;
			ticking = true;
			requestAnimationFrame(function () {
				var max = document.documentElement.scrollHeight - window.innerHeight;
				var depth = max > 0 ? window.scrollY / max : 0;
				bar.classList.toggle("is-visible", depth >= 0.6 && !formInView);
				ticking = false;
			});
		};
		window.addEventListener("scroll", onScroll, { passive: true });
	}

	/* 4. Mobiel menu: <details> werkt zonder JS. JS voegt Escape, focus-trap en
	      scroll-lock toe. */
	var menuWrap = document.querySelector(".mvg-menu-wrap");
	if (menuWrap) {
		var summary = menuWrap.querySelector("summary");
		var panel = menuWrap.querySelector(".mvg-menu");
		var focusables = function () {
			return panel.querySelectorAll('a[href], button:not([disabled])');
		};
		menuWrap.addEventListener("toggle", function () {
			var open = menuWrap.open;
			document.body.classList.toggle("mvg-menu-open", open);
			if (open) {
				var first = focusables()[0];
				if (first) first.focus();
			}
		});
		document.addEventListener("keydown", function (e) {
			if (!menuWrap.open) return;
			if (e.key === "Escape") { menuWrap.open = false; summary.focus(); return; }
			if (e.key === "Tab") {
				var f = focusables();
				if (!f.length) return;
				var first = f[0], last = f[f.length - 1];
				if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
				else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
			}
		});
	}
})();
