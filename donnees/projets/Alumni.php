<?php
// MODÈLE DE PROJET : copie ce fichier, renomme-le (ex. mon_projet.php, sans "_" au début)
// et remplis les champs. Le nom du fichier sert d'adresse : main.php?page=projet&nom=mon_projet
// Un champ laissé vide s'affiche « À compléter » sur le site.
// Les textes longs s'écrivent entre <<<'HTML' et HTML : on peut y mettre des apostrophes et des balises.

return [
    'titre'  => 'Alumni',                     // titre du projet
    'ordre'  => 1,                     // position dans la liste (1 = en premier)
    'resume' => 'Site web pour les anciens étudiants de l’IUT de Montpellier-Sète.',

    // ---- Informations clés ----
    'type'          => 'academique',    // 'academique', 'personnel', 'professionnel' ou 'evenement'
    'cadre'         => 'academique (SAÉ 3)',      // SAÉ, game jam, Nuit de l'info, stage...
    'statut'        => 'Terminé',       // Terminé, En cours, Prototype...
    'periode'       => 'Oct 2026 – jun 2027',
    'duree'         => '4 mois',
    'taille_equipe' => 5,
    'technos'       => ['PHP', 'HTML', "CSS", 'JavaScript', 'SQL',  'Git'],  // liste des technologies utilisées

    'vignette' => 'images/projets/mon_projet/vignette.png',   // image de la carte et de la bannière
    'liens'    => [
        ['texte' => 'Code source', 'url' => 'https://github.com/Aethiryn/SAE-S3'],
        // ['texte' => 'Démo',        'url' => 'https://...'],
    ],

    // ---- Contexte : commande, contraintes, durée, seul ou en équipe ----
    'contexte' => <<<'HTML'
        <p>Un client nous a demandé de créer un site web pour les anciens étudiants de l’IUT de Montpellier-Sète.
        </p>
        HTML,

    // ---- Méthodes de travail : organisation, outils, étapes ----
    'methodes' => <<<'HTML'
        <p>Notre approche a été de suivre une méthode agile (SCRUM), en utilisant Trello pour la gestion des tâches et Git pour le contrôle de version.
            Nous avons divisé le projet en sprints de deux semaines, avec des réunions quotidiennes pour suivre l'avancement et ajuster les priorités.

        </p>
        HTML,

    // ---- Résultats obtenus ----
    'resultats' => <<<'HTML'
        <p>Le projet n'est pas encore terminé, mais à ce jour, nous avons fait des progrès significatifs.
            À ce jour, nous avons mis en place une page de connexion, une page d'inscription, une page de profil et des gestions des alumnis pour les administrateurs.
        </p>
        HTML,

    // ---- Preuves : captures, GIF, vidéos (mp4/webm) commentés ----
    'preuves' => [
        ['fichier' => 'images/projets/mon_projet/capture1.png', 'legende' => 'Ce que montre la capture.'],
        // ['fichier' => 'images/projets/mon_projet/demo.mp4',     'legende' => 'Vidéo de démonstration.'],
    ],

    // ---- Compétences du BUT (clés et AC : voir donnees/competences.php) ----
    // Proposition à relire et compléter avec tes propres exemples
    'competences' => [
        'realiser' => [
            'ac'            => [1, 3],
            'justification' => 'À partir de la demande du client, nous avons développé les fonctionnalités attendues : connexion, inscription, profil et gestion des alumni par les administrateurs, en PHP avec une structure de code partagée par toute l\'équipe.',
        ],
        'gerer' => [
            'ac'            => [1],
            'justification' => 'J\'ai conçu la base de données du site : les tables et leurs relations pour les comptes, les profils des alumni et l\'administration.',
        ],
        'conduire' => [
            'ac'            => [4],
            'justification' => 'Nous avons suivi la méthode Scrum : sprints de deux semaines, réunions quotidiennes et tâches suivies sur Trello.',
        ],
        'collaborer' => [
            'ac'            => [3],
            'justification' => 'Le projet s\'est fait à cinq : les réunions quotidiennes et Git nous ont permis de nous coordonner et de travailler en parallèle sans nous gêner.',
        ],
    ],

    // ---- Contribution personnelle (obligatoire pour un projet en équipe) ----
    'contribution' => <<<'HTML'
        <ul>
            <li>la conception de la base de données</li>
        </ul>
        HTML,

    // ---- Bilan : apprentissages techniques et humains ----
    'apprentissages' => [
        'techniques' => <<<'HTML'
            <p>Comment s'organisé dans un projet avec d'autres personnes.</p>
            HTML,
        'humains' => <<<'HTML'
            <p>Les compétences en travail en équipe et en communication.</p>
            HTML,
    ],
];
