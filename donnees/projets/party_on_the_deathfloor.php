<?php
// Voir _modele.php pour l'explication de chaque champ.

return [
    'titre'  => 'Party on the Deathfloor',
    'ordre'  => 4,
    'resume' => 'Jeu réalisé pendant une game jam.',

    'type'          => 'Événement',   // à préciser : 'academique', 'personnel' ou 'professionnel'
    'cadre'         => 'Game jam',   // nom de la jam (ex. Game Jam IUT 2025)
    'statut'        => 'Terminé',
    'periode'       => '',
    'duree'         => '',     // ex. 48 h
    'taille_equipe' => null,
    'technos'       => [],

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
