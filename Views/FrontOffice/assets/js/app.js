// Racines de Demain – Front Office : confirmations + contrôle de saisie côté client
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (ev) {
            if (!window.confirm(form.dataset.confirm)) { ev.preventDefault(); }
        });
    });

    ['annonce-form', 'proposition-form'].forEach(function (id) {
        var form = document.getElementById(id);
        if (!form) { return; }

        form.addEventListener('submit', function (ev) {
            var valid = true;
            form.querySelectorAll('.error.js').forEach(function (n) { n.remove(); });

            form.querySelectorAll('input, textarea, select').forEach(function (field) {
                if (field.type === 'file' || field.type === 'hidden') { return; }
                var value = field.value.trim();
                var label = field.dataset.label || 'Ce champ';
                var message = '';

                if (field.required && value === '') {
                    message = label + ' est obligatoire.';
                } else if (value !== '' && field.minLength > 0 && value.length < field.minLength) {
                    message = label + ' doit contenir au moins ' + field.minLength + ' caractères.';
                } else if (field.maxLength > 0 && value.length > field.maxLength) {
                    message = label + ' ne doit pas dépasser ' + field.maxLength + ' caractères.';
                } else if (field.type === 'number' && value !== '' && (Number(value) <= 0 || Number(value) > Number(field.max || Infinity))) {
                    message = label + ' doit être comprise entre 0 et ' + field.max + '.';
                }

                if (message) {
                    valid = false;
                    var small = document.createElement('small');
                    small.className = 'error js';
                    small.textContent = message;
                    field.insertAdjacentElement('afterend', small);
                }
            });

            if (!valid) { ev.preventDefault(); }
        });
    });
});
