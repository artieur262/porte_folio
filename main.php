<?php
// Contrôleur principal : choisit la page à afficher puis l'insère dans le gabarit général.

require __DIR__ . '/fonctions.php';

// Projets : un fichier par projet dans donnees/projets/ (voir donnees/projets/_modele.php)
$projets = chargerProjets();

// Coordonnées (pied de page et page Contact)
$contact = require __DIR__ . '/donnees/contact.php';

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
    $nomProjet   = $_GET['nom'];
    $projet      = $projets[$nomProjet];
    $competences = require __DIR__ . '/donnees/competences.php';
    $titre       = $projet['titre'];
    $vue         = 'vue/projet.php';
} elseif (isset($pages[$page])) {
    [$titre, $vue] = $pages[$page];
} else {
    http_response_code(404);
    $page  = '404';
    $titre = 'Page introuvable';
    $vue   = 'vue/404.php';
}

require 'vue/vueGenerale.php';
