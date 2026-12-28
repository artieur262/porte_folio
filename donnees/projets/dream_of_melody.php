<?php
// Voir _modele.php pour l'explication de chaque champ.

return [
    'titre'  => 'Dream of Melody',
    'ordre'  => 5,
    'resume' => 'Jeu réalisé pendant une game jam.',

    'type'          => 'Événement',   // 'academique', 'personnel', 'professionnel' ou 'evenement'
    'cadre'         => 'Game jam',   // nom de la jam (ex. Game Jam IUT 2025)
    'statut'        => 'Terminé',
    'periode'       => '',
    'duree'         => '',     // ex. 48 h
    'taille_equipe' => null,
    'technos'       => [],

    'vignette' => 'images/projets/dream_of_melody/vignette.png',
    'liens'    => [
        ['texte' => 'Jouer sur itch.io', 'url' => 'https://flosiba.itch.io/dream-of-melody'],
    ],

    'contexte'  => '',   // thème imposé, contraintes, durée de la jam...
    'methodes'  => '',
    'resultats' => '',

    'preuves' => [
        ['fichier' => 'images/projets/dream_of_melody/capture1.png', 'legende' => 'Capture du jeu.'],
    ],

    'competences' => [],

    'contribution' => '',   // à remplir si le jeu a été fait en équipe

    'apprentissages' => [
        'techniques' => '',
        'humains'    => '',
    ],
];
