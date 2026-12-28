<?php
/** @var array $projets Tous les projets (défini dans main.php) */

// Nombre de projets par type, pour les filtres
$nbParType = array_count_values(array_filter(array_column($projets, 'type')));
?>
<header class="entete-page">
    <h1>Projets</h1>
    <p>Mes réalisations en informatique depuis le début du BUT : projets académiques, personnels et professionnels.</p>
</header>

<div class="filtres" role="group" aria-label="Filtrer les projets" hidden>
    <button type="button" class="filtre" data-filtre="tous" aria-pressed="true">
        Tous <span><?= count($projets) ?></span>
    </button>
    <?php foreach (TYPES_PROJET as $cle => $libelle): ?>
        <?php if (!empty($nbParType[$cle])): ?>
            <button type="button" class="filtre" data-filtre="<?= e($cle) ?>" aria-pressed="false">
                <?= e($libelle) ?> <span><?= $nbParType[$cle] ?></span>
            </button>
        <?php endif; ?>
    <?php endforeach; ?>
</div>

<section id="liste-projets">
    <?php foreach ($projets as $nom => $p): ?>
        <article class="carte-projet" data-type="<?= e($p['type'] ?? '') ?>">
            <div class="carte-vignette">
                <?php if (imageDisponible($p['vignette'] ?? null)): ?>
                    <img src="<?= e($p['vignette']) ?>" alt="" loading="lazy">
                <?php else: ?>
                    <span aria-hidden="true"><?= e(mb_substr($p['titre'], 0, 1)) ?></span>
                <?php endif; ?>
            </div>

            <div class="carte-corps">
                <div class="badges">
                    <?php if (!empty($p['type'])): ?>
                        <span class="badge badge-<?= e($p['type']) ?>"><?= e(TYPES_PROJET[$p['type']]) ?></span>
                    <?php endif; ?>
                    <?php if (!empty($p['statut'])): ?>
                        <span class="badge badge-statut"><?= e($p['statut']) ?></span>
                    <?php endif; ?>
                </div>

                <h2><a href="<?= lienProjet($nom) ?>"><?= e($p['titre']) ?></a></h2>
                <p><?= e($p['resume']) ?></p>

                <?php if (!empty($p['technos'])): ?>
                    <ul class="technos">
                        <?php foreach ($p['technos'] as $techno): ?>
                            <li><?= e($techno) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <span class="carte-lien" aria-hidden="true">Voir le projet &rarr;</span>
            </div>
        </article>
    <?php endforeach; ?>
</section>

<script src="<?= version('js/projets.js') ?>"></script>
