/* Puente jQuery hacia Bootstrap 5.
   Beagle llama .tooltip() / .popover() y usa data-toggle.
   Bootstrap 5 escucha data-bs-* y no registra esos plugins en jQuery. */
(function ($) {
    'use strict';

    function mirror(from, to) {
        document.querySelectorAll('[' + from + ']').forEach(function (el) {
            if (!el.hasAttribute(to)) {
                el.setAttribute(to, el.getAttribute(from));
            }
        });
    }

    mirror('data-toggle', 'data-bs-toggle');
    mirror('data-target', 'data-bs-target');
    mirror('data-dismiss', 'data-bs-dismiss');
    mirror('data-parent', 'data-bs-parent');
    mirror('data-placement', 'data-bs-placement');

    if (!window.bootstrap || !$) {
        return;
    }

    function plugin(name, Ctor) {
        if (!Ctor) {
            return;
        }
        $.fn[name] = function (option) {
            return this.each(function () {
                if (typeof option === 'string') {
                    var current = Ctor.getInstance(this);
                    if (current && typeof current[option] === 'function') {
                        current[option]();
                    }
                    return;
                }
                Ctor.getOrCreateInstance(this, option && typeof option === 'object' ? option : {});
            });
        };
    }

    plugin('tooltip', window.bootstrap.Tooltip);
    plugin('popover', window.bootstrap.Popover);
    plugin('tab', window.bootstrap.Tab);
    plugin('modal', window.bootstrap.Modal);
    plugin('dropdown', window.bootstrap.Dropdown);
    plugin('collapse', window.bootstrap.Collapse);
    plugin('alert', window.bootstrap.Alert);
}(window.jQuery));
