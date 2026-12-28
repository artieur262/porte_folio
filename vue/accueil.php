<?php

/** @var array $projets Tous les projets (défini dans main.php) */ ?>
<section id="presentation">
    <h1>RAGUIN Matéo</h1>
    <p>Étudiant en BUT Informatique (parcours RADV) à l'IUT de Montpellier-Sète.</p>
    <a href="main.php?page=projets">Voir mes projets</a>
</section>

<section id="projets-recents">
    <h2>Projets récents</h2>
    <ul>
        <?php foreach ($projets as $nom => $projet): ?>
            <li>
                <a href="<?= lienProjet($nom) ?>"><?= htmlspecialchars($projet['titre']) ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
</section>