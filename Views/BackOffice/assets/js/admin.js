// Racines de Demain – Back Office : confirmations avant les actions sensibles
document.addEventListener('DOMContentLoaded', function () {
    // Sélecteur de langue : se ferme au clic à côté ou avec Échap
    var langSwitch = document.querySelector('.lang-switch');
    if (langSwitch) {
        document.addEventListener('click', function (ev) {
            if (!langSwitch.contains(ev.target)) { langSwitch.open = false; }
        });
        document.addEventListener('keydown', function (ev) {
            if (ev.key === 'Escape') { langSwitch.open = false; }
        });
    }

    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (ev) {
            if (!window.confirm(form.dataset.confirm)) { ev.preventDefault(); }
        });
    });
});
