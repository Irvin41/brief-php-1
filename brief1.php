<?php

session_start();

$nom     = "votre nom";
$prenom  = "votre prénom";
$email   = "votre email";
$message = "votre message";

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $nom_post     = str_replace(' ', '', $_POST["nom"]);
    $prenom_post  = str_replace(' ', '', $_POST["prenom"]);
    $email_post   = trim($_POST["email"]);
    $message_post = trim($_POST["message"]);

    if (!empty($nom_post) && strlen($nom_post) <= 50) {
        $nom = $nom_post;
    } else {
        echo "Nom manquant ou trop long";
    }
    if (!empty($prenom_post) && strlen($prenom_post) <= 50) {
        $prenom = $prenom_post;
    } else {
        echo "Prénom manquant ou trop long";
    }

    if (!empty($email_post) && filter_var($email_post, FILTER_VALIDATE_EMAIL)) {
        $email = $email_post;
    } else {
        echo "Email manquant ou invalide";
    }

    if (!empty($message_post)) {
        $message = $message_post;
    } else {
        echo "Message manquant";
    }

    if ($nom !== "votre nom" && $prenom !=="votre prénom" && $email !== "votre email" && $message !== "votre message") {

        $ligne = " Nom: $nom |Prenom: $prenom | Email: $email | Message: $message" . PHP_EOL;

        file_put_contents('messages.txt', $ligne, FILE_APPEND);

        $_SESSION["message"] = "Merci $nom, votre message a bien été envoyé !";

    }
}
?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Formulaire de contact</title>
</head>
<body>

<?php
if (isset($_SESSION["message"])) {
    echo htmlspecialchars($_SESSION["message"]);
    unset($_SESSION["message"]);
}
?>

<h1>Formulaire de contact</h1>

<form action="brief1.php" method="post">

    <label for="nom"> Nom :
        <input type="text" id="nom" name="nom" placeholder="Votre nom">
    </label>
    <br><br>

    <label for="prenom"> Prénom :
        <input type="text" id="prenom" name="prenom" placeholder="Votre prénom">
    </label>
    <br><br>

    <label for="email"> Email :
        <input type="email" id="email" name="email" placeholder="Votre email">
    </label>
    <br><br>

    <label for="message"> Message :
        <textarea id="message" name="message" rows="5" cols="40" placeholder="Votre message"></textarea>
    </label>
    <br><br>

    <button type="submit">Envoyer</button>

</form>

<br>
<a href="messages.php">Voir tous les messages</a>

</body>
</html>