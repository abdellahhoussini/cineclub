<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/fonctions.php';

$titrePage = "Contact";

$nomSaisi = "";
$emailSaisi = "";
$messageSaisi = "";

$messageEstEnvoye = false;
$messageDErreur = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifierCsrf();

    $nomSaisi = trim($_POST["nom"] ?? "");
    $emailSaisi = trim($_POST["email"] ?? "");
    $messageSaisi = trim($_POST["message"] ?? "");

    $emailEstValide = filter_var($emailSaisi, FILTER_VALIDATE_EMAIL) !== false;

    if ($nomSaisi === "" || !$emailEstValide) {
        $messageDErreur = "Veuillez saisir votre nom et une adresse email valide.";
    } else {
        $messageEstEnvoye = true;
        $nomSaisi = "";
        $emailSaisi = "";
        $messageSaisi = "";
    }
}

require __DIR__ . '/includes/header.php';
?>

<h2>Contact</h2>

<?php if ($messageEstEnvoye): ?>
    <div class="succes">Merci, votre message a bien été envoyé.</div>
<?php endif; ?>

<?php if ($messageDErreur !== ""): ?>
    <div class="erreurs"><?= echapperHtml($messageDErreur) ?></div>
<?php endif; ?>

<form action="contact.php" method="post">
    <?= champCsrf() ?>

    <label for="nom">Nom</label>
    <input type="text" id="nom" name="nom" value="<?= echapperHtml($nomSaisi) ?>" required>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?= echapperHtml($emailSaisi) ?>" required>

    <label for="message">Message</label>
    <textarea id="message" name="message" rows="5"><?= echapperHtml($messageSaisi) ?></textarea>

    <button type="submit">Envoyer</button>
</form>

<?php require __DIR__ . '/includes/footer.php'; ?>
