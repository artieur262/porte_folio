<?php
// MODÈLE de configuration de l'envoi des mails du formulaire de contact.
// Copie ce fichier en config/mail.php et remplis-le. config/mail.php contient ton mot de passe :
// il est dans .gitignore, ne le mets jamais sur GitHub.
//
// Exemple avec Gmail : active la validation en 2 étapes sur ton compte Google, puis crée un
// « mot de passe d'application » (https://myaccount.google.com/apppasswords) et colle-le ci-dessous.

return [
    'hote'         => 'smtp.gmail.com',   // serveur SMTP
    'port'         => 587,                // 587 (STARTTLS) ou 465 (SSL)
    'securite'     => 'tls',              // 'tls' pour le port 587, 'ssl' pour le port 465
    'utilisateur'  => 'ton.adresse@gmail.com',
    'mot_de_passe' => 'mot de passe d\'application',

    'expediteur'   => 'ton.adresse@gmail.com',   // en général la même adresse que 'utilisateur'
    'destinataire' => 'ton.adresse@gmail.com',   // où tu veux recevoir les messages
];
