/**
 * Countdown widget of MageOS_WidgetExamples: keeps the time rendered by the server running, and shows the "over"
 * text (or hides the widget) at the end. Also the "js" preview option in etc/widget.xml, so it runs in the stage preview
 * of Page Builder, where it is loaded after the widget's HTML. Plain JavaScript, no dependencies.
 */
(function () {
    'use strict';

    function pad(value) {
        return value < 10 ? '0' + value : String(value);
    }

    /** @returns {boolean} false when the countdown is over */
    function render(root) {
        var end = parseInt(root.getAttribute('data-end'), 10) * 1000,
            left = Math.floor((end - Date.now()) / 1000),
            clock = root.querySelector('.mwe-countdown__clock'),
            ended = root.querySelector('[data-mwe-ended]'),
            values = {
                days: Math.floor(left / 86400),
                hours: Math.floor(left % 86400 / 3600),
                minutes: Math.floor(left % 3600 / 60),
                seconds: left % 60
            };

        if (!(left > 0)) {
            if (clock) {
                clock.hidden = true;
            }
            if (ended) {
                ended.hidden = false;
            } else {
                root.hidden = true;
            }

            return false;
        }
        Array.prototype.forEach.call(root.querySelectorAll('[data-mwe-unit]'), function (element) {
            var unit = element.getAttribute('data-mwe-unit');

            element.textContent = unit === 'days' ? String(values.days) : pad(values[unit]);
        });

        return true;
    }

    function start(root) {
        var timer;

        if (root.hasAttribute('data-mwe-started')) {
            return;
        }
        root.setAttribute('data-mwe-started', '');
        if (render(root)) {
            timer = window.setInterval(function () {
                if (!render(root)) {
                    window.clearInterval(timer);
                }
            }, 1000);
        }
    }

    function init() {
        Array.prototype.forEach.call(document.querySelectorAll('[data-mwe-countdown]'), start);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
}());
