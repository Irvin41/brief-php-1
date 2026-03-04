<?php

session_start();

$fichier = 'messages.txt';

?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Messages enregistrés</title>
</head>
<body>

<h1>Messages enregistrés</h1>

<pre><?php echo file_get_contents($fichier); ?></pre>

<a href="brief1.php">Retour au formulaire</a>

</body>

</html>