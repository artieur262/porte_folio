<?php
// Voir _modele.php pour l'explication de chaque champ.

return [
    'titre'  => 'Party on the Deathfloor',
    'ordre'  => 4,
    'resume' => 'Jeu réalisé pendant une game jam sur le thème des clicks',

    'type'          => 'Événement',   // 'academique', 'personnel', 'professionnel' ou 'evenement'
    'cadre'         => 'Code Game jam 2026',   // nom de la jam (ex. Game Jam IUT 2025)
    'statut'        => 'Terminé',
    'periode'       => '2026',
    'duree'         => '36 heures',     // ex. 48 h
    'taille_equipe' => '8 personnes',
    'technos'       => ['Godot', 'Git'],

    'vignette' => 'images/projets/party_on_the_deathfloor/vignette.png',
    'liens'    => [
        ['texte' => 'Jouer sur itch.io', 'url' => 'https://artieur262n2.itch.io/party-on-the-deathfloor'],
    ],

    'contexte'  => '',   // thème imposé, contraintes, durée de la jam...
    'methodes'  => '',
    'resultats' => '',

    'preuves' => [
        ['fichier' => 'images/projets/party_on_the_deathfloor/capture1.png', 'legende' => 'Capture du jeu.'],
    ],

    'competences' => [],

    'contribution' => '',   // à remplir si le jeu a été fait en équipe

    'apprentissages' => [
        'techniques' => '',
        'humains'    => '',
    ],
];
