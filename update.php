<?php
require 'config.php';
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo->prepare('UPDATE agent SET Prenom = ?, Nom = ?, Age = ? WHERE Id = ?')
        ->execute([trim($_POST['prenom']), trim($_POST['nom']), (int) $_POST['age'], $id]);
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare('SELECT * FROM agent WHERE Id = ?');
$stmt->execute([$id]);
$a = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$a) {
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
    <title>Modifier un agent</title>
</head>
<body>
       <div class="formul">
            <a href="index.php"><button type="button">Retour</button></a>
            <form action="" method="POST">
                <input type="hidden" name="id" value="<?= $id ?>">
                <input type="text" name="prenom" value="<?= htmlspecialchars($a['Prenom']) ?>" required>
                <input type="text" name="nom" value="<?= htmlspecialchars($a['Nom']) ?>" required>
                <input type="number" name="age" value="<?= (int) $a['Age'] ?>" required>
                <button>Enregistrer</button>
            </form>
       </div>
</body>
</html>
