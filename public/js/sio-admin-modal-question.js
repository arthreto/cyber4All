/**
 * Modal « Nouvelle question » du formulaire d'un quiz
 *
 * @author Arthur
 */
(function () {
    'use strict';

    var FERMER = 'sio-question:fermer';
    var ENREGISTREE = 'sio-question:enregistree';
    var CSRF = 'sio-question:csrf';

    // Page affichée dans le modal

    if (document.body.classList.contains('sio-admin-modal')) {
        if (window.parent === window) {
            return;
        }

        var prevenir = function (message) {
            window.parent.postMessage(message, window.location.origin);
        };

        // Transmet le nouveau jeton CSRF à la page du quiz
        if (document.body.dataset.csrfNom) {
            prevenir({ type: CSRF, nom: document.body.dataset.csrfNom, valeur: document.body.dataset.csrfValeur });
        }

        // Transmet la question enregistrée
        var enregistree = document.getElementById('question-enregistree');
        if (enregistree) {
            prevenir({ type: ENREGISTREE, question: JSON.parse(enregistree.dataset.question) });
        }

        // « Annuler » et Échap ferment le modal
        document.addEventListener('click', function (evenement) {
            if (evenement.target.closest('[data-modal-fermer]')) {
                prevenir({ type: FERMER });
            }
        });

        document.addEventListener('keydown', function (evenement) {
            if (evenement.key === 'Escape') {
                prevenir({ type: FERMER });
            }
        });

        return;
    }

    // Page du quiz

    var lien = document.querySelector('[data-modal-question]');
    var dialog = document.getElementById('modal-question');

    if (!lien || !dialog || typeof dialog.showModal !== 'function') {
        return;
    }

    var cadre = dialog.querySelector('iframe');
    var formulaireQuiz = document.querySelector('.sio-admin .glossary-form__form');

    // Message affiché quand le quiz est complet
    var messageLimite = document.createElement('p');
    messageLimite.className = 'sio-admin__erreur';
    messageLimite.setAttribute('role', 'alert');
    messageLimite.hidden = true;
    lien.after(messageLimite);

    document.addEventListener('change', function (evenement) {
        if (evenement.target.matches('input[name="questions[]"]')) {
            messageLimite.hidden = true;
        }
    });

    // Ouverture
    lien.addEventListener('click', function (evenement) {
        evenement.preventDefault();

        // La question prend le thème du quiz : un thème doit être coché
        var themeCoche = document.querySelector('input[name="id_theme"]:checked');
        if (!themeCoche) {
            var premierTheme = document.querySelector('input[name="id_theme"]');
            if (premierTheme) {
                premierTheme.reportValidity();
            }
            return;
        }

        // Quiz complet : pas de nouvelle question
        var champNombre = document.getElementById('champ-nb-question');
        var max = champNombre ? parseInt(champNombre.value, 10) || 0 : 0;
        var cochees = document.querySelectorAll('input[name="questions[]"]:checked:not(:disabled)').length;
        if (max > 0 && cochees >= max) {
            messageLimite.textContent = 'Ce quiz a déjà ses ' + max + ' questions : décochez-en une pour en créer une nouvelle.';
            messageLimite.hidden = false;
            return;
        }
        messageLimite.hidden = true;

        var adresse = new URL(lien.href);
        adresse.searchParams.set('modal', '1');

        // Thème du quiz imposé, titre du quiz en cours affiché dans le modal
        adresse.searchParams.set('id_theme', themeCoche.value);
        var champTitre = document.getElementById('champ-titre');
        if (champTitre && champTitre.value.trim() !== '') {
            adresse.searchParams.set('quiz_titre', champTitre.value.trim());
        }

        cadre.src = adresse.href;
        dialog.showModal();
    });

    // Fermeture
    dialog.querySelector('[data-modal-fermer]').addEventListener('click', function () {
        dialog.close();
    });

    // Modal fermé : on vide l'iframe
    dialog.addEventListener('close', function () {
        cadre.src = 'about:blank';
        lien.focus();
    });

    // Ajout de la question enregistrée dans « Dans ce quiz »
    function ajouterQuestion(question) {
        var liste = document.querySelector('.sio-admin__questions--quiz');
        var id = String(question.id);

        // Déjà présente : on la coche
        var existante = document.getElementById('question-' + id);
        if (existante) {
            existante.checked = true;
            existante.dispatchEvent(new Event('change', { bubbles: true }));
            return;
        }

        var themeCoche = document.querySelector('input[name="id_theme"]:checked');
        var autreTheme = themeCoche !== null && themeCoche.value !== String(question.id_theme);

        // Carte de la question, comme dans formQuiz.php
        var etiquette = document.createElement('label');
        etiquette.htmlFor = 'question-' + id;
        etiquette.className = 'sio-admin__choix sio-admin__choix--carte sio-admin__choix--question'
            + (autreTheme ? ' sio-admin__choix--autre-theme' : '');

        var caseQuestion = document.createElement('input');
        caseQuestion.type = 'checkbox';
        caseQuestion.name = 'questions[]';
        caseQuestion.id = 'question-' + id;
        caseQuestion.value = id;
        caseQuestion.checked = true;

        var libelle = document.createElement('span');
        libelle.className = 'sio-admin__question-libelle';
        libelle.textContent = question.libelle;

        etiquette.append(caseQuestion, libelle);

        if (autreTheme) {
            etiquette.append(badge('Autre thème', 'faux'));
        }
        etiquette.append(question.bonne_reponse === '1' ? badge('Vrai', 'vrai') : badge('Faux', 'faux'));

        liste.prepend(etiquette);
        liste.hidden = false;
        liste.scrollTop = 0;

        var aucune = document.querySelector('.sio-admin__aucune-question-quiz');
        if (aucune) {
            aucune.hidden = true;
        }

        var nombre = liste.querySelectorAll('.sio-admin__choix--question').length;
        var texteNombre = document.querySelector('.sio-admin__nb-questions-quiz');
        if (texteNombre) {
            texteNombre.textContent = nombre + ' question' + (nombre > 1 ? 's' : '');
        }

        // Met à jour la limite et le récapitulatif
        caseQuestion.dispatchEvent(new Event('change', { bubbles: true }));
    }

    function badge(texte, variante) {
        var span = document.createElement('span');
        span.className = 'sio-admin__badge sio-admin__badge--' + variante;
        span.textContent = texte;
        return span;
    }

    // Messages de l'iframe
    window.addEventListener('message', function (evenement) {
        // Seulement les messages de notre iframe
        if (evenement.origin !== window.location.origin || evenement.source !== cadre.contentWindow) {
            return;
        }

        var message = evenement.data || {};

        if (message.type === CSRF && formulaireQuiz) {
            // Nouveau jeton CSRF
            var champ = formulaireQuiz.querySelector('input[name="' + message.nom + '"]');
            if (champ) {
                champ.value = message.valeur;
            }
        } else if (message.type === ENREGISTREE) {
            ajouterQuestion(message.question);
            dialog.close();
        } else if (message.type === FERMER) {
            dialog.close();
        }
    });
})();
