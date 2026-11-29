// Racines de Demain – Back Office : confirmations avant les actions sensibles
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (ev) {
            if (!window.confirm(form.dataset.confirm)) { ev.preventDefault(); }
        });
    });
});
