<?php
    $pdo = "mysql:host=localhost;dbname=ofppt";
    $user = "root";
    $pass = "";

    try {
        $db = new PDO ($pdo,$user,$pass);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }catch (PDOException $e) {
        die("Erreur :". $e->getMessage());
    }
?>