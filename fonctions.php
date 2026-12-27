<?php
// Fonctions utilitaires partagées par toutes les vues.

// Libellés des types de projet (le PDF demande de distinguer ces trois catégories)
const TYPES_PROJET = [
    'academique'    => 'Académique',
    'personnel'     => 'Personnel',
    'professionnel' => 'Professionnel',
];

/** Échappe un texte pour l'afficher sans risque dans du HTML. */
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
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
        $projets[$nom] = require $fichier;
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

/** Décrit la taille de l'équipe. */
function texteEquipe(?int $taille): ?string
{
    if ($taille === null) {
        return null;
    }
    return $taille <= 1 ? 'Seul' : "Équipe de $taille personnes";
}

/** Affiche une preuve (image, GIF ou vidéo) ou un emplacement vide si le fichier n'existe pas encore. */
function afficherPreuve(array $preuve): string
{
    $fichier = $preuve['fichier'] ?? '';
    $legende = e($preuve['legende'] ?? '');

    if ($fichier === '' || !is_file(__DIR__ . '/' . $fichier)) {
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
    return '<figure class="preuve">' . $media . '<figcaption>' . $legende . '</figcaption></figure>';
}
