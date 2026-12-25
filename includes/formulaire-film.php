<?php
?>
<?php if (!empty($erreurs)): ?>
    <div class="erreurs">Le formulaire contient <?= count($erreurs) ?> erreur(s). Corrigez-les puis réessayez.</div>
<?php endif; ?>

<form method="post" action="<?= echapperHtml($action) ?>" novalidate>
    <?= champCsrf() ?>

    <label for="titre">Titre</label>
    <input type="text" id="titre" name="titre" value="<?= echapperHtml($film["titre"]) ?>">
    <?php if (isset($erreurs["titre"])): ?><p class="erreur-champ"><?= echapperHtml($erreurs["titre"]) ?></p><?php endif; ?>

    <label for="realisateur">Réalisateur</label>
    <input type="text" id="realisateur" name="realisateur" value="<?= echapperHtml($film["realisateur"]) ?>">
    <?php if (isset($erreurs["realisateur"])): ?><p class="erreur-champ"><?= echapperHtml($erreurs["realisateur"]) ?></p><?php endif; ?>

    <label for="genre">Genre</label>
    <input type="text" id="genre" name="genre" value="<?= echapperHtml($film["genre"]) ?>" placeholder="Ex. Action, Comédie">
    <?php if (isset($erreurs["genre"])): ?><p class="erreur-champ"><?= echapperHtml($erreurs["genre"]) ?></p><?php endif; ?>

    <label for="duree_en_minutes">Durée (en minutes)</label>
    <input type="text" id="duree_en_minutes" name="duree_en_minutes" inputmode="numeric"
           value="<?= echapperHtml((string) $film["duree_en_minutes"]) ?>">
    <?php if (isset($erreurs["duree_en_minutes"])): ?><p class="erreur-champ"><?= echapperHtml($erreurs["duree_en_minutes"]) ?></p><?php endif; ?>

    <label for="image">Affiche</label>
    <select id="image" name="image">
        <option value="">— Aucune affiche —</option>
        <?php foreach ($affiches as $affiche): ?>
            <option value="<?= echapperHtml($affiche) ?>" <?= $film["image"] === $affiche ? 'selected' : '' ?>>
                <?= echapperHtml(basename($affiche)) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <?php if (isset($erreurs["image"])): ?><p class="erreur-champ"><?= echapperHtml($erreurs["image"]) ?></p><?php endif; ?>

    <label class="case-a-cocher">
        <input type="checkbox" name="est_nouveau" value="1" <?= !empty($film["est_nouveau"]) ? 'checked' : '' ?>>
        Afficher le badge « Nouveau »
    </label>

    <div class="actions-formulaire">
        <button type="submit"><?= echapperHtml($libelleDuBouton) ?></button>
        <a href="admin-films.php">Annuler</a>
    </div>
</form>
