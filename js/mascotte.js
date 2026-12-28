// Mascotte Xut : page d'accueil, page Contact et page du projet Musée des Souvenirs du Futur.
// Version JavaScript (sans build) de ts/mascot/mascot.ts : mêmes images, mêmes animations
// (tête qui se penche, tremblement, bulle), sans les événements propres au jeu du musée.

class Mascotte {
    /**
     * Messages de chaque page (la page est donnée par data-page sur la balise <script>).
     * 'bienvenue' s'affiche à l'arrivée ; les autres au hasard quand on clique sur la mascotte.
     */
    static messagesParPage = {
        accueil: {
            bienvenue: 'Bienvenue sur le portfolio de Matéo !',
            projets: 'Va voir ses projets dans le menu « Projets » !',
            parcours: 'Son parcours est juste en dessous, fais défiler la page !',
            cv: 'Tu peux télécharger son CV avec le bouton en haut de la page.',
            contact: 'Une question ? Passe par la page Contact.',
        },
        contact: {
            bienvenue: 'Clique sur l’adresse e-mail pour la copier !',
            reseaux: 'Tu peux aussi le retrouver sur LinkedIn, GitHub ou itch.io.',
            jeux: 'Ses jeux de game jam sont jouables sur itch.io.',
            copie: 'Pas besoin de logiciel de messagerie : l’adresse se copie toute seule.',
        },
        musee: {
            bienvenue: 'Salut, moi c’est Xut, la mascotte du Musée des Souvenirs du Futur !',
            aide: 'Dans le jeu, je guidais les visiteurs à travers le musée.',
            animation: 'Mon créateur m’a intégré et animé pendant la Nuit de l’info.',
            clic: 'Clique encore, j’aime bien bouger la tête !',
            resultats: 'Regarde les captures du jeu dans « Résultats » !',
        },
    };

    /** Messages de la page actuelle (choisis au démarrage, voir en bas du fichier). */
    static messagedico = {};

    /** Messages affichés au hasard quand on clique sur la mascotte : tous sauf 'bienvenue'. */
    static get messagesClic() {
        return Object.keys(Mascotte.messagedico).filter((cle) => cle !== 'bienvenue');
    }

    /** Mouvement de tête : [image, durée en ms]. 0 = normale, 1 = penchée, 2 = smear (transition). */
    static tiltSequence = [[2, 90], [1, 1200], [2, 90], [0, 0]];

    /** Animations : une image par étape, et le tremblement (px) de chaque étape. */
    // (reprises de ts/mascot/mascot.ts : imageDicoType et tremblementDico)
    static animations = {
        blabla: { images: [0, 2, 1, 1, 2, 0], tremblement: [0, 0, 0, 0, 0, 0] },
        surprise: { images: [0, 1, 2, 1, 2, 2, 0], tremblement: [0, 0, 2, 1, 2, 2, 0] },
        joie: { images: [0, 1, 2, 1, 2, 1, 2, 2, 2, 0], tremblement: [0, 0, 3, 0, 3, 0, 4, 3, 2, 0] },
        colere: { images: [0, 1, 2, 2, 2, 2, 2, 2, 2, 2, 2, 2, 2, 2, 0], tremblement: [0, 0, 12, 11, 10, 9, 8, 7, 6, 5, 4, 3, 2, 1, 0] },
        peur: { images: [0, 1, 2, 2, 2, 2, 2, 2, 2, 2, 2, 2, 0], tremblement: [0, 0, 2, 2, 2, 3, 3, 3, 2, 2, 2, 1, 0] },
    };

    /**
     * Émotions jouées par les boutons de la page Contact (data-emotion="...").
     * animation : clé de Mascotte.animations (null = simple mouvement de tête) ; pas : durée d'une étape en ms ;
     * messages : un est choisi au hasard ; corrompu : remplace quelques lettres (effet « bug » du jeu du musée).
     */
    static emotions = {
        content: { animation: null, messages: ['Je suis content de te voir !', 'Merci de passer par ici !'] },
        joie: { animation: 'joie', pas: 150, messages: ['Youpi ! Tu as trouvé l’adresse e-mail ?', 'Trop bien !'] },
        surprise: { animation: 'surprise', pas: 200, messages: ['Oh ! Je ne m’y attendais pas !', 'Quoi ?!'] },
        colere: { animation: 'colere', pas: 120, messages: ['Grrr ! Arrête de cliquer partout !', 'Ça suffit maintenant !'] },
        peur: { animation: 'peur', pas: 150, messages: ['Aaah ! Qu’est-ce que c’était ?', 'J’ai peur du noir…'] },
        bizarre: { animation: 'surprise', pas: 200, corrompu: true, messages: ['Ça me semble bizarre ici...', 'Il y a quelque chose qui cloche...'] },
    };

    /** Quelques lettres remplacées par des lettres cyrilliques de même taille (voir ts/mascot/mascot.ts). */
    static lettresCorrompues = { a: 'ә', e: 'э', o: 'ө', n: 'и', r: 'г', s: 'з', u: 'п', m: 'ш', i: 'ї', c: 'є', b: 'б', h: 'ћ', g: 'ҕ', y: 'ү', ' ': '_', '.': ':' };

    static corrompre(texte, taux = 0.15) {
        return [...texte].map((c) => (Math.random() < taux && Mascotte.lettresCorrompues[c]) || c).join('');
    }

    /**
     * @param {string} dossierImages dossier qui contient xut.png, xuttilt.png et xutsmear.png
     */
    constructor(dossierImages) {
        this.imageList = ['xut.png', 'xuttilt.png', 'xutsmear.png'].map((f) => `${dossierImages}/${f}`);
        this.imageIndex = 0;
        this.imageInterval = 5000; // délai moyen entre deux mouvements de tête au repos
        this.animStepMs = 200;
        this.mute = false;
        this.animating = false;
        this.animRun = 0;
        this.message = '';

        // Toutes les images sont dans la page dès le départ : seule la visible change (pas de clignotement).
        this.root = document.createElement('div');
        this.root.id = 'mascot';
        this.root.innerHTML = `
            <div id="mascot-bulle" role="status" aria-live="polite"><p id="mascot-message"></p></div>
            <button type="button" id="mascot-image" aria-label="Parler à la mascotte">
                ${this.imageList.map((url, i) => `<img src="${url}" alt="" class="${i === 0 ? 'active' : ''}">`).join('')}
            </button>
        `;
        this.bulle = this.root.querySelector('#mascot-bulle');
        this.messageEl = this.root.querySelector('#mascot-message');
        this.imageBox = this.root.querySelector('#mascot-image');
        this.frames = [...this.imageBox.querySelectorAll('img')];
        document.body.appendChild(this.root);

        // Clic : un message au hasard (jamais deux fois le même d'affilée)
        this.imageBox.addEventListener('click', () => {
            const choix = Mascotte.messagesClic.filter((cle) => Mascotte.messagedico[cle] !== this.message);
            this.messageOpen(choix[Math.floor(Math.random() * choix.length)], 4000);
        });
    }

    /** Faux si le système demande moins d'animations (Windows : « Effets d'animation » désactivé). */
    motionAllowed() {
        return !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    }

    setimage(index) {
        if (!this.frames[index]) return;
        this.frames[this.imageIndex].classList.remove('active');
        this.imageIndex = index;
        this.frames[index].classList.add('active');
    }

    /** Mouvement de tête une fois (normale → smear → penchée → smear → normale). */
    playTilt() {
        if (this.animating || !this.motionAllowed()) return;
        this.animating = true;
        const etape = (i) => {
            const [image, duree] = Mascotte.tiltSequence[i];
            this.setimage(image);
            if (i + 1 < Mascotte.tiltSequence.length) this.frameTimer = setTimeout(() => etape(i + 1), duree);
            else this.animating = false;
        };
        etape(0);
    }

    /** Joue une animation de Mascotte.animations ; la promesse se résout à la fin. */
    async playAnimation(type = 'blabla', stepMs = this.animStepMs) {
        const anim = Mascotte.animations[type];
        if (!anim) return false;
        clearTimeout(this.frameTimer);
        const run = ++this.animRun;
        this.animating = true;
        for (let i = 0; i < anim.images.length; i++) {
            this.setimage(anim.images[i]);
            this.shake(anim.tremblement[i] ?? 0, 0);
            await new Promise((r) => setTimeout(r, stepMs));
            if (run !== this.animRun) return false; // une autre animation a pris la main
        }
        this.shake(0);
        this.animating = false;
        return true;
    }

    /** Boucle au repos : un mouvement de tête de temps en temps. */
    startImageAnimation() {
        clearTimeout(this.idleTimer);
        if (!this.motionAllowed()) return;
        const planifier = () => {
            const delai = this.imageInterval * (0.7 + Math.random() * 0.6);
            this.idleTimer = setTimeout(() => {
                this.playTilt();
                planifier();
            }, delai);
        };
        planifier();
    }

    /** Fait trembler l'image (la bulle reste lisible). intensite en px, duree en ms (0 = jusqu'au prochain appel). */
    shake(intensite = 3, duree = 400) {
        clearTimeout(this.shakeTimer);
        if (intensite > 0 && this.motionAllowed()) {
            this.imageBox.style.setProperty('--shake', `${intensite}px`);
            this.imageBox.classList.add('shaking');
            if (duree > 0) this.shakeTimer = setTimeout(() => this.imageBox.classList.remove('shaking'), duree);
        } else {
            this.imageBox.classList.remove('shaking');
        }
    }

    /** Change le texte de la bulle. Une clé de messagedico est remplacée par son message. */
    messageSet(message) {
        this.message = Mascotte.messagedico[message] ?? message;
        this.messageEl.textContent = this.message;
        this.bulle.classList.toggle('visible', this.message !== '' && !this.mute);
    }

    messageClose() {
        clearTimeout(this.hideTimer);
        this.messageSet('');
    }

    /** Joue une émotion de Mascotte.emotions : animation + tremblement + message. */
    async jouerEmotion(nom) {
        const emotion = Mascotte.emotions[nom];
        if (!emotion) return;
        let message = emotion.messages[Math.floor(Math.random() * emotion.messages.length)];
        if (emotion.corrompu) message = Mascotte.corrompre(message);

        if (emotion.animation) {
            // La bulle s'ouvre sans le mouvement de tête de messageOpen : c'est l'animation qui joue
            clearTimeout(this.hideTimer);
            this.messageSet(message);
            this.hideTimer = setTimeout(() => this.messageClose(), 4000);
            await this.playAnimation(emotion.animation, emotion.pas);
        } else {
            // Interrompt l'animation en cours, puis simple mouvement de tête avec le message
            this.animRun++;
            this.shake(0);
            this.animating = false;
            this.messageOpen(message, 4000);
        }
    }

    /** Affiche un message puis le cache après timeout ms (0 = reste ouvert). */
    messageOpen(message, timeout = 3000) {
        if (this.mute) return;
        clearTimeout(this.hideTimer);
        this.messageSet(message);
        this.playTilt(); // la mascotte réagit quand elle parle
        if (timeout > 0) this.hideTimer = setTimeout(() => this.messageClose(), timeout);
    }
}

// Démarrage : le dossier des images est donné par l'attribut data-images de la balise <script>.
const dossierMascotte = document.currentScript?.dataset.images ?? 'images/mascotte';
const pageMascotte = document.currentScript?.dataset.page ?? 'accueil';
Mascotte.messagedico = Mascotte.messagesParPage[pageMascotte] ?? Mascotte.messagesParPage.accueil;
window.addEventListener('DOMContentLoaded', () => {
    const mascotte = new Mascotte(dossierMascotte);
    setTimeout(() => mascotte.messageOpen('bienvenue', 4000), 800);
    mascotte.startImageAnimation();
    window.mascotte = mascotte; // pour la tester dans la console : mascotte.jouerEmotion('peur')

    // Boutons d'émotions (page Contact) : <button data-emotion="joie">
    document.querySelectorAll('[data-emotion]').forEach((bouton) => {
        bouton.addEventListener('click', () => mascotte.jouerEmotion(bouton.dataset.emotion));
    });
});
