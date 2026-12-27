<?php
// Voir _modele.php pour l'explication de chaque champ.

return [
    'titre'  => 'Game jams',
    'ordre'  => 3,
    'resume' => 'Les jeux réalisés pendant des game jams.',

    'type'          => null,   // à préciser : 'academique', 'personnel' ou 'professionnel'
    'cadre'         => 'Game jam',
    'statut'        => 'Terminé',
    'periode'       => '',
    'duree'         => '',
    'taille_equipe' => null,
    'role'          => '',
    'technos'       => [],

    'vignette' => 'images/projets/game_jam/vignette.png',
    'liens'    => [
        ['texte' => 'Broken Chariot',          'url' => 'https://tachubletran.itch.io/broken-chariot'],
        ['texte' => 'Dream of Melody',         'url' => 'https://flosiba.itch.io/dream-of-melody'],
        ['texte' => 'Party on the Deathfloor', 'url' => 'https://artieur262n2.itch.io/party-on-the-deathfloor'],
    ],

    'contexte' => <<<'HTML'
        <p>j'ai fais plusieurs jeux pour le game jam,</p>
        HTML,

    'methodes'  => '',
    'resultats' => '',

    'preuves' => [
        ['fichier' => 'images/projets/game_jam/broken_chariot.png',          'legende' => 'Broken Chariot'],
        ['fichier' => 'images/projets/game_jam/dream_of_melody.png',         'legende' => 'Dream of Melody'],
        ['fichier' => 'images/projets/game_jam/party_on_the_deathfloor.png', 'legende' => 'Party on the Deathfloor'],
    ],

    'competences' => [],

    'contribution' => '',

    'apprentissages' => [
        'techniques' => '',
        'humains'    => '',
    ],
];
