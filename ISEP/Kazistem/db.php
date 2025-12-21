<?php
function getDatabase() {
    $host = "localhost";      // serveur MySQL
    $dbname = "caroule_db";      // nom de votre base de données
    $user = "root";           // utilisateur par défaut XAMPP
    $pass = "";               // mot de passe (vide sur XAMPP)

    try {
        $pdo = new PDO(
            "mysql:host=$host;dbname=$dbname;charset=utf8",
            $user,
            $pass
        );
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        die("Erreur de connexion à la base : " . $e->getMessage());
    }
}