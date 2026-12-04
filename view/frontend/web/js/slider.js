/**
 * Sliders of MageOS_WidgetExamples.
 *
 * The widget templates render a CSS scroll-snap track: without this script the first slide (or slides) show and the
 * track can be swiped. This script adds the arrows, the dots, keyboard keys, loop and autoplay. Plain JavaScript, no
 * dependencies, so it works with Hyvä and Luma alike.
 *
 * Markup: [data-mwe-slider] (data-loop="1", data-autoplay="<ms>") > [data-mwe-track] > slides,
 * plus optional [data-mwe-prev], [data-mwe-next] and [data-mwe-dot="<index>"] buttons.
 */
(function () {
    'use strict';

    var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function Slider(root) {
        this.root = root;
        this.track = root.querySelector('[data-mwe-track]');
        this.slides = Array.prototype.slice.call(this.track.children);
        this.dots = Array.prototype.slice.call(root.querySelectorAll('[data-mwe-dot]'));
        this.prev = root.querySelector('[data-mwe-prev]');
        this.next = root.querySelector('[data-mwe-next]');
        this.loop = root.getAttribute('data-loop') === '1';
        this.interval = parseInt(root.getAttribute('data-autoplay') || '0', 10) || 0;
        this.paused = false;
        this.timer = null;
        this.frame = 0;

        this.bind();
        this.update();
        this.startAutoplay();
        root.classList.add('is-ready');
    }

    /** Distance from one slide to the next (slide width plus gap) */
    Slider.prototype.step = function () {
        var first = this.slides[0],
            second = this.slides[1];

        return second ? second.offsetLeft - first.offsetLeft : this.track.clientWidth;
    };

    /** Number of positions: slides minus the ones visible at once, plus one */
    Slider.prototype.pageCount = function () {
        var step = this.step(),
            perView = step > 0 ? Math.max(1, Math.round(this.track.clientWidth / step)) : 1;

        return Math.max(1, this.slides.length - perView + 1);
    };

    Slider.prototype.current = function () {
        var step = this.step();

        return step > 0 ? Math.round(this.track.scrollLeft / step) : 0;
    };

    Slider.prototype.goTo = function (index) {
        var count = this.pageCount();

        if (index < 0) {
            index = this.loop ? count - 1 : 0;
        } else if (index > count - 1) {
            index = this.loop ? 0 : count - 1;
        }
        this.track.scrollTo({left: index * this.step(), behavior: reducedMotion ? 'auto' : 'smooth'});
    };

    /** Dots, arrows and slide visibility for the current position */
    Slider.prototype.update = function () {
        var count = this.pageCount(),
            index = Math.min(this.current(), count - 1),
            step = this.step(),
            perView = step > 0 ? Math.max(1, Math.round(this.track.clientWidth / step)) : 1;

        this.dots.forEach(function (dot, dotIndex) {
            var active = dotIndex === index;

            dot.hidden = dotIndex >= count;
            dot.classList.toggle('is-active', active);
            if (active) {
                dot.setAttribute('aria-current', 'true');
            } else {
                dot.removeAttribute('aria-current');
            }
        });
        if (this.prev) {
            this.prev.disabled = !this.loop && index === 0;
        }
        if (this.next) {
            this.next.disabled = !this.loop && index >= count - 1;
        }
        this.root.classList.toggle('is-static', count < 2);
        // slides out of view are hidden from screen readers and the keyboard
        this.slides.forEach(function (slide, slideIndex) {
            var visible = slideIndex >= index && slideIndex < index + perView;

            slide.toggleAttribute('inert', !visible);
            slide.setAttribute('aria-hidden', visible ? 'false' : 'true');
        });
    };

    Slider.prototype.scheduleUpdate = function () {
        var self = this;

        if (!this.frame) {
            this.frame = window.requestAnimationFrame(function () {
                self.frame = 0;
                self.update();
            });
        }
    };

    Slider.prototype.bind = function () {
        var self = this,
            pause = function () {
                self.paused = true;
            },
            resume = function () {
                self.paused = false;
            };

        if (this.prev) {
            this.prev.addEventListener('click', function () {
                self.goTo(self.current() - 1);
            });
        }
        if (this.next) {
            this.next.addEventListener('click', function () {
                self.goTo(self.current() + 1);
            });
        }
        this.dots.forEach(function (dot) {
            dot.addEventListener('click', function () {
                self.goTo(parseInt(dot.getAttribute('data-mwe-dot'), 10) || 0);
            });
        });
        this.track.addEventListener('keydown', function (event) {
            if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
                event.preventDefault();
                self.goTo(self.current() + (event.key === 'ArrowLeft' ? -1 : 1));
            }
        });
        this.track.addEventListener('scroll', function () {
            self.scheduleUpdate();
        }, {passive: true});
        window.addEventListener('resize', function () {
            self.scheduleUpdate();
        });

        // autoplay waits while the visitor looks at or uses the slider, and while the tab is hidden
        this.root.addEventListener('mouseenter', pause);
        this.root.addEventListener('mouseleave', resume);
        this.root.addEventListener('focusin', pause);
        this.root.addEventListener('focusout', resume);
        this.root.addEventListener('touchstart', pause, {passive: true});
    };

    Slider.prototype.startAutoplay = function () {
        var self = this;

        if (!this.interval || reducedMotion || this.slides.length < 2) {
            return;
        }
        this.timer = window.setInterval(function () {
            if (!self.paused && !document.hidden) {
                self.goTo(self.current() + 1);
            }
        }, Math.max(2000, this.interval));
    };

    function init() {
        Array.prototype.forEach.call(document.querySelectorAll('[data-mwe-slider]:not(.is-ready)'), function (root) {
            if (root.querySelector('[data-mwe-track]')) {
                new Slider(root); // eslint-disable-line no-new
            }
        });
    }

    window.mageosWidgetExamplesSlider = {init: init};
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
}());
