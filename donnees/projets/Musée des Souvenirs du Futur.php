²<?php
    // MODÈLE DE PROJET : copie ce fichier, renomme-le (ex. mon_projet.php, sans "_" au début)
    // et remplis les champs. Le nom du fichier sert d'adresse : main.php?page=projet&nom=mon_projet
    // Un champ laissé vide s'affiche « À compléter » sur le site.
    // Les textes longs s'écrivent entre <<<'HTML' et HTML : on peut y mettre des apostrophes et des balises.

    return [
        'titre'  => 'Musée des Souvenirs du Futur',                     // titre du projet
        'ordre'  => 6,                     // position dans la liste (1 = en premier)
        'mascotte' => true,                // affiche la mascotte Xut sur la page de ce projet
        'resume' => 'Une phrase qui décrit le projet.',

        // ---- Informations clés ----
        'type'          => 'Événement',    // 'academique', 'personnel', 'professionnel' ou 'evenement'
        'cadre'         => 'Nuit de l\'info 2026',      // SAÉ, game jam, Nuit de l'info, stage...
        'statut'        => 'Terminé',       // Terminé, En cours, Prototype...
        'periode'       => '2026',
        'duree'         => '15 heures',
        'taille_equipe' => '11 personnes',               // un nombre, ou "seul" ; null = pas encore renseigné
        'technos'       => ['TypeScript', 'React', 'HTML', 'CSS', 'Git'],

        'vignette' => 'images/projets/musee_souvenirs_futur/vignette.png',   // image de la carte et de la bannière
        'liens'    => [
            ['texte' => 'Code source', 'url' => 'https://github.com/Batpit21/NDI2026'],
            ['texte' => 'Démo',        'url' => 'https://ndi.bradelet.fr/'],
        ],

        // ---- Contexte : commande, contraintes, durée, seul ou en équipe ----
        'contexte' => <<<'HTML'
        <p>
            Ce projet a été réalisé dans le cadre de la Nuit de l'info 2026, un événement annuel où les participants travaillent en équipe pour développer un projet en un temps limité.
        </p>
        HTML,

        // ---- Méthodes de travail : organisation, outils, étapes ----
        'methodes' => <<<'HTML'
        <p>
            Nous avons profité de la Nuit de l'info pour découvrir de nouvelles technologies et frameworks, notamment React et TypeScript. Nous avons utilisé Git pour le contrôle de version et Trello pour la gestion des tâches. 
        </p>
        HTML,

        // ---- Résultats obtenus ----
        'resultats' => <<<'HTML'
        <p>
            Nous avons rencontré plusieurs difficultés, notamment des problèmes de framework boster à l'IA rempli de bugs, on a donc du changer de framework pour un autre plus stable, ce qui nous a fait perdre beaucoup de temps. Malgré cela, nous avons réussi à terminer le projet dans les temps impartis et à obtenir un résultat fonctionnel.
        </p>
        HTML,

        // ---- Preuves : captures, GIF, vidéos (mp4/webm) commentés ----
        // Ajoute 'pleine_largeur' => true à une preuve pour qu'elle prenne toute la largeur.
        'preuves' => [
            ['fichier' => 'images/projets/musee_souvenirs_futur/capture1.png', 'legende' => 'Ce que montre la capture.', 'pleine_largeur' => true],
            // ['fichier' => 'images/projets/musee_souvenirs_futur/demo.mp4',     'legende' => 'Vidéo de démonstration.'],
        ],

        // ---- Compétences du BUT (clés et AC : voir donnees/competences.php) ----
        // Proposition à relire et compléter avec tes propres exemples
        'competences' => [
            'realiser' => [
                'ac'            => [2, 3],
                'justification' => 'J\'ai intégré et animé la mascotte Xut en TypeScript : elle réagit aux événements du jeu, et ses animations se coupent quand l\'utilisateur demande moins d\'animations dans son système (accessibilité).',
            ],
            'conduire' => [
                'ac'            => [3],
                'justification' => 'Le premier framework, généré avec l\'IA, était trop instable : nous avons évalué qu\'il ne permettait pas de finir dans les temps et nous en avons changé pour un framework plus fiable.',
            ],
            'collaborer' => [
                'ac'            => [3],
                'justification' => 'Nous étions onze pendant 15 heures : il a fallu se répartir le travail et communiquer en continu (Git, Trello) pour rendre un résultat fonctionnel à temps.',
            ],
        ],

        // ---- Contribution personnelle (obligatoire pour un projet en équipe) ----
        // Laisse '' (vide) pour un projet fait seul : la section disparaîtra de la page.
        'contribution' => <<<'HTML'
        <p>
            j'ai participé à l'intégration et à l'animation de la mascotte (Xut).
        </p>
        HTML,

        // ---- Bilan : apprentissages techniques et humains ----
        // Supprime la ligne 'humains' si elle ne concerne pas ce projet : le bloc disparaîtra de la page.
        'apprentissages' => [
            'techniques' => <<<'HTML'
            <p>Ce que j'ai appris techniquement.</p>
            HTML,
            'humains' => <<<'HTML'
            <p>Ce que j'ai appris sur le travail en équipe, la communication...</p>
            HTML,
        ],
    ];
