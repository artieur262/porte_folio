<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titre) ?> | Mon Portfolio</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/projets.css">
</head>

<body>
    <header>
        <a href="main.php" class="logo">Mon Portfolio</a>
        <nav>
            <ul>
                <li><a href="main.php?page=accueil" <?= $page === 'accueil' ? 'aria-current="page"' : '' ?>>Accueil</a></li>
                <li><a href="main.php?page=apropos" <?= $page === 'apropos' ? 'aria-current="page"' : '' ?>>À propos</a></li>
                <li><a href="main.php?page=projets" <?= in_array($page, ['projets', 'projet']) ? 'aria-current="page"' : '' ?>>Projets</a></li>
                <li><a href="main.php?page=contact" <?= $page === 'contact' ? 'aria-current="page"' : '' ?>>Contact</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <?php require $vue; ?>
    </main>

    <footer>
        <p>&copy; <?= date('Y') ?> Mon Portfolio. Tous droits réservés.</p>
    </footer>
</body>

</html>
