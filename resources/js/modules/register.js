// Mettre à false quand le back-end est prêt
const MODE_TEST = true;
const API_URL = '/api/register';

const form = document.getElementById('register-form');

// Réponses simulées, au même format que le document API
async function fausseReponse(data) {
    await new Promise((resolve) => setTimeout(resolve, 800));

    if (data.email === 'pris@example.com') {
        const texte = 'Cet email est déjà utilisé.';
        return { status: 422, body: { message: texte, errors: { email: [texte] } } };
    }

    return { status: 201, body: { message: 'Inscription réussie', token: '1|tokenDeTest' } };
}

async function envoyer(data) {
    if (MODE_TEST) return fausseReponse(data);

    const response = await fetch(API_URL, {
        method: 'POST',
        headers: { Accept: 'application/json', 'Content-Type': 'application/json' },
        body: JSON.stringify(data),
    });

    return { status: response.status, body: await response.json().catch(() => ({})) };
}

function afficherMessage(texte, couleur) {
    const zone = document.getElementById('message');
    zone.textContent = texte;
    zone.className = `text-center text-sm ${couleur}`;
}

function afficherErreurs(errors) {
    for (const [champ, messages] of Object.entries(errors)) {
        const zone = form.querySelector(`[data-error="${champ}"]`);
        if (zone) zone.textContent = messages[0];
    }
}

if (form) {
    const bouton = form.querySelector('button[type="submit"]');

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        afficherMessage('', '');
        form.querySelectorAll('[data-error]').forEach((p) => (p.textContent = ''));

        const data = Object.fromEntries(new FormData(form));

        if (data.password !== data.password_confirmation) {
            afficherErreurs({ password_confirmation: ['Les mots de passe ne correspondent pas.'] });
            return;
        }

        bouton.disabled = true;
        bouton.textContent = 'Envoi en cours...';

        try {
            const { status, body } = await envoyer(data);

            if (status === 201) {
                localStorage.setItem('token', body.token);
                afficherMessage(body.message, 'text-green-600');
                form.reset();
                if (!MODE_TEST) window.location.href = '/dashboard';
            } else if (status === 422) {
                afficherErreurs(body.errors ?? {});
            } else if (status === 429) {
                afficherMessage('Trop de tentatives. Réessayez dans un instant.', 'text-red-600');
            } else {
                afficherMessage('Erreur du serveur. Réessayez plus tard.', 'text-red-600');
            }
        } catch {
            afficherMessage('Connexion impossible. Vérifiez votre réseau.', 'text-red-600');
        } finally {
            bouton.disabled = false;
            bouton.textContent = "S'inscrire";
        }
    });
}
