<h1>Projets</h1>

<section id="liste-projets">
    <?php foreach ($projets as $nom => $projet): ?>
        <article class="carte-projet">
            <h2><?= htmlspecialchars($projet['titre']) ?></h2>
            <p><?= htmlspecialchars($projet['resume']) ?></p>
            <a href="main.php?page=projet&amp;nom=<?= urlencode($nom) ?>">En savoir plus</a>
        </article>
    <?php endforeach; ?>
</section>
