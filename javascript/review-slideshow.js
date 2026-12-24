(function () {
	"use strict";

	function initReviewSlideshow() {
		var container = document.querySelector(".fadein");
		if (!container) {
			return;
		}

		var slides = container.querySelectorAll(".review-slide");
		if (!slides.length) {
			return;
		}

		var prefersReducedMotion = window.matchMedia(
			"(prefers-reduced-motion: reduce)"
		).matches;

		slides.forEach(function (slide, index) {
			slide.classList.toggle("is-active", index === 0);
		});

		if (prefersReducedMotion || slides.length === 1) {
			return;
		}

		var currentIndex = 0;
		var intervalMs = 9000;

		setInterval(function () {
			slides[currentIndex].classList.remove("is-active");
			currentIndex = (currentIndex + 1) % slides.length;
			slides[currentIndex].classList.add("is-active");
		}, intervalMs);
	}

	if (document.readyState === "loading") {
		document.addEventListener("DOMContentLoaded", initReviewSlideshow);
	} else {
		initReviewSlideshow();
	}
})();
