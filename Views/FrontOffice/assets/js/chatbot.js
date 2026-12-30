// Racines de Demain – widget du chatbot : envoi des questions en AJAX (fetch) et affichage des réponses.
// Sécurité : tout texte est affiché avec textContent (jamais innerHTML), donc aucun HTML n'est interprété.
document.addEventListener('DOMContentLoaded', function () {
    var widget = document.getElementById('chatbot');
    if (!widget) { return; }

    var bouton = widget.querySelector('.chatbot-toggle');
    var panneau = widget.querySelector('.chatbot-panel');
    var fermer = widget.querySelector('.chatbot-close');
    var liste = widget.querySelector('.chatbot-messages');
    var form = widget.querySelector('.chatbot-form');
    var champ = form.querySelector('textarea');
    var envoyer = form.querySelector('.chatbot-send');
    var effacer = form.querySelector('.chatbot-clear');
    var enCours = false;

    function ouvrir(oui) {
        panneau.hidden = !oui;
        bouton.setAttribute('aria-expanded', oui ? 'true' : 'false');
        if (oui) {
            liste.scrollTop = liste.scrollHeight;
            if (!champ.disabled) { champ.focus(); }
        } else {
            bouton.focus();
        }
    }

    // Ajoute une bulle (classe « user » ou « bot ») et descend en bas de la liste.
    function ajouter(texte, classe) {
        var p = document.createElement('p');
        p.className = 'chatbot-msg ' + classe;
        p.textContent = texte;
        liste.appendChild(p);
        liste.scrollTop = liste.scrollHeight;
        return p;
    }

    // Liens vers les annonces citées, placés après la bulle du bot. Titre et url viennent du serveur (url()).
    function ajouterLiens(liens, apres) {
        if (!Array.isArray(liens) || liens.length === 0) { return; }
        var ul = document.createElement('ul');
        ul.className = 'chatbot-liens';
        ul.setAttribute('aria-label', widget.dataset.linksLabel);
        liens.forEach(function (lien) {
            var li = document.createElement('li');
            var a = document.createElement('a');
            a.href = lien.url;
            a.textContent = lien.titre;   // textContent : un titre avec du HTML reste du texte
            li.appendChild(a);
            ul.appendChild(li);
        });
        liste.insertBefore(ul, apres.nextSibling);   // juste après la bulle du bot
        liste.scrollTop = liste.scrollHeight;
    }

    // Pendant l'attente : boutons bloqués, pour éviter les doubles envois.
    function bloquer(oui) {
        enCours = oui;
        envoyer.disabled = oui;
        effacer.disabled = oui;
        liste.setAttribute('aria-busy', oui ? 'true' : 'false');
    }

    // Envoie un POST (le FormData contient le jeton CSRF) et renvoie la réponse JSON.
    function poster(url, donnees) {
        return fetch(url, { method: 'POST', body: donnees, credentials: 'same-origin' })
            .then(function (r) { return r.json(); });
    }

    bouton.addEventListener('click', function () { ouvrir(panneau.hidden); });
    fermer.addEventListener('click', function () { ouvrir(false); });
    document.addEventListener('keydown', function (ev) {
        if (ev.key === 'Escape' && !panneau.hidden) { ouvrir(false); }
    });

    form.addEventListener('submit', function (ev) {
        ev.preventDefault();
        var question = champ.value.trim();
        if (question === '' || enCours) { return; }

        var donnees = new FormData(form);   // contient « csrf » et « message »
        ajouter(question, 'user');
        champ.value = '';
        var attente = ajouter('…', 'bot attente');
        bloquer(true);

        poster(widget.dataset.url, donnees)
            .then(function (data) {
                if (data.ok) {
                    attente.textContent = data.reply;
                    attente.className = 'chatbot-msg bot';
                    ajouterLiens(data.liens, attente);
                } else {
                    throw { serveur: data.error };
                }
            })
            .catch(function (err) {
                // Message traduit du serveur s'il existe, sinon message générique (réseau coupé, réponse non JSON…).
                attente.textContent = (err && typeof err.serveur === 'string') ? err.serveur : widget.dataset.error;
                attente.className = 'chatbot-msg bot erreur';
                if (champ.value === '') { champ.value = question; }   // le visiteur peut réessayer
            })
            .then(function () {
                bloquer(false);
                champ.focus();
            });
    });

    // Entrée = envoyer ; Maj + Entrée = retour à la ligne.
    champ.addEventListener('keydown', function (ev) {
        if (ev.key === 'Enter' && !ev.shiftKey && !ev.isComposing) {
            ev.preventDefault();
            if (form.requestSubmit) { form.requestSubmit(); } else { envoyer.click(); }
        }
    });

    // Questions rapides : data-question contient exactement la traduction (t()), sans autre caractère.
    widget.querySelectorAll('.chatbot-suggestion').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (enCours || champ.disabled) { return; }
            champ.value = btn.dataset.question;
            if (form.requestSubmit) { form.requestSubmit(); } else { envoyer.click(); }
        });
    });

    effacer.addEventListener('click', function () {
        if (enCours) { return; }
        var donnees = new FormData();
        donnees.append('csrf', form.querySelector('input[name="csrf"]').value);
        bloquer(true);
        poster(widget.dataset.clearUrl, donnees)
            .then(function (data) {
                if (!data.ok) { throw new Error(); }
                liste.querySelectorAll('.chatbot-msg:not(.accueil), .chatbot-liens').forEach(function (n) { n.remove(); });
            })
            .catch(function () { ajouter(widget.dataset.error, 'bot erreur'); })
            .then(function () { bloquer(false); });
    });
});
