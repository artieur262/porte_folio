<?php

/** @var array $projets Tous les projets (défini dans main.php) */
// Page d'accueil : présentation + ancien contenu de la page « À propos ».
?>
<section id="presentation">
    <h1>RAGUIN Matéo</h1>
    <p>Étudiant en BUT Informatique parcours RADV (Réalisation d'Applications et Développement Web) à l'IUT de Montpellier-Sète.</p>
    <a href="main.php?page=projets">Voir mes projets</a>
</section>

<section id="qui-suis-je">
    <h2>Qui suis-je ?</h2>
    <p>Je me suis orienté vers les études d'informatique, un domaine qui m'intéresse particulièrement et dans lequel j'aime apprendre, expérimenter et relever de nouveaux défis.
        Curieux de nature, j'aime approfondir de nouveaux sujets, comprendre comment les choses fonctionnent et développer mes compétences.
        J'apprécie également les échanges, le travail en équipe et les projets collectifs.</p>
</section>

<section id="parcours">
    <h2>Parcours</h2>
    <ul>
        <li>
            <h3>BUT Informatique, parcours RA-DV</h3>
            <p>IUT de Montpellier-Sète · 2024-2028</p>
        </li>
        <li>
            <h3>Baccalauréat Maths / NSI</h3>
            <p>Lycée Dhuoda · 2021-2024</p>
        </li>
        <li>
            <h3>Cadet de la gendarmerie</h3>
            <p>2023-2024</p>
        </li>
    </ul>
</section>

<section id="objectifs">
    <h2>Objectifs</h2>
    <p>Après le BUT Informatique, je souhaite poursuivre mes études en école d'ingénieur en informatique.</p>
</section>

<section id="competences">
    <h2>Compétences</h2>
    <ul>
        <li>Python</li>
        <li>Java</li>
        <li>SQL</li>
        <li>HTML / CSS</li>
        <li>PHP</li>
        <li>Typescript</li>
        <li>Scrum</li>
        <li>Git</li>

    </ul>
</section>

<section id="projets-recents">
    <h2>Projets récents</h2>
    <ul>
        <?php foreach ($projets as $nom => $projet): ?>
            <li>
                <a href="<?= lienProjet($nom) ?>"><?= e($projet['titre']) ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
</section>