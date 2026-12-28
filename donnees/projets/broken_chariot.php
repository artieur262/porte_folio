<?php
// Voir _modele.php pour l'explication de chaque champ.

return [
    'titre'  => 'Broken Chariot',
    'ordre'  => 3,
    'resume' => 'Jeu réalisé pendant une game jam avec plusieurs thèmes imposés aléatoirement.',

    'type'          => 'Événement',   // 'academique', 'personnel', 'professionnel' ou 'evenement'
    'cadre'         => 'Cazy Game jam 2026',   // nom de la jam (ex. Game Jam IUT 2025)
    'statut'        => 'Terminé',
    'periode'       => '2026',
    'duree'         => '48 heures',     // ex. 48 h
    'taille_equipe' => '5 personnes',
    'technos'       => ['Godot', 'Git'],

    'vignette' => 'images/projets/broken_chariot/vignette.png',
    'liens'    => [
        ['texte' => 'Jouer sur itch.io', 'url' => 'https://tachubletran.itch.io/broken-chariot'],
    ],

    'contexte'  => 'On devait créer un jeu avec plusieurs thèmes imposés aléatoirement. [\'outils\', \'véhicules\', \'fantasy\'] dans une durée de 48h.',   // thème imposé, contraintes, durée de la jam...
    'methodes'  => 'On a utilisé une division du travail pour répartir les tâches. Chaque parti avec un sous chef spécilalisé [code, design et son]. On a utilisé kanban pour organiser notre travail et git pour le versionning.',
    'resultats' => 'La répartition des respossablités a permis de maximiser l\'efficacité de notre travail et de rendre le projet plus réussi et fini dans les temps impartis.',
    'preuves' => [
        ['fichier' => 'images/projets/broken_chariot/capture1.png', 'legende' => 'Capture du jeu.'],
    ],

    'competences' => [],

    'contribution' => 'je me suis chargé de la programmation et et du level design du jeu.',   // à remplir si le jeu a été fait en équipe

    'apprentissages' => [
        'techniques' => '',
        'humains'    => 'j\'ai appris qu',
    ],
];
