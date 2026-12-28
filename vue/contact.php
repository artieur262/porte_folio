<?php
/** @var array $contact Coordonnées (donnees/contact.php, chargé dans main.php) */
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
