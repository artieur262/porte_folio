<?php
// Contrôleur principal : choisit la page à afficher puis l'insère dans le gabarit général.

// Mise en mémoire de l'affichage : permet de rediriger même si un fichier affiche un caractère en trop.
ob_start();
session_start();   // utilisée par le formulaire de contact (anti-robots, anti-renvoi)

require __DIR__ . '/fonctions.php';
require __DIR__ . '/formulaire_contact.php';

// Projets : un fichier par projet dans donnees/projets/ (voir donnees/projets/_modele.php)
$projets = chargerProjets();

// Coordonnées (pied de page et page Contact)
$contact = require __DIR__ . '/donnees/contact.php';

// Pages autorisées : clé = paramètre ?page=..., valeur = [titre, fichier de vue]
$pages = [
    'accueil' => ['Accueil',  'vue/accueil.php'],
    'projets' => ['Projets',  'vue/projets.php'],
    'contact' => ['Contact',  'vue/contact.php'],
];

$page = $_GET['page'] ?? 'accueil';

// L'ancienne page « À propos » fait maintenant partie de l'accueil
if ($page === 'apropos') {
    header('Location: main.php#qui-suis-je', true, 301);
    exit;
}

if ($page === 'projet' && isset($_GET['nom'], $projets[$_GET['nom']])) {
    // Page de détail d'un projet
    $nomProjet   = $_GET['nom'];
    $projet      = $projets[$nomProjet];
    $competences = require __DIR__ . '/donnees/competences.php';
    $titre       = $projet['titre'];
    $vue         = 'vue/projet.php';
} elseif (isset($pages[$page])) {
    [$titre, $vue] = $pages[$page];

    if ($page === 'contact') {
        // Formulaire envoyé : on traite, puis on redirige en cas de succès (un rafraîchissement ne renvoie pas le mail)
        $formulaire = ['succes' => isset($_GET['envoye']), 'erreurs' => [], 'valeurs' => []];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $formulaire = traiterFormulaireContact($_POST);
            if ($formulaire['succes']) {
                header('Location: main.php?page=contact&envoye=1#formulaire-contact', true, 303);
                exit;
            }
        }
        $jetonContact = jetonFormulaireContact();
    }
} else {
    http_response_code(404);
    $page  = '404';
    $titre = 'Page introuvable';
    $vue   = 'vue/404.php';
}

require 'vue/vueGenerale.php';
