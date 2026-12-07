document.addEventListener('DOMContentLoaded', () => {
    const config    = document.getElementById('quizConfig');
    const csrfInput = document.getElementById('csrfToken');

    document.querySelectorAll('.proposition').forEach(bouton => {
        bouton.addEventListener('click', async () => {
            try {
                const body = new URLSearchParams();
                body.append('rep_id', bouton.dataset.id);
                body.append(csrfInput.name, csrfInput.value);

                const r = await fetch(config.dataset.urlRepondre, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: body
                });

                const data = await r.json();

                if (data.csrf) {
                    csrfInput.value = data.csrf; // le token change à chaque réponse
                }

                if (data.correct) {
                    window.location.href = config.dataset.urlCorrection;
                }
            } catch (e) {
                console.error('Erreur', e);
            }
        });
    });
});