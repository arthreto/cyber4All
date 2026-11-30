/**
 * Administration : position de défilement, filtre par thème et formulaire d'un quiz
 *
 * @author Arthur
 */
(function () {
    'use strict';

    // Position de défilement

    var CLE = 'sio-admin-positions';
    var DUREE_ENVOI = 60 * 1000;
    var DUREE_LIEN = 30 * 60 * 1000;

    function lire() {
        try {
            return JSON.parse(sessionStorage.getItem(CLE)) || {};
        } catch (e) {
            return {};
        }
    }

    function ecrire(positions) {
        try {
            sessionStorage.setItem(CLE, JSON.stringify(positions));
        } catch (e) {
        }
    }

    function memoriser(duree) {
        var positions = lire();
        positions[location.pathname] = { y: window.scrollY, fin: Date.now() + duree };
        ecrire(positions);
    }

    function oublier(chemin) {
        var positions = lire();
        delete positions[chemin];
        ecrire(positions);
    }

    // Retour à la position mémorisée
    var positions = lire();
    var memo = positions[location.pathname];

    // Élément ajouté ou modifié : on reste en haut de la liste
    var nouvelleLigne = document.querySelector('.sio-admin__ligne--nouvelle');

    if (memo) {
        oublier(location.pathname);

        if (Date.now() < memo.fin && !nouvelleLigne) {
            var restaurer = function () {
                window.scrollTo({ top: memo.y, left: 0, behavior: 'instant' });
            };
            restaurer();
            // On recale une fois les images chargées
            window.addEventListener('load', restaurer, { once: true });
        }
    }

    // Mémorisation avant de quitter la page
    document.addEventListener('submit', function (evenement) {
        // Envoi annulé : on ne garde rien
        if (evenement.defaultPrevented) {
            return;
        }

        var bouton = evenement.submitter;
        if (bouton && bouton.value === 'enregistrer') {
            return;
        }

        memoriser(DUREE_ENVOI);
    });

    document.addEventListener('click', function (evenement) {
        var lien = evenement.target.closest('a[href]');
        if (!lien) {
            return;
        }

        if (lien.classList.contains('sio-admin__onglet')) {
            // Nouvelle section : elle s'ouvre en haut
            oublier(new URL(lien.href, location.href).pathname);
        } else if (lien.closest('.mots-table') || lien.classList.contains('glossary-form__trigger')) {
            memoriser(DUREE_LIEN);
        }
    });

    // Thème : n'afficher que les blocs du thème coché

    var radiosTheme = document.querySelectorAll('input[name="id_theme"]');
    var blocsTheme = document.querySelectorAll('[data-theme]');
    var consignesTheme = document.querySelectorAll('.sio-admin__choisir-theme');

    // Appelée après chaque changement de thème
    var apresChangementTheme = function () {};

    function afficherTheme() {
        var radioCoche = document.querySelector('input[name="id_theme"]:checked');
        var idTheme = radioCoche ? radioCoche.value : null;

        // Décoche les questions ajoutées d'un autre thème
        document.querySelectorAll('.sio-admin__choix--ajoutee').forEach(function (etiquette) {
            if (etiquette.blocOrigine.closest('[data-theme]').dataset.theme !== idTheme) {
                var caseQuestion = etiquette.querySelector('input');
                caseQuestion.checked = false;
                deplacerQuestion(caseQuestion);
            }
        });

        blocsTheme.forEach(function (bloc) {
            var visible = bloc.dataset.theme === idTheme;
            bloc.hidden = !visible;

            bloc.querySelectorAll('input, textarea, select, button').forEach(function (champ) {
                champ.disabled = !visible;
            });
        });

        // Consigne affichée tant qu'aucun thème n'est coché
        consignesTheme.forEach(function (consigne) {
            consigne.hidden = idTheme !== null;
        });

        apresChangementTheme();
    }

    // Formulaire d'un quiz : recherche, limite et récapitulatif

    var recherche = document.getElementById('champ-recherche');
    var resultat = document.querySelector('.sio-admin__recherche-resultat');
    var recap = document.querySelector('.sio-admin__recap');
    var champNombre = document.getElementById('champ-nb-question');
    var boiteQuiz = document.querySelector('.sio-admin__questions--quiz');
    var nbQuiz = document.querySelector('.sio-admin__nb-quiz');

    // Question cochée : passe dans « Dans ce quiz » ; décochée : retourne dans son thème
    function deplacerQuestion(caseQuestion) {
        var etiquette = caseQuestion.closest('.sio-admin__choix--question');

        if (!etiquette || !boiteQuiz) {
            return;
        }

        if (caseQuestion.checked && etiquette.parentNode !== boiteQuiz) {
            etiquette.blocOrigine = etiquette.parentNode;
            etiquette.classList.add('sio-admin__choix--ajoutee');
            boiteQuiz.appendChild(etiquette);
        } else if (!caseQuestion.checked && etiquette.blocOrigine) {
            etiquette.classList.remove('sio-admin__choix--ajoutee');
            etiquette.blocOrigine.appendChild(etiquette);
            etiquette.blocOrigine = null;
        }
    }

    // Relues à chaque fois : le modal peut ajouter des questions
    function casesQuestions() {
        return document.querySelectorAll('input[name="questions[]"]');
    }

    function dansThemeMasque(element) {
        var bloc = element.closest('[data-theme]');
        return bloc !== null && bloc.hidden;
    }

    // Texte en minuscules et sans accents
    function simplifier(texte) {
        return texte.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '');
    }

    function pluriel(nombre, mot) {
        return nombre + ' ' + mot + (nombre > 1 ? 's' : '');
    }

    if (recherche && recap && champNombre) {
        // Questions du quiz à l'ouverture de la page
        var auDepart = [];
        document.querySelectorAll('.sio-admin__questions--quiz input[name="questions[]"]').forEach(function (caseQuestion) {
            auDepart.push(caseQuestion.value);
        });

        // Recherche
        recherche.closest('.sio-admin__recherche').hidden = false;

        recherche.addEventListener('input', function () {
            var mot = simplifier(recherche.value.trim());
            var trouvees = 0;

            document.querySelectorAll('.sio-admin__choix--question').forEach(function (etiquette) {
                var correspond = simplifier(etiquette.textContent).indexOf(mot) !== -1;
                etiquette.hidden = !correspond;

                // On ne compte que les questions visibles
                if (correspond && !dansThemeMasque(etiquette)) {
                    trouvees++;
                }
            });

            if (mot === '') {
                resultat.textContent = '';
            } else if (trouvees === 0) {
                resultat.textContent = 'Aucune question ne contient « ' + recherche.value.trim() + ' ».';
            } else {
                resultat.textContent = trouvees + ' question' + (trouvees > 1 ? 's trouvées' : ' trouvée') + '.';
            }
        });

        // Entrée n'envoie pas le formulaire
        recherche.addEventListener('keydown', function (evenement) {
            if (evenement.key === 'Enter') {
                evenement.preventDefault();
            }
        });

        // Limite et récapitulatif
        var mettreAJourQuiz = function () {
            var max = parseInt(champNombre.value, 10) || 0;
            var cases = casesQuestions();

            // Réactive les cases bloquées par la limite
            cases.forEach(function (caseQuestion) {
                if (caseQuestion.dataset.limite === 'oui' && !dansThemeMasque(caseQuestion)) {
                    caseQuestion.disabled = false;
                }
                delete caseQuestion.dataset.limite;
            });

            // Questions cochées qui seront envoyées
            var cochees = [];
            cases.forEach(function (caseQuestion) {
                if (caseQuestion.checked && !caseQuestion.disabled && cochees.indexOf(caseQuestion.value) === -1) {
                    cochees.push(caseQuestion.value);
                }
            });

            // Limite atteinte : on bloque les cases non cochées
            if (max > 0 && cochees.length >= max) {
                cases.forEach(function (caseQuestion) {
                    if (!caseQuestion.checked && !caseQuestion.disabled) {
                        caseQuestion.disabled = true;
                        caseQuestion.dataset.limite = 'oui';
                    }
                });
            }

            // Récapitulatif dans la barre du bas
            var ajoutees = cochees.filter(function (id) { return auDepart.indexOf(id) === -1; }).length;
            var retirees = auDepart.filter(function (id) { return cochees.indexOf(id) === -1; }).length;

            var texte = cochees.length + (max > 0 ? ' / ' + max : '') + ' question' + (cochees.length > 1 ? 's' : '');

            if (max > 0 && cochees.length > max) {
                texte += ' : décochez-en ' + (cochees.length - max) + ' pour pouvoir enregistrer.';
            } else if (max > 0 && cochees.length < max) {
                texte += ' : encore ' + (max - cochees.length) + ' à cocher, sinon le quiz sera enregistré inactif.';
            } else if (ajoutees === 0 && retirees === 0) {
                texte += ' : aucun changement.';
            } else {
                var changements = [];
                if (ajoutees > 0) {
                    changements.push(pluriel(ajoutees, 'ajoutée'));
                }
                if (retirees > 0) {
                    changements.push(pluriel(retirees, 'retirée'));
                }
                texte += ' : ' + changements.join(', ') + '.';
            }

            recap.textContent = texte;
            recap.hidden = false;

            // Nombre « Dans ce quiz : X »
            nbQuiz.textContent = cochees.length === 0 ? 'aucune question' : pluriel(cochees.length, 'question');
        };

        document.addEventListener('change', function (evenement) {
            if (evenement.target.matches('input[name="questions[]"]')) {
                deplacerQuestion(evenement.target);
                mettreAJourQuiz();
            }
        });
        champNombre.addEventListener('input', mettreAJourQuiz);

        // Nombre ramené entre 5 et 20 questions
        champNombre.addEventListener('change', function () {
            var valeur = parseInt(champNombre.value, 10) || 5;
            champNombre.value = Math.min(Math.max(valeur, 5), 20);
            mettreAJourQuiz();
        });

        // Recalcul après un changement de thème
        apresChangementTheme = mettreAJourQuiz;
    }

    // Démarrage du filtre par thème, après le formulaire d'un quiz qui en dépend
    if (radiosTheme.length > 0 && blocsTheme.length > 0) {
        radiosTheme.forEach(function (radio) {
            radio.addEventListener('change', afficherTheme);
        });
        afficherTheme();
    } else {
        apresChangementTheme();
    }
})();