<?php
$pdo = new PDO('mysql:host=localhost;dbname=moncrud;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);


/* 

Configuration et connexion à la base de donnée. 
et gestion des erreurs si la connexion 


*/