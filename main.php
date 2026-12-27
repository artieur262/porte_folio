<?php
// Contrôleur principal : choisit la page à afficher puis l'insère dans le gabarit général.

// Liste des projets (clé = nom du fichier dans vue/projet/)
$projets = [
    'hypermension' => [
        'titre'       => 'Hypermension',
        'resume'      => 'Jeu de puzzle en 3D dans un seul plan 2D, basé sur les changements de plan.',
    ],
    'dyslexinator' => [
        'titre'       => 'Dyslexinator',
        'resume'      => 'Simulateur de dyslexie interactif en C# avec MonoGame.',
    ],
    'game_jam' => [
        'titre'       => 'Game jams',
        'resume'      => 'Les jeux réalisés pendant des game jams.',
    ],
];

// Pages autorisées : clé = paramètre ?page=..., valeur = [titre, fichier de vue]
$pages = [
    'accueil' => ['Accueil',  'vue/accueil.php'],
    'apropos' => ['À propos', 'vue/apropos.php'],
    'projets' => ['Projets',  'vue/projets.php'],
    'contact' => ['Contact',  'vue/contact.php'],
];

$page = $_GET['page'] ?? 'accueil';

if ($page === 'projet' && isset($_GET['nom'], $projets[$_GET['nom']])) {
    // Page de détail d'un projet
    $nomProjet = $_GET['nom'];
    $titre     = $projets[$nomProjet]['titre'];
    $vue       = 'vue/projet.php';
} elseif (isset($pages[$page])) {
    [$titre, $vue] = $pages[$page];
} else {
    http_response_code(404);
    $page  = '404';
    $titre = 'Page introuvable';
    $vue   = 'vue/404.php';
}

require 'vue/vueGenerale.php';
