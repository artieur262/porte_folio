// Filtres de la page Projets : sans JavaScript, tous les projets restent affichés.
const filtres = document.querySelector('.filtres');

if (filtres) {
    const boutons = filtres.querySelectorAll('.filtre');
    const cartes = document.querySelectorAll('.carte-projet');
    filtres.hidden = false;

    boutons.forEach((bouton) => {
        bouton.addEventListener('click', () => {
            const type = bouton.dataset.filtre;
            boutons.forEach((b) => b.setAttribute('aria-pressed', String(b === bouton)));
            cartes.forEach((carte) => {
                carte.hidden = type !== 'tous' && carte.dataset.type !== type;
            });
        });
    });
}
