<?php
// Page complète d'un projet. Ces variables sont définies dans main.php avant l'inclusion :

/** @var array  $projet      Données du projet affiché */
/** @var string $nomProjet   Nom du fichier du projet (ex. hypermension) */
/** @var array  $projets     Tous les projets */
/** @var array  $competences Référentiel des compétences du BUT */
$p = $projet;

// La section « Ma contribution » n'apparaît que si le champ 'contribution' est rempli
$aContribution = trim($p['contribution'] ?? '') !== '';

// Sommaire de la page
$sommaire = [
    'contexte'    => 'Contexte',
    'methodes'    => 'Méthodes de travail',
    'resultats'   => 'Résultats',
    'competences' => 'Compétences travaillées',
];
if ($aContribution) {
    $sommaire['contribution'] = 'Ma contribution';
}
$sommaire['bilan'] = 'Bilan';

// Projets précédent et suivant
$noms      = array_keys($projets);
$position  = array_search($nomProjet, $noms, true);
$precedent = $noms[$position - 1] ?? null;
$suivant   = $noms[$position + 1] ?? null;
?>

<article class="fiche-projet">

    <!-- ===== En-tête ===== -->
    <header class="fiche-entete">
        <nav class="fil-ariane" aria-label="Fil d'Ariane">
            <a href="main.php?page=projets">Projets</a> <span aria-hidden="true">/</span> <span><?= e($p['titre']) ?></span>
        </nav>

        <div class="badges">
            <?php if (!empty($p['type'])): ?>
                <span class="badge badge-<?= e($p['type']) ?>"><?= e(TYPES_PROJET[$p['type']]) ?></span>
            <?php else: ?>
                <span class="badge badge-vide">Type à préciser</span>
            <?php endif; ?>
            <?php if (!empty($p['statut'])): ?>
                <span class="badge badge-statut"><?= e($p['statut']) ?></span>
            <?php endif; ?>
        </div>

        <h1><?= e($p['titre']) ?></h1>
        <p class="chapo"><?= e($p['resume']) ?></p>

        <?php if (!empty($p['liens'])): ?>
            <div class="fiche-liens">
                <?php foreach ($p['liens'] as $lien): ?>
                    <a class="bouton" href="<?= e($lien['url']) ?>" target="_blank" rel="noopener"><?= e($lien['texte']) ?> &nearr;</a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </header>

    <!-- ===== Bannière ===== -->
    <figure class="fiche-banniere">
        <?php if (imageDisponible($p['vignette'] ?? null)): ?>
            <img src="<?= e($p['vignette']) ?>" alt="Aperçu de <?= e($p['titre']) ?>">
        <?php else: ?>
            <div class="banniere-vide">Image du projet à ajouter<br><code><?= e($p['vignette'] ?? '') ?></code></div>
        <?php endif; ?>
    </figure>

    <!-- ===== Informations clés ===== -->
    <dl class="fiche-infos">
        <div>
            <dt>Cadre</dt>
            <dd><?= info($p['cadre'] ?? null) ?></dd>
        </div>
        <div>
            <dt>Période</dt>
            <dd><?= info($p['periode'] ?? null) ?></dd>
        </div>
        <div>
            <dt>Durée</dt>
            <dd><?= info($p['duree'] ?? null) ?></dd>
        </div>
        <div>
            <dt>Équipe</dt>
            <dd><?= info(texteEquipe($p['taille_equipe'] ?? null)) ?></dd>
        </div>
        <div>
            <dt>Technologies</dt>
            <dd>
                <?php if (!empty($p['technos'])): ?>
                    <ul class="technos">
                        <?php foreach ($p['technos'] as $techno): ?>
                            <li><?= e($techno) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <?= info(null) ?>
                <?php endif; ?>
            </dd>
        </div>
    </dl>

    <div class="fiche-corps">

        <!-- ===== Sommaire ===== -->
        <aside class="fiche-sommaire">
            <nav aria-label="Sommaire du projet">
                <p>Sur cette page</p>
                <ol>
                    <?php foreach ($sommaire as $ancre => $libelle): ?>
                        <li><a href="#<?= $ancre ?>"><?= e($libelle) ?></a></li>
                    <?php endforeach; ?>
                </ol>
            </nav>
        </aside>

        <div class="fiche-contenu">

            <section id="contexte">
                <h2>Contexte</h2>
                <?= contenu($p['contexte'] ?? '', 'Commande, contraintes, durée, seul ou en équipe...') ?>
            </section>

            <section id="methodes">
                <h2>Méthodes de travail</h2>
                <?= contenu($p['methodes'] ?? '', 'Organisation, outils, étapes du projet...') ?>
            </section>

            <section id="resultats">
                <h2>Résultats</h2>
                <?= contenu($p['resultats'] ?? '', 'Ce qui a été obtenu à la fin du projet.') ?>

                <?php if (!empty($p['preuves'])): ?>
                    <div class="galerie">
                        <?php foreach ($p['preuves'] as $preuve): ?>
                            <?= afficherPreuve($preuve) ?>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="a-completer">Captures d'écran, GIF ou vidéos à ajouter.</p>
                <?php endif; ?>
            </section>

            <section id="competences">
                <h2>Compétences travaillées</h2>
                <?php
                // Dans 'competences', on peut mélanger :
                //  - des savoir-faire en texte simple ('Programmation', 'UX/UI'...) → affichés en étiquettes
                //  - des compétences du BUT ('realiser' => ['ac' => [...], 'justification' => '...']) → cartes colorées
                $savoirFaire = array_filter($p['competences'] ?? [], 'is_string');
                $competencesBut = array_filter($p['competences'] ?? [], fn($v, $k) => is_string($k) && isset($competences[$k]), ARRAY_FILTER_USE_BOTH);
                ?>
                <?php if ($savoirFaire): ?>
                    <ul class="savoir-faire">
                        <?php foreach ($savoirFaire as $sf): ?>
                            <li><?= e($sf) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
                <?php if ($competencesBut): ?>
                    <div class="competences">
                        <?php foreach ($competencesBut as $cle => $travail): ?>
                            <?php $c = $competences[$cle]; ?>
                            <div class="competence" style="--couleur: <?= e($c['couleur']) ?>">
                                <header>
                                    <span class="competence-nom"><?= e($c['nom']) ?></span>
                                    <span class="competence-niveau">Niveau 2 · <?= e($c['niveau']) ?></span>
                                </header>
                                <?php if (!empty($travail['ac'])): ?>
                                    <ul class="ac">
                                        <?php foreach ($travail['ac'] as $num): ?>
                                            <?php if (isset($c['ac'][$num])): ?>
                                                <li><strong>AC <?= (int) $num ?></strong> <?= e($c['ac'][$num]) ?></li>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                                <?= contenu(isset($travail['justification']) ? '<p>' . e($travail['justification']) . '</p>' : '', 'Justification à rédiger.') ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php elseif (!$savoirFaire): ?>
                    <p class="a-completer">Compétences du BUT et apprentissages critiques (AC) à associer à ce projet.</p>
                <?php endif; ?>
            </section>

            <?php if ($aContribution): ?>
                <section id="contribution">
                    <h2>Ma contribution</h2>
                    <?= $p['contribution'] ?>
                </section>
            <?php endif; ?>

            <section id="bilan">
                <h2>Bilan</h2>
                <div class="bilan">
                    <div>
                        <h3>Apprentissages techniques</h3>
                        <?= contenu($p['apprentissages']['techniques'] ?? '') ?>
                    </div>
                    <?php // Affiché seulement si le champ 'humains' existe dans le projet 
                    ?>
                    <?php if (array_key_exists('humains', $p['apprentissages'] ?? [])): ?>
                        <div>
                            <h3>Apprentissages humains</h3>
                            <?= contenu($p['apprentissages']['humains']) ?>
                        </div>
                    <?php endif; ?>

                </div>
            </section>

        </div>
    </div>

    <!-- ===== Navigation entre projets ===== -->
    <nav class="fiche-navigation" aria-label="Autres projets">
        <?php if ($precedent): ?>
            <a class="precedent" href="<?= lienProjet($precedent) ?>">
                <span>&larr; Projet précédent</span><?= e($projets[$precedent]['titre']) ?>
            </a>
        <?php endif; ?>
        <a class="tous" href="main.php?page=projets">Tous les projets</a>
        <?php if ($suivant): ?>
            <a class="suivant" href="<?= lienProjet($suivant) ?>">
                <span>Projet suivant &rarr;</span><?= e($projets[$suivant]['titre']) ?>
            </a>
        <?php endif; ?>
    </nav>
</article>