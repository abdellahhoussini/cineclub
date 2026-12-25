<?php
require_once __DIR__ . '/fonctions.php';

$pageOuverte = basename($_SERVER['SCRIPT_NAME']);

$leLogoExiste = file_exists(__DIR__ . '/../' . CHEMIN_DU_LOGO);

$utilisateurActuel = utilisateurConnecte();
$messageFlash = lireMessageFlash();
$menuAffiche = estAdministrateur() ? $menuDeNavigation + $menuAdministration : $menuDeNavigation;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titrePage ?? "Accueil" ?> — <?= NOM_DU_SITE ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <?php if ($leLogoExiste): ?>
        <img class="logo" src="<?= CHEMIN_DU_LOGO ?>" alt="Logo du <?= NOM_DU_SITE ?>">
    <?php endif; ?>

    <div>
        <h1><?= NOM_DU_SITE ?></h1>
        <p><?= SLOGAN_DU_SITE ?></p>
    </div>
</header>

<nav>
    <?php foreach ($menuAffiche as $pageDuLien => $texteDuLien): ?>
        <?php $classeDuLien = ($pageDuLien === $pageOuverte) ? 'actif' : ''; ?>
        <a href="<?= $pageDuLien ?>" class="<?= $classeDuLien ?>"><?= $texteDuLien ?></a>
    <?php endforeach; ?>

    <div class="compte">
        <?php if ($utilisateurActuel === null): ?>
            <a href="connexion.php" class="<?= $pageOuverte === 'connexion.php' ? 'actif' : '' ?>">Connexion</a>
        <?php else: ?>
            <span>Bonjour <?= echapperHtml($utilisateurActuel["nom"]) ?></span>
            <a href="mot-de-passe.php">Mot de passe</a>
            <form method="post" action="deconnexion.php">
                <?= champCsrf() ?>
                <button type="submit" class="lien">Déconnexion</button>
            </form>
        <?php endif; ?>
    </div>
</nav>

<main>

<?php if ($messageFlash !== null): ?>
    <div class="<?= $messageFlash["type"] === "succes" ? "succes" : "erreurs" ?>">
        <?= echapperHtml($messageFlash["texte"]) ?>
    </div>
<?php endif; ?>
