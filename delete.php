<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo->prepare('DELETE FROM agent WHERE Id = ?')->execute([(int) $_POST['id']]);
}
header('Location: index.php');
