import $ from "jquery";
window.$ = window.jQuery = $;

// fonts.js
import "@fontsource/merriweather";
import "@fontsource/manrope";

import "@fontsource/merriweather/400.css";
import "@fontsource/merriweather/500.css";
import "@fontsource/merriweather/600.css";
import "@fontsource/merriweather/700.css";
import "@fontsource/merriweather/800.css";
import "@fontsource/manrope/400.css";
import "@fontsource/manrope/500.css";
import "@fontsource/manrope/600.css";
import "@fontsource/manrope/700.css";
import "@fontsource/manrope/800.css";

import "swiper/css";
import "swiper/css/pagination";

import Swiper from "swiper/bundle";

import GLightbox from "glightbox";
import "glightbox/dist/css/glightbox.css";

const lightbox = GLightbox({
    touchNavigation: true,
});

const swiper = new Swiper(".reviewSwiper", {
    direction: "vertical",
    loop: true,
    autoplay: {
        delay: 5000,
        disableOnInteraction: true,
    },
    pagination: {
        el: ".swiper-pagination",
        clickable: true,
    },
});

var swiperProd = new Swiper(".productCarousel", {
    spaceBetween: 0,
    centeredSlides: true,
    loop: true,
    autoplay: {
        delay: 2500,
        disableOnInteraction: false,
    },
    pagination: {
        el: ".swiper-pagination",
        clickable: true,
    },

    breakpoints: {
        // телефоны (до 700px)
        0: {
            slidesPerView: 1,
        },
        // планшеты (от 700 до 1200px)
        700: {
            slidesPerView: 2,
        },
        // ПК (от 1200px и выше)
        1200: {
            slidesPerView: 3,
        },
    },
});

document.getElementById("menuToggle").addEventListener("click", () => {
    const toggle = document.getElementById("menuToggle");
    const menu = document.getElementById("menu");
    toggle.classList.toggle("active");
    menu.classList.toggle("show");
});

jQuery(document).ready(function ($) {
    $(".accordion-item").each(function () {
        if (!$(this).hasClass("active")) {
            $(this).find(".accordion-content").hide();
        }
    });

    $(".accordion-item").on("click", function () {
        const $item = $(this).closest(".accordion-item");
        const isActive = $item.hasClass("active");

        $(".accordion-item")
            .not($item)
            .removeClass("active")
            .find(".accordion-content")
            .hide();

        if (isActive) {
            $item.removeClass("active");
            $item.find(".accordion-content").hide();
        } else {
            $item.addClass("active");
            $item.find(".accordion-content").show();
        }
    });
});

document.addEventListener("DOMContentLoaded", function () {
    const tabButtons = document.querySelectorAll(".tab-title");
    const tabsPanels = document.querySelectorAll(".tabs-panel");

    tabButtons.forEach((button) => {
        button.addEventListener("click", function () {
            tabButtons.forEach((btn) => {
                btn.setAttribute("aria-selected", "false");
            });

            this.setAttribute("aria-selected", "true");

            tabsPanels.forEach((panel) => {
                panel.classList.add("tabs-panel--hidden");
            });

            const tabIndex = this.getAttribute("data-tab-index");
            const activePanel = document.querySelector(
                `.tabs-panel[data-tab-index="${tabIndex}"]`
            );
            if (activePanel) {
                activePanel.classList.remove("tabs-panel--hidden");
            }
        });
    });
});

document.querySelectorAll(".filter__label.toggle").forEach((label) => {
    label.addEventListener("click", () => {
        const buttons = label.nextElementSibling;
        const arrow = label.querySelector(".arrow");
        buttons.style.display =
            buttons.style.display === "flex" ? "none" : "flex";
        arrow.classList.toggle("active");
    });
});

document.querySelectorAll(".filter__btn").forEach((button) => {
    button.addEventListener("click", () => {
        button.classList.toggle("active");
    });
});

document.querySelector(".filter__reset").addEventListener("click", () => {
    document.querySelectorAll(".filter__btn.active").forEach((el) => {
        el.classList.remove("active");
    });

    document.querySelectorAll(".filter__label.toggle").forEach((label) => {
        const buttons = label.nextElementSibling;
        const arrow = label.querySelector(".arrow");

        buttons.style.display = "none";
        arrow.classList.remove("active");
    });
});

jQuery(document).ready(function ($) {
    $(".filterButton").click(function () {
        $(".filter__form").toggleClass("disable");
    });
    $(".closeFilter").click(function () {
        $(".filter__form").addClass("disable");
    });
    $(".closeFilter").click(function () {
        $(".filter__form").addClass("disable");
    });
});
