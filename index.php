<?php
require 'config.php';
$agents = $pdo->query('SELECT * FROM agent ORDER BY Id')->fetchAll(PDO::FETCH_ASSOC);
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
       <div>
            <table>
                <tr><th>Prénom</th><th>Nom</th><th>Âge</th><th>Modifier</th><th>Supprimer</th></tr>
                <?php foreach ($agents as $a): ?>
                <tr>
                    <td><?= htmlspecialchars($a['Prenom']) ?></td>
                    <td><?= htmlspecialchars($a['Nom']) ?></td>
                    <td><?= (int) $a['Age'] ?></td>
                    <td><a href="update.php?id=<?= (int) $a['Id'] ?>">Modifier</a></td>
                    <td>
                        <form action="delete.php" method="POST" onsubmit="return confirm('Supprimer cet agent ?')">
                            <input type="hidden" name="id" value="<?= (int) $a['Id'] ?>">
                            <button type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
            <form action="create.php">
                <button type="submit">Ajouter un agent</button>
            </form>
       </div>
</body>
</html>
