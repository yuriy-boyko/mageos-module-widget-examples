/**
 * Filterable Grid widget of MageOS_WidgetExamples: shows the items that have a chosen value of every filter in use.
 * Plain JavaScript, no dependencies.
 */
(function () {
    'use strict';

    function all(root, selector) {
        return Array.prototype.slice.call(root.querySelectorAll(selector));
    }

    function update(root) {
        // the chosen values, per filter; a filter without a chosen value doesn't limit anything
        var chosen = all(root, '[data-mwe-filter]').map(function (filter) {
                return all(filter, '[aria-pressed="true"]').map(function (button) {
                    return button.getAttribute('data-mwe-value');
                });
            }).filter(function (values) {
                return values.length > 0;
            }),
            empty = root.querySelector('[data-mwe-empty]'),
            shown = 0;

        all(root, '[data-mwe-item]').forEach(function (item) {
            var own = item.getAttribute('data-values').split(' ');

            item.hidden = !chosen.every(function (values) {
                return values.some(function (value) {
                    return own.indexOf(value) !== -1;
                });
            });
            shown += item.hidden ? 0 : 1;
        });
        empty.textContent = shown ? '' : empty.getAttribute('data-text');
    }

    function start(root) {
        var filters = root.querySelector('[data-mwe-filters]');

        if (!filters || root.hasAttribute('data-mwe-started')) {
            return;
        }
        root.setAttribute('data-mwe-started', '');
        filters.hidden = false;
        filters.addEventListener('click', function (event) {
            var button = event.target.closest('[data-mwe-value]');

            if (button) {
                button.setAttribute('aria-pressed', String(button.getAttribute('aria-pressed') !== 'true'));
                update(root);
            }
        });
    }

    function init() {
        all(document, '[data-mwe-filter-grid]').forEach(start);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
}());
