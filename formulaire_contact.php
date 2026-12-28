<?php
// Traitement du formulaire de la page Contact : vérifie les champs puis envoie le message par mail (SMTP).

use PHPMailer\PHPMailer\Exception as ExceptionMail;
use PHPMailer\PHPMailer\PHPMailer;

const CONTACT_LONGUEUR_MAX   = 5000;  // caractères maximum dans un message
const CONTACT_DELAI_MINIMUM  = 3;     // secondes : un humain met plus de temps à remplir le formulaire
const CONTACT_DELAI_ENTRE_ENVOIS = 60; // secondes entre deux envois depuis le même navigateur

/** Jeton à mettre dans le formulaire : protège contre les envois depuis un autre site. */
function jetonFormulaireContact(): string
{
    if (empty($_SESSION['contact_jeton'])) {
        $_SESSION['contact_jeton'] = bin2hex(random_bytes(16));
    }
    $_SESSION['contact_affiche_a'] = time();
    return $_SESSION['contact_jeton'];
}

/**
 * Vérifie et envoie le formulaire.
 * @return array{succes: bool, erreurs: string[], valeurs: array<string, string>}
 */
function traiterFormulaireContact(array $post): array
{
    $valeurs = [
        'nom'     => trim((string) ($post['nom'] ?? '')),
        'email'   => trim((string) ($post['email'] ?? '')),
        'message' => trim((string) ($post['message'] ?? '')),
    ];
    $resultat = ['succes' => false, 'erreurs' => [], 'valeurs' => $valeurs];

    // --- Protections contre les robots ---
    if (!hash_equals($_SESSION['contact_jeton'] ?? '', (string) ($post['jeton'] ?? ''))) {
        $resultat['erreurs'][] = 'La page a expiré, recharge-la puis réessaie.';
        return $resultat;
    }
    // Champ caché « site » : invisible pour un humain, rempli par les robots → on fait semblant d'avoir envoyé.
    if (($post['site'] ?? '') !== '' || time() - ($_SESSION['contact_affiche_a'] ?? 0) < CONTACT_DELAI_MINIMUM) {
        return ['succes' => true, 'erreurs' => [], 'valeurs' => []];
    }
    if (time() - ($_SESSION['contact_dernier_envoi'] ?? 0) < CONTACT_DELAI_ENTRE_ENVOIS) {
        $resultat['erreurs'][] = 'Tu viens déjà d\'envoyer un message, attends une minute avant d\'en envoyer un autre.';
        return $resultat;
    }

    // --- Vérification des champs ---
    if ($valeurs['nom'] === '' || mb_strlen($valeurs['nom']) > 100) {
        $resultat['erreurs'][] = 'Indique ton nom (100 caractères maximum).';
    }
    if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $resultat['erreurs'][] = 'L\'adresse e-mail n\'est pas valide.';
    }
    if ($valeurs['message'] === '' || mb_strlen($valeurs['message']) > CONTACT_LONGUEUR_MAX) {
        $resultat['erreurs'][] = 'Écris un message (' . CONTACT_LONGUEUR_MAX . ' caractères maximum).';
    }
    if ($resultat['erreurs']) {
        return $resultat;
    }

    // --- Envoi ---
    $fichierConfig = __DIR__ . '/config/mail.php';
    if (!is_file($fichierConfig) || !is_file(__DIR__ . '/vendor/autoload.php')) {
        error_log('Formulaire de contact : config/mail.php ou vendor/ manquant.');
        $resultat['erreurs'][] = 'L\'envoi de messages n\'est pas encore configuré. Écris-moi directement par e-mail.';
        return $resultat;
    }
    $config = require $fichierConfig;
    if (empty($config['utilisateur']) || empty($config['mot_de_passe']) || empty($config['destinataire'])) {
        error_log('Formulaire de contact : compte d\'envoi non rempli dans config/mail.php.');
        $resultat['erreurs'][] = 'L\'envoi de messages n\'est pas encore configuré. Écris-moi directement par e-mail.';
        return $resultat;
    }
    $config['expediteur'] = $config['expediteur'] ?: $config['utilisateur'];
    require_once __DIR__ . '/vendor/autoload.php';

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = $config['hote'];
        $mail->Port       = (int) $config['port'];
        $mail->SMTPSecure = $config['securite'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $config['utilisateur'];
        $mail->Password   = $config['mot_de_passe'];
        $mail->CharSet    = PHPMailer::CHARSET_UTF8;

        // Le mail part de ton adresse ; « Répondre » écrit directement au visiteur.
        $mail->setFrom($config['expediteur'], 'Portfolio');
        $mail->addAddress($config['destinataire']);
        $mail->addReplyTo($valeurs['email'], $valeurs['nom']);

        $mail->Subject = 'Portfolio : message de ' . $valeurs['nom'];
        $mail->Body    = "Nouveau message envoyé depuis la page Contact du portfolio.\n\n"
            . "Nom : {$valeurs['nom']}\n"
            . "E-mail : {$valeurs['email']}\n"
            . 'Date : ' . date('d/m/Y H:i') . "\n\n"
            . "Message :\n{$valeurs['message']}\n";

        $mail->send();
    } catch (ExceptionMail $erreur) {
        error_log('Formulaire de contact : ' . $mail->ErrorInfo);
        $resultat['erreurs'][] = 'Le message n\'a pas pu être envoyé. Réessaie plus tard ou écris-moi directement par e-mail.';
        return $resultat;
    }

    $_SESSION['contact_dernier_envoi'] = time();
    return ['succes' => true, 'erreurs' => [], 'valeurs' => []];
}
