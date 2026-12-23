<?php
require 'config.php'; 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo->prepare('INSERT INTO agent (Nom, Prenom, Age) VALUES (?, ?, ?)') // 
        ->execute([trim($_POST['nom']), trim($_POST['prenom']), (int) $_POST['age']]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Gestion du personnelle</title>
</head>
<body>
       <div class="formul">
            <a href="index.php"><button type="button">Retour</button></a>
            <form action="" method="POST">
                <input type="text" name="prenom" placeholder="Votre prénom" required>
                <input type="text" name="nom" placeholder="Votre nom" required>
                <input type="number" name="age" placeholder="Votre age" required>
                <button>Confirmer la création</button>
            </form>

       </div>
</body>
</html>
