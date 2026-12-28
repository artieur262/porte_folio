// Clic sur une adresse e-mail (lien mailto:) : l'adresse est copiée dans le presse-papiers
// et un petit message « Adresse copiée » s'affiche. La messagerie ne s'ouvre jamais.

/** Copie un texte. navigator.clipboard ne marche qu'en HTTPS (ou localhost) : sinon, ancienne méthode. */
async function copierTexte(texte) {
    if (navigator.clipboard && window.isSecureContext) {
        await navigator.clipboard.writeText(texte);
        return;
    }
    const zone = document.createElement('textarea');
    zone.value = texte;
    zone.setAttribute('readonly', '');
    zone.style.position = 'fixed';
    zone.style.opacity = '0';
    document.body.appendChild(zone);
    zone.select();
    const ok = document.execCommand('copy');
    zone.remove();
    if (!ok) throw new Error('Copie refusée');
}

/** Petit message en bas de l'écran, qui disparaît tout seul. */
function afficherNotification(message) {
    let notif = document.getElementById('notification-copie');
    if (!notif) {
        notif = document.createElement('div');
        notif.id = 'notification-copie';
        notif.setAttribute('role', 'status');
        notif.setAttribute('aria-live', 'polite');
        document.body.appendChild(notif);
    }
    notif.textContent = message;
    notif.classList.add('visible');
    clearTimeout(notif.minuteur);
    notif.minuteur = setTimeout(() => notif.classList.remove('visible'), 2500);
}

document.addEventListener('click', async (evt) => {
    const lien = evt.target.closest('a[href^="mailto:"]');
    if (!lien) return;

    const adresse = decodeURIComponent(lien.getAttribute('href').slice(7).split('?')[0]);
    evt.preventDefault();
    try {
        await copierTexte(adresse);
        afficherNotification(`Adresse copiée : ${adresse}`);
    } catch {
        // Copie impossible : on n'ouvre pas la messagerie, on affiche l'adresse pour la copier à la main
        afficherNotification(`Copie impossible, voici l'adresse : ${adresse}`);
    }
});
