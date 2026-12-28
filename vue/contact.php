<?php
/** @var array  $contact      Coordonnées (donnees/contact.php, chargé dans main.php) */
/** @var array  $formulaire   Résultat du formulaire : succes, erreurs, valeurs (main.php) */
/** @var string $jetonContact Jeton anti-robots du formulaire (main.php) */
$v = $formulaire['valeurs'];
?>
<h1>Contact</h1>

<section id="coordonnees">
    <h2>Me retrouver</h2>
    <ul>
        <?php foreach (liensContact($contact) as [$libelle, $url, $texte]): ?>
            <li><?= e($libelle) ?> : <a href="<?= e($url) ?>" <?= str_starts_with($url, 'http') ? 'target="_blank" rel="noopener"' : '' ?>><?= e($texte) ?></a></li>
        <?php endforeach; ?>
    </ul>
</section>

<section id="formulaire-contact">
    <h2>M'écrire</h2>

    <?php if ($formulaire['succes']): ?>
        <p class="alerte alerte-succes" role="status">Merci, ton message a bien été envoyé ! Je te réponds au plus vite.</p>
    <?php endif; ?>

    <?php if ($formulaire['erreurs']): ?>
        <div class="alerte alerte-erreur" role="alert">
            <ul>
                <?php foreach ($formulaire['erreurs'] as $erreur): ?>
                    <li><?= e($erreur) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Traité par formulaire_contact.php (appelé dans main.php), envoi par SMTP : voir config/mail.exemple.php -->
    <form action="main.php?page=contact#formulaire-contact" method="post">
        <input type="hidden" name="jeton" value="<?= e($jetonContact) ?>">

        <!-- Piège à robots : champ invisible, laissé vide par les humains -->
        <div class="champ-piege" aria-hidden="true">
            <label for="site">Ne pas remplir</label>
            <input type="text" id="site" name="site" tabindex="-1" autocomplete="off">
        </div>

        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" maxlength="100" autocomplete="name" required value="<?= e($v['nom'] ?? '') ?>">

        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" autocomplete="email" required value="<?= e($v['email'] ?? '') ?>">

        <label for="message">Message</label>
        <textarea id="message" name="message" rows="6" maxlength="<?= CONTACT_LONGUEUR_MAX ?>" required><?= e($v['message'] ?? '') ?></textarea>

        <button type="submit">Envoyer</button>
    </form>
</section>
