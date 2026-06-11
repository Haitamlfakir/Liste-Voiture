<?php
    require_once "connection.php";

    $matricule = $_GET['matricule'];

    $req = $db->prepare("DELETE FROM voiture WHERE matricule=?");

    $req->execute([$matricule]);

    header("location:ListeVoiture.php");

    exit();
?>