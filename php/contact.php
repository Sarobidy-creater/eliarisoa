<?php
$confirmation = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = htmlspecialchars($_POST["nom"]);
    $prenom = htmlspecialchars($_POST["prenom"]);
    $email = htmlspecialchars($_POST["email"]);
    $message = htmlspecialchars($_POST["message"]);

    $confirmation = "Votre message a bien été traité (simulation).";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js" defer></script>
</head>

<body>

<header class="header">
    <nav class="nav">
        <ul class="nav__list">
            <li class="nav__item"><a class="nav__link" href="index.html">Accueil</a></li>
            <li class="nav__item"><a class="nav__link" href="karcher.html">Karcher</a></li>
            <li class="nav__item"><a class="nav__link" href="contact.php">Contact</a></li>
        </ul>
    </nav>
</header>

<main class="main">

    <section class="contact">
        <h1 class="contact__title">Contact</h1>

        <?php if($confirmation): ?>
            <p class="contact__success"><?= $confirmation ?></p>
        <?php endif; ?>

        <form class="contact__form" method="POST" id="contactForm">
            <input class="contact__input" name="nom" type="text" placeholder="Nom">
            <input class="contact__input" name="prenom" type="text" placeholder="Prénom">
            <input class="contact__input" name="email" type="email" placeholder="Email">
            <textarea class="contact__textarea" name="message" placeholder="Message"></textarea>

            <p class="contact__error" id="formError"></p>

            <button class="contact__btn" type="submit">Envoyer</button>
        </form>
    </section>

</main>

<footer class="footer">
    <p class="footer__links">
        <a class="footer__link" href="index.html">Accueil</a> —
        <a class="footer__link" href="karcher.html">Projet Karcher</a>
    </p>
</footer>

</body>
</html>
