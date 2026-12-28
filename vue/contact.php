<?php /** @var array $contact Coordonnées (donnees/contact.php, chargé dans main.php) */ ?>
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
    <!-- Formulaire non branché : le traitement de l'envoi reste à faire. -->
    <form action="#" method="post">
        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" required>

        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" required>

        <label for="message">Message</label>
        <textarea id="message" name="message" rows="6" required></textarea>

        <button type="submit">Envoyer</button>
    </form>
</section>
