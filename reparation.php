<?php
    session_start();
    require_once "connection.php";

    if(!isset($_SESSION['matricule'])) {
        header("location:connecter.php");
        exit();
    }

    $matricule = $_SESSION['matricule'];

    $req = $db->prepare("SELECT * FROM voiture WHERE matricule=?");

    $req->execute([$matricule]);

    $voiture = $req->fetch(PDO::FETCH_ASSOC);

    $req2 = $db->prepare("SELECT * FROM reparation WHERE matricule=?");

    $req2->execute([$matricule]);

    $reparations = $req2->fetchAll(PDO::FETCH_ASSOC);
?>
<h2>Informations voiture</h2>
<p>Matricule : <?= $voiture['matricule'] ?></p>
<p>Marque : <?= $voiture['marque'] ?></p>
<p>Modele : <?= $voiture['modele'] ?></p>
<hr>

<h2>Historique des reparation</h2>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Date</th>
        <th>Description</th>
        <th>Cout</th>
    </tr>
    <?php foreach($reparations as $r) : ?>
    <tr>
        <td><?= $r['id'] ?></td>
        <td><?= $r['date_reparation'] ?></td>
        <td><?= $r['description'] ?></td>
        <td><?= $r['cout'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>