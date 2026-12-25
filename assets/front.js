(function () {
    function init(root) {
        root.querySelectorAll('.cv-gallery').forEach(function (gallery) {
            gallery.querySelectorAll('.cv-thumbs button').forEach(function (button) {
                button.onclick = function () {
                    var main = gallery.querySelector('.cv-main-image');
                    main.removeAttribute('srcset');
                    main.src = button.dataset.full;
                };
            });
        });

        root.querySelectorAll('.cv-group').forEach(function (group) {
            var buttons = group.querySelectorAll('button');
            function select(chosen) {
                buttons.forEach(function (b) { b.setAttribute('aria-pressed', b === chosen); });
                group.querySelector('[data-cv-label]').textContent = chosen.dataset.value;
            }
            buttons.forEach(function (b) { b.onclick = function () { select(b); }; });
            select(buttons[0]);
        });
    }

    init(document);

    // Re-run when Elementor redraws a widget in the editor.
    if (window.jQuery) {
        jQuery(window).on('elementor/frontend/init', function () {
            elementorFrontend.hooks.addAction('frontend/element_ready/global', function ($element) {
                init($element[0]);
            });
        });
    }
})();
