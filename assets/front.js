document.querySelectorAll('.cv-thumbs button').forEach(function (button) {
    button.addEventListener('click', function () {
        var main = document.getElementById('cv-main-image');
        main.removeAttribute('srcset');
        main.src = button.dataset.full;
    });
});

document.querySelectorAll('.cv-group').forEach(function (group) {
    var buttons = group.querySelectorAll('button');
    function select(chosen) {
        buttons.forEach(function (b) { b.setAttribute('aria-pressed', b === chosen); });
        group.querySelector('[data-cv-label]').textContent = chosen.dataset.value;
    }
    buttons.forEach(function (b) { b.addEventListener('click', function () { select(b); }); });
    select(buttons[0]);
});
