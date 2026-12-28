<?php
/** @var array $contact Coordonnées (donnees/contact.php, chargé dans main.php) */

// Ce qu'on trouve derrière chaque lien, et l'action proposée
$descriptions = [
    'E-mail'   => ['Le plus simple pour me joindre',   'Cliquer pour copier l’adresse'],
    'LinkedIn' => ['Mon profil professionnel',          'Voir le profil'],
    'GitHub'   => ['Le code de mes projets',            'Voir mes dépôts'],
    'itch.io'  => ['Mes jeux, jouables en ligne',       'Jouer à mes jeux'],
];
?>
<header class="entete-page entete-contact">
    <h1>Contact</h1>
    <p>Une question, une proposition de stage ou simplement envie d’échanger sur un projet ? Écris-moi ou retrouve-moi sur mes profils.</p>
</header>

<section id="coordonnees" aria-label="Me retrouver">
    <ul class="cartes-contact">
        <?php foreach (liensContact($contact) as [$libelle, $url, $texte]): ?>
            <?php [$description, $action] = $descriptions[$libelle] ?? ['', 'Ouvrir']; ?>
            <li class="carte-contact carte-<?= e(strtolower(preg_replace('/[^a-z]/i', '', $libelle))) ?>">
                <span class="carte-contact-icone"><?= iconeContact($libelle) ?></span>
                <h2><?= e($libelle) ?></h2>
                <?php if ($description): ?>
                    <p><?= e($description) ?></p>
                <?php endif; ?>
                <a href="<?= e($url) ?>" <?= str_starts_with($url, 'http') ? 'target="_blank" rel="noopener"' : '' ?>>
                    <span class="carte-contact-adresse"><?= e($texte) ?></span>
                    <span class="carte-contact-action"><?= e($action) ?> <?= str_starts_with($url, 'http') ? '&nearr;' : '' ?></span>
                </a>
            </li>
        <?php endforeach; ?>

        <?php if (cvDisponible($contact)): ?>
            <li class="carte-contact carte-cv">
                <span class="carte-contact-icone"><?= iconeContact('CV') ?></span>
                <h2>CV</h2>
                <p>Mon parcours et mes compétences</p>
                <a href="<?= lienFichier($contact['cv']) ?>" download="CV_RAGUIN_Mateo.pdf">
                    <span class="carte-contact-adresse">CV_RAGUIN_Mateo.pdf</span>
                    <span class="carte-contact-action">Télécharger le PDF &darr;</span>
                </a>
            </li>
        <?php endif; ?>
    </ul>
</section>

<section id="emotions-mascotte">
    <h2>Fais réagir Xut</h2>
    <p>Xut, la mascotte que j’ai animée pendant la Nuit de l’info, attend en bas à droite. Choisis une émotion :</p>
    <?php
    // Clé = émotion de js/mascotte.js (Mascotte.emotions), valeur = [emoji, texte du bouton]
    $emotions = [
        'content'  => ['🙂', 'Content'],
        'joie'     => ['😄', 'Joie'],
        'surprise' => ['😮', 'Surprise'],
        'colere'   => ['😠', 'Colère'],
        'peur'     => ['😱', 'Peur'],
        'bizarre'  => ['👾', 'Bizarre'],
    ];
    ?>
    <div class="boutons-emotions">
        <?php foreach ($emotions as $cle => [$emoji, $texte]): ?>
            <button type="button" class="bouton-emotion" data-emotion="<?= e($cle) ?>">
                <span aria-hidden="true"><?= $emoji ?></span> <?= e($texte) ?>
            </button>
        <?php endforeach; ?>
    </div>
</section>
