// Racines de Demain – Back Office
document.addEventListener('DOMContentLoaded', function () {
    // ---- Menus déroulants (langue, compte) : se ferment au clic à côté ou avec Échap
    var dropdowns = document.querySelectorAll('.lang-switch, .user-menu');
    document.addEventListener('click', function (ev) {
        dropdowns.forEach(function (d) { if (!d.contains(ev.target)) { d.open = false; } });
    });

    // ---- Menu latéral sur mobile
    var sidebar = document.getElementById('sidebar');
    var overlay = document.querySelector('.overlay');
    var menuBtn = document.querySelector('[data-menu-open]');
    function toggleMenu(open) {
        sidebar.classList.toggle('open', open);
        overlay.hidden = !open;
        menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open) { sidebar.querySelector('[data-menu-close]').focus(); } else { menuBtn.focus(); }
    }
    menuBtn.addEventListener('click', function () { toggleMenu(true); });
    document.querySelectorAll('[data-menu-close]').forEach(function (b) {
        b.addEventListener('click', function () { toggleMenu(false); });
    });

    document.addEventListener('keydown', function (ev) {
        if (ev.key !== 'Escape') { return; }
        dropdowns.forEach(function (d) {
            if (d.open) { d.open = false; d.querySelector('summary').focus(); }
        });
        if (sidebar.classList.contains('open')) { toggleMenu(false); }
    });

    // ---- Messages : un succès disparaît après 5 secondes, sauf si la souris ou le focus est dessus
    document.querySelectorAll('.toast').forEach(function (toast) {
        var timer = null;
        function close() {
            toast.classList.add('leaving');
            setTimeout(function () { toast.remove(); }, 250);
        }
        function start() { timer = setTimeout(close, 5000); }
        function stop() { clearTimeout(timer); }
        toast.querySelector('[data-toast-close]').addEventListener('click', close);
        if (toast.classList.contains('toast-success')) {
            start();
            toast.addEventListener('mouseenter', stop);
            toast.addEventListener('mouseleave', start);
            toast.addEventListener('focusin', stop);
            toast.addEventListener('focusout', start);
        }
    });

    // ---- Filtres : le nombre de lignes par page s'applique dès qu'il change
    document.querySelectorAll('[data-autosubmit]').forEach(function (select) {
        select.addEventListener('change', function () { select.form.requestSubmit(); });
    });

    // ---- Actions groupées : tout cocher, nombre de cases cochées, boutons actifs s'il y en a au moins une
    var bulk = document.getElementById('bulk');
    var boxes = document.querySelectorAll('input[name="ids[]"]');
    function checked() { return document.querySelectorAll('input[name="ids[]"]:checked').length; }
    // Remplace {n} et {status} dans un texte déjà traduit par PHP
    function fillBulk(text) {
        if (!bulk) { return text; }
        var status = bulk.elements.statut;
        return text.replace('{n}', checked()).replace('{status}', function () {
            return status.options[status.selectedIndex].text;
        });
    }
    if (bulk) {
        var all = bulk.querySelector('[data-check-all]');
        var count = bulk.querySelector('[data-bulk-count]');
        var refresh = function () {
            var n = checked();
            all.checked = n === boxes.length;
            all.indeterminate = n > 0 && n < boxes.length;
            count.textContent = fillBulk(count.dataset.bulkCount);
            bulk.querySelectorAll('button').forEach(function (b) { b.disabled = n === 0; });
        };
        all.addEventListener('change', function () {
            boxes.forEach(function (b) { b.checked = all.checked; });
            refresh();
        });
        boxes.forEach(function (b) { b.addEventListener('change', refresh); });
        window.addEventListener('pageshow', refresh);   // retour arrière : le navigateur garde les cases cochées
        refresh();
    }

    // ---- Confirmation : le formulaire (ou le bouton cliqué) porte « data-confirm »
    var modal = document.getElementById('confirm');
    var okBtn = modal.querySelector('[data-confirm-ok]');
    var pending = null;   // formulaire et bouton en attente de réponse

    document.addEventListener('submit', function (ev) {
        var form = ev.target;
        var button = ev.submitter;
        var source = button && button.dataset.confirm ? button : form;
        if (!source.dataset.confirm || form.dataset.confirmed === '1') { return; }
        ev.preventDefault();

        pending = { form: form, button: button };
        modal.querySelector('[data-confirm-text]').textContent = fillBulk(source.dataset.confirm);
        // Une suppression est rouge et « définitive » ; les autres actions sont vertes.
        var danger = !button || button.classList.contains('btn-danger');
        modal.querySelector('[data-confirm-warning]').hidden = !danger;
        modal.classList.toggle('modal-danger', danger);
        okBtn.className = danger ? 'btn btn-danger' : 'btn';
        okBtn.textContent = button ? button.textContent.trim() : okBtn.textContent;
        modal.showModal();
    });
    okBtn.addEventListener('click', function () {
        var p = pending;
        modal.close();
        p.form.dataset.confirmed = '1';
        p.form.requestSubmit(p.button);   // garde le nom et la valeur du bouton cliqué
        delete p.form.dataset.confirmed;
    });
    modal.querySelector('[data-confirm-cancel]').addEventListener('click', function () { modal.close(); });
    modal.addEventListener('click', function (ev) {
        if (ev.target === modal) { modal.close(); }   // clic sur le fond
    });
});
