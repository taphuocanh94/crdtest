// Webpack Imports
import Swiper from 'swiper';
import { Navigation, Pagination, Controller, Grid } from 'swiper/modules';
import * as bootstrap from 'bootstrap';

(function () {
	'use strict';

	// Focus input if Searchform is empty
	[].forEach.call(document.querySelectorAll('.search-form'), (el) => {
		el.addEventListener('submit', function (e) {
			var search = el.querySelector('input');
			if (search.value.length < 1) {
				e.preventDefault();
				search.focus();
			}
		});
	});

	// Initialize Popovers: https://getbootstrap.com/docs/5.0/components/popovers
	var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
	var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
		return new bootstrap.Popover(popoverTriggerEl, {
			trigger: 'focus',
		});
	});


	document.querySelector('#toggle-header-search-form-btn').addEventListener('click', function() {
		document.querySelector('#header-search-form').classList.toggle('d-lg-none');
	})

	const swiperEl = document.querySelector('.galleries-carousel');
	const swiperWrapperEl = swiperEl.querySelector('.swiper-wrapper');
	const originalSlides = swiperWrapperEl.querySelectorAll('.swiper-slide');
	const originalCount = originalSlides.length;
	const minSlides = 10;

	if (originalCount < minSlides) {
		let i = 0;
		while (swiperWrapperEl.children.length < minSlides) {
			const clone = originalSlides[i % originalCount].cloneNode(true);
			swiperWrapperEl.appendChild(clone);
			i++;
		}
	}

	var swiper = new Swiper(".galleries-carousel", {
		modules: [Grid, Controller, Navigation],

		slidesPerView: 1,
		grid: {
			rows: 1,
		},
		spaceBetween: 20,

		breakpoints: {
			// when window width is >= 480px
			768: {
				slidesPerView: 2,
				grid: {
					rows: 2,
				},
				spaceBetween: 20
			},
			// when window width is >= 1200px
			992: {
				slidesPerView: 4,
				grid: {
					rows: 2,
				},
				spaceBetween: 20
			}
		},
		pagination: {
			el: ".swiper-pagination",
			clickable: true,
		},
		navigation: {
			nextEl: ".swiper-button-next",
			prevEl: ".swiper-button-prev",
		},
	});
	
	new Swiper(".partner-logos-showcase", {
		modules: [Grid, Controller, Navigation],
		slidesPerView: 1,
		grid: {
			rows: 1,
		},
		spaceBetween: 20,

		breakpoints: {
			// when window width is >= 480px
			768: {
				slidesPerView: 2,
				grid: {
					rows: 2,
				},
				spaceBetween: 20
			},
			// when window width is >= 1200px
			992: {
				slidesPerView: 4,
				grid: {
					rows: 2,
				},
				spaceBetween: 20
			}
		},
		
		navigation: {
			nextEl: ".swiper-button-next",
			prevEl: ".swiper-button-prev",
		},
	});
})();
