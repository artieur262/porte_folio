<?php
// Gabarit commun. Ces variables sont définies dans main.php avant l'inclusion :

/** @var string $titre Titre de la page */
/** @var string $page  Page demandée (accueil, projets, projet...) */
/** @var string $vue   Fichier de la vue à afficher */
/** @var array  $projets Tous les projets, pour le sous-menu */
/** @var array  $contact Coordonnées, pour le pied de page */
$projetActuel = $nomProjet ?? null;   // projet affiché, s'il y en a un
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titre) ?> | Mon Portfolio</title>
    <link rel="stylesheet" href="<?= version('css/style.css') ?>">
    <link rel="stylesheet" href="<?= version('css/projets.css') ?>">
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <script src="<?= version('js/copier-email.js') ?>" defer></script>
    <?php
    // Mascotte : accueil, contact, et projets qui ont 'mascotte' => true (le Musée des Souvenirs du Futur)
    $pageMascotte = match (true) {
        in_array($page, ['accueil', 'contact'], true)    => $page,
        $page === 'projet' && !empty($projet['mascotte']) => 'musee',
        default                                          => null,
    };
    ?>
    <?php if ($pageMascotte): ?>
        <link rel="stylesheet" href="<?= version('css/mascotte.css') ?>">
        <script src="<?= version('js/mascotte.js') ?>" data-images="images/mascotte" data-page="<?= $pageMascotte ?>"></script>
    <?php endif; ?>
</head>

<body>
    <header>
        <a href="main.php" class="logo">Portfolio : RAGUIN Matéo</a>
        <nav>
            <ul>
                <li><a href="main.php?page=accueil" <?= $page === 'accueil' ? 'aria-current="page"' : '' ?>>Accueil</a></li>
                <li class="menu-deroulant">
                    <a href="main.php?page=projets" class="<?= in_array($page, ['projets', 'projet']) ? 'actif' : '' ?>" <?= $page === 'projets' ? 'aria-current="page"' : '' ?>>Projets</a>
                    <ul class="sous-menu">
                        <li><a href="main.php?page=projets" <?= $page === 'projets' ? 'aria-current="page"' : '' ?>>Tous les projets</a></li>
                        <?php foreach ($projets as $nomMenu => $projetMenu): ?>
                            <li>
                                <a href="<?= lienProjet($nomMenu) ?>" <?= $nomMenu === $projetActuel ? 'aria-current="page"' : '' ?>>
                                    <?= e($projetMenu['titre']) ?>
                                    <?php if (!empty($projetMenu['type'])): ?>
                                        <small><?= e(TYPES_PROJET[$projetMenu['type']] ?? '') ?></small>
                                    <?php endif; ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                <li><a href="main.php?page=contact" <?= $page === 'contact' ? 'aria-current="page"' : '' ?>>Contact</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <?php require $vue; ?>
    </main>

    <footer>
        <?php $liensContact = liensContact($contact); ?>
        <?php if ($liensContact): ?>
            <ul class="footer-contact">
                <?php foreach ($liensContact as [$libelle, $url, $texte]): ?>
                    <li>
                        <a class="footer-lien" href="<?= e($url) ?>" title="<?= str_starts_with($url, 'mailto:') ? 'Cliquer pour copier : ' : '' ?><?= e($texte) ?>" <?= str_starts_with($url, 'http') ? 'target="_blank" rel="noopener"' : '' ?>>
                            <?= iconeContact($libelle) ?>
                            <span><?= e($libelle) ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <p>&copy; <?= date('Y') ?> <?= e($contact['nom'] ?: 'Mon Portfolio') ?>. Tous droits réservés.</p>
    </footer>
</body>

</html>