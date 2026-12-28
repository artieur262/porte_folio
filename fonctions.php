<?php
// Fonctions utilitaires partagées par toutes les vues.

// Types de projet : clé => libellé affiché.
// Dans un projet, on peut écrire la clé ('evenement') ou le libellé ('Événement').
const TYPES_PROJET = [
    'academique'    => 'Académique',
    'personnel'     => 'Personnel',
    'professionnel' => 'Professionnel',
    'evenement'     => 'Événement',     // game jam, Nuit de l'info, hackathon...
];

/** Renvoie la clé du type (ex. 'evenement') à partir de la clé ou du libellé, ou null si inconnu. */
function cleType(?string $type): ?string
{
    $type = trim($type ?? '');
    if (isset(TYPES_PROJET[$type])) {
        return $type;
    }
    foreach (TYPES_PROJET as $cle => $libelle) {
        if (mb_strtolower($libelle) === mb_strtolower($type)) {
            return $cle;
        }
    }
    return null;
}

/** Vrai si l'image existe : un fichier du site ou une adresse en ligne (http...). */
function imageDisponible(?string $chemin): bool
{
    if (($chemin ?? '') === '') {
        return false;
    }
    return preg_match('#^https?://#i', $chemin) === 1 || is_file(__DIR__ . '/' . $chemin);
}

/** Échappe un texte pour l'afficher sans risque dans du HTML. */
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

/** Liens de contact remplis : [libellé, adresse, texte affiché]. Les champs vides sont ignorés. */
function liensContact(array $contact): array
{
    $liens = [];
    if (!empty($contact['email'])) {
        $liens[] = ['E-mail', 'mailto:' . $contact['email'], $contact['email']];
    }
    foreach (['linkedin' => 'LinkedIn', 'github' => 'GitHub', 'itchio' => 'itch.io'] as $cle => $libelle) {
        if (!empty($contact[$cle])) {
            $liens[] = [$libelle, $contact[$cle], preg_replace('#^https?://(www\.)?#', '', $contact[$cle])];
        }
    }
    return $liens;
}

/** Vrai si le CV indiqué dans donnees/contact.php existe. */
function cvDisponible(array $contact): bool
{
    return !empty($contact['cv']) && is_file(__DIR__ . '/' . $contact['cv']);
}

/** Adresse d'un fichier du site dont le nom a des espaces ou des accents (ex. le CV). */
function lienFichier(string $chemin): string
{
    return e(implode('/', array_map('rawurlencode', explode('/', $chemin))));
}

/** Petite icône SVG pour un lien de contact (dessins simples, couleur = celle du texte). */
function iconeContact(string $libelle): string
{
    $traits = [
        'CV'       => '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M12 11v6M9.5 14.5 12 17l2.5-2.5"/>',
        'E-mail'   => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
        'LinkedIn' => '<rect x="3" y="3" width="18" height="18" rx="3"/><path d="M8 10v7M8 7v.01M12 17v-7M12 13a3 3 0 0 1 6 0v4"/>',
        'GitHub'   => '<path d="M9 19c-4 1.5-4-2-6-2.5M15 21v-3.5c0-1 .1-1.4-.5-2 2.8-.3 5.5-1.4 5.5-6a4.6 4.6 0 0 0-1.3-3.2 4.2 4.2 0 0 0-.1-3.2s-1.1-.3-3.5 1.3a12 12 0 0 0-6.2 0C6.5 2.8 5.4 3.1 5.4 3.1a4.2 4.2 0 0 0-.1 3.2A4.6 4.6 0 0 0 4 9.5c0 4.6 2.7 5.7 5.5 6-.6.6-.6 1.2-.5 2V21"/>',
        'itch.io'  => '<path d="M4 9 6 4h12l2 5M4 9v1a2.7 2.7 0 0 0 5.3 0 2.7 2.7 0 0 0 5.4 0 2.7 2.7 0 0 0 5.3 0V9M4 9h16M6 12.5V20h12v-7.5"/><path d="M10 16h4M12 14v4"/>',
    ];
    $dessin = $traits[$libelle] ?? '<circle cx="12" cy="12" r="9"/>';
    return '<svg class="icone" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" '
        . 'stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $dessin . '</svg>';
}

/**
 * Adresse d'un fichier CSS ou JS avec sa date de modification (ex. css/style.css?v=1767000000) :
 * le navigateur recharge le fichier dès qu'il change, au lieu de garder l'ancien en cache.
 */
function version(string $fichier): string
{
    $chemin = __DIR__ . '/' . $fichier;
    return e($fichier) . (is_file($chemin) ? '?v=' . filemtime($chemin) : '');
}

/** Lien vers la page d'un projet. */
function lienProjet(string $nom): string
{
    return 'main.php?page=projet&amp;nom=' . urlencode($nom);
}

/** Charge tous les projets de donnees/projets/ (les fichiers commençant par "_" sont ignorés). */
function chargerProjets(): array
{
    $projets = [];
    foreach (glob(__DIR__ . '/donnees/projets/*.php') as $fichier) {
        $nom = basename($fichier, '.php');
        if ($nom[0] === '_') {
            continue;
        }
        $projet         = require $fichier;
        $projet['type'] = cleType($projet['type'] ?? null);
        $projets[$nom]  = $projet;
    }
    uasort($projets, fn($a, $b) => ($a['ordre'] ?? 99) <=> ($b['ordre'] ?? 99));
    return $projets;
}

/** Affiche un contenu HTML, ou un encadré « À compléter » s'il est vide. */
function contenu(?string $html, string $aide = 'À compléter'): string
{
    $html = trim($html ?? '');
    return $html !== '' ? $html : '<p class="a-completer">' . e($aide) . '</p>';
}

/** Texte d'une information courte, ou « À compléter ». */
function info(?string $texte): string
{
    return ($texte ?? '') !== '' ? e($texte) : '<span class="a-completer-court">À compléter</span>';
}

/**
 * Nombre de personnes dans l'équipe, à partir de ce qui est écrit dans le projet.
 * Accepte un nombre (4), un nombre en texte ("4") ou "seul". Renvoie null si inconnu.
 */
function nombreMembres(mixed $taille): ?int
{
    if (is_int($taille)) {
        return $taille;
    }
    if (is_string($taille)) {
        $taille = trim($taille);
        if (ctype_digit($taille)) {
            return (int) $taille;
        }
        if (in_array(mb_strtolower($taille), ['seul', 'seule', 'solo'], true)) {
            return 1;
        }
    }
    return null;
}

/** Décrit la taille de l'équipe ; un autre texte (ex. "Binôme") est affiché tel quel. */
function texteEquipe(mixed $taille): ?string
{
    $nombre = nombreMembres($taille);
    if ($nombre !== null) {
        return $nombre <= 1 ? 'Seul' : "Équipe de $nombre personnes";
    }
    return is_string($taille) && trim($taille) !== '' ? trim($taille) : null;
}

/** Affiche une preuve (image, GIF ou vidéo) ou un emplacement vide si le fichier n'existe pas encore. */
function afficherPreuve(array $preuve): string
{
    $fichier = $preuve['fichier'] ?? '';
    $legende = e($preuve['legende'] ?? '');

    if (!imageDisponible($fichier)) {
        return '<figure class="preuve preuve-vide"><div class="preuve-media">Preuve à ajouter</div>'
            . '<figcaption>' . $legende . '</figcaption></figure>';
    }

    $extension = strtolower(pathinfo($fichier, PATHINFO_EXTENSION));
    if (in_array($extension, ['mp4', 'webm'])) {
        $media = '<video class="preuve-media" src="' . e($fichier) . '" controls preload="metadata"></video>';
    } else {
        $media = '<a href="' . e($fichier) . '" target="_blank" rel="noopener">'
            . '<img class="preuve-media" src="' . e($fichier) . '" alt="' . $legende . '" loading="lazy"></a>';
    }
    // 'pleine_largeur' => true : la preuve occupe toute la largeur de la galerie
    $classe = !empty($preuve['pleine_largeur']) ? 'preuve preuve-large' : 'preuve';
    return '<figure class="' . $classe . '">' . $media . '<figcaption>' . $legende . '</figcaption></figure>';
}
