/**
 * Révision des erreurs : une question à la fois, validée seule avec sa correction immédiate.
 * Sans JavaScript, chaque formulaire est envoyé normalement (QuizController::repondreErreur).
 * Vue : app/Views/quiz/revision.php
 */
document.addEventListener('DOMContentLoaded', () => {
    const page = document.querySelector('[data-quiz-revision]');
    if (!page) return;

    const questions = Array.from(page.querySelectorAll('.quiz-revision__question'));
    if (questions.length === 0) return;

    const csrfNom = page.dataset.csrfNom;
    const progression = page.querySelector('[data-revision-progression]');
    const courante = page.querySelector('[data-revision-courante]');
    const bonnesTexte = page.querySelector('[data-revision-bonnes]');
    const mauvaisesTexte = page.querySelector('[data-revision-mauvaises]');
    const barre = page.querySelector('[data-revision-barre]');
    const bilan = page.querySelector('[data-revision-bilan]');

    let index = 0;
    let bonnes = 0;
    let mauvaises = 0;

    page.classList.add('quiz-revision--js');
    progression.hidden = false;

    const pluriel = (n, mot) => n + ' ' + mot + (n > 1 ? 's' : '');
    const traitees = () => bonnes + mauvaises;

    function majProgression() {
        courante.textContent = Math.min(index + 1, questions.length);
        bonnesTexte.textContent = pluriel(bonnes, 'juste');
        mauvaisesTexte.textContent = pluriel(mauvaises, 'fausse');
        barre.setAttribute('aria-valuenow', traitees());
        barre.style.setProperty('--quiz-progression', (traitees() / questions.length) * 100 + '%');
    }

    function afficher(i, defiler = true) {
        index = i;
        questions.forEach((q, n) => { q.hidden = n !== i; });
        const question = questions[i];
        question.setAttribute('tabindex', '-1');
        if (!defiler) { majProgression(); return; }
        question.focus({ preventScroll: true });
        question.scrollIntoView({ behavior: 'smooth', block: 'start' });
        majProgression();
    }

    function afficherBilan() {
        questions.forEach((q) => { q.hidden = true; });
        progression.hidden = true;

        const total = traitees();
        bilan.querySelector('[data-bilan-bonnes]').textContent = bonnes;
        bilan.querySelector('[data-bilan-total]').textContent = total;
        let message;
        if (mauvaises === 0) {
            message = 'Sans faute : toutes ces questions sont retirées de « Mes erreurs ».';
        } else if (bonnes === 0) {
            message = 'Ces notions demandent encore un peu de travail : relisez les explications et réessayez.';
        } else {
            message = 'Bon travail : les questions justes sont retirées de « Mes erreurs », les autres y restent.';
        }
        bilan.querySelector('[data-bilan-message]').textContent = message;
        bilan.classList.toggle('quiz-bilan--parfait', mauvaises === 0);

        bilan.querySelector('[data-bilan-rejouer]').hidden = mauvaises === 0;

        bilan.hidden = false;
        bilan.setAttribute('tabindex', '-1');
        bilan.focus({ preventScroll: true });
        bilan.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    // Jeton CSRF régénéré à chaque envoi : on met à jour tous les formulaires
    function majCsrf(jeton) {
        if (!jeton || !csrfNom) return;
        page.querySelectorAll('input[name="' + csrfNom + '"]').forEach((input) => { input.value = jeton; });
    }

    function afficherCorrection(form, donnees, reponse) {
        const correction = form.querySelector('[data-revision-correction]');
        const explication = form.querySelector('[data-revision-explication]');
        const juste = donnees.juste === true;

        correction.classList.toggle('quiz-correction--bonne', juste);
        correction.classList.toggle('quiz-correction--mauvaise', !juste);
        form.classList.toggle('quiz-question--bonne', juste);
        form.classList.toggle('quiz-question--mauvaise', !juste);

        form.querySelector('[data-revision-icone]').textContent = juste ? '✓' : '✗';
        form.querySelector('[data-revision-titre]').textContent = juste
            ? 'Bonne réponse : la question est retirée de « Mes erreurs »'
            : 'Mauvaise réponse : la question reste dans « Mes erreurs »';
        form.querySelector('[data-revision-detail]').textContent =
            'Votre réponse : ' + (reponse === '1' ? 'Vrai' : 'Faux')
            + ' · Réponse attendue : ' + (donnees.bonneReponse === '1' ? 'Vrai' : 'Faux');

        if (donnees.explication) {
            explication.querySelector('span').textContent = donnees.explication;
            explication.hidden = false;
        }

        // Choix : bonne réponse en vert, réponse fausse cochée en rouge
        form.querySelectorAll('.quiz-choix').forEach((choix) => {
            const valeur = choix.dataset.valeur;
            choix.classList.toggle('quiz-choix--attendue', valeur === donnees.bonneReponse);
            choix.classList.toggle('quiz-choix--fausse', valeur === reponse && !juste);
            choix.querySelector('input').disabled = true;
        });

        correction.hidden = false;
        form.querySelector('[data-revision-valider]').hidden = true;
        const suivant = form.querySelector('[data-revision-suivant]');
        suivant.hidden = false;
        suivant.focus();
    }

    questions.forEach((form, i) => {
        const alerte = form.querySelector('[data-revision-alerte]');
        const valider = form.querySelector('[data-revision-valider]');

        form.addEventListener('submit', async (evenement) => {
            evenement.preventDefault();

            const choix = form.querySelector('input[name="reponse"]:checked');
            if (!choix) {
                alerte.textContent = 'Choisissez Vrai ou Faux avant de valider.';
                alerte.hidden = false;
                return;
            }

            alerte.hidden = true;
            valider.disabled = true;

            try {
                const reponseHttp = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' },
                    credentials: 'same-origin',
                });
                const donnees = await reponseHttp.json();
                majCsrf(donnees.csrf);

                if (!reponseHttp.ok) {
                    throw new Error(donnees.erreur || 'Erreur');
                }

                if (donnees.juste) {
                    bonnes++;
                } else {
                    mauvaises++;
                }
                majProgression();
                afficherCorrection(form, donnees, choix.value);
            } catch (erreur) {
                alerte.textContent = 'La réponse n\'a pas pu être enregistrée. Réessayez.';
                alerte.hidden = false;
                valider.disabled = false;
            }
        });

        form.querySelector('[data-revision-suivant]').addEventListener('click', () => {
            if (i + 1 < questions.length) {
                afficher(i + 1);
            } else {
                afficherBilan();
            }
        });
    });

    afficher(0, false);
});
