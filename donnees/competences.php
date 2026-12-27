<?php
// Référentiel des compétences du BUT Informatique, niveau 2 (source : Portfolio BUT 2.pdf).
// Dans un projet, on cite une compétence par sa clé (ex. 'realiser') et ses AC par leur numéro.

return [
    'realiser' => [
        'nom'     => 'Réaliser',
        'niveau'  => 'Partir des exigences et aller jusqu’à une application complète',
        'couleur' => '#c62828',
        'ac'      => [
            1 => 'Élaborer et implémenter les spécifications fonctionnelles et non fonctionnelles à partir des exigences',
            2 => 'Appliquer des principes d’accessibilité et d’ergonomie',
            3 => 'Adopter de bonnes pratiques de conception et de programmation',
            4 => 'Vérifier et valider la qualité de l’application par les tests',
        ],
    ],
    'optimiser' => [
        'nom'     => 'Optimiser',
        'niveau'  => 'Sélectionner les algorithmes adéquats pour répondre à un problème donné',
        'couleur' => '#e8711c',
        'ac'      => [
            1 => 'Choisir des structures de données complexes adaptées au problème',
            2 => 'Utiliser des techniques algorithmiques adaptées pour des problèmes complexes',
            3 => 'Comprendre les enjeux et moyens de sécurisation des données et du code',
            4 => 'Évaluer l’impact environnemental et sociétal des solutions proposées',
        ],
    ],
    'administrer' => [
        'nom'     => 'Administrer',
        'niveau'  => 'Déployer des services dans une architecture réseau',
        'couleur' => '#d49a00',
        'ac'      => [
            1 => 'Concevoir et développer des applications communicantes',
            2 => 'Utiliser des serveurs et des services réseaux virtualisés',
            3 => 'Sécuriser les services et données d’un système',
        ],
    ],
    'gerer' => [
        'nom'     => 'Gérer',
        'niveau'  => 'Optimiser une base de données, interagir avec une application et mettre en œuvre la sécurité',
        'couleur' => '#5e9e1f',
        'ac'      => [
            1 => 'Optimiser les modèles de données de l’entreprise',
            2 => 'Assurer la confidentialité des données (intégrité et sécurité)',
            3 => 'Organiser la restitution de données à travers la programmation et la visualisation',
            4 => 'Manipuler des données hétérogènes',
        ],
    ],
    'conduire' => [
        'nom'     => 'Conduire',
        'niveau'  => 'Appliquer une démarche de suivi de projet en fonction des besoins métiers des clients et des utilisateurs',
        'couleur' => '#2a4a8f',
        'ac'      => [
            1 => 'Identifier les processus présents dans une organisation en vue d’améliorer les systèmes d’information',
            2 => 'Formaliser les besoins du client et de l’utilisateur',
            3 => 'Identifier les critères de faisabilité d’un projet informatique',
            4 => 'Définir et mettre en œuvre une démarche de suivi de projet',
        ],
    ],
    'collaborer' => [
        'nom'     => 'Collaborer',
        'niveau'  => 'Situer son rôle et ses missions au sein d’une équipe informatique',
        'couleur' => '#6b6b5a',
        'ac'      => [
            1 => 'Comprendre la diversité, la structure et la dimension de l’informatique dans une organisation',
            2 => 'Appliquer une démarche pour intégrer une équipe informatique au sein d’une organisation',
            3 => 'Mobiliser les compétences interpersonnelles pour intégrer une équipe informatique',
            4 => 'Rendre compte de son activité professionnelle',
        ],
    ],
];
