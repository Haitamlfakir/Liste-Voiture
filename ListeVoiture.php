<?php
    require_once "connection.php";

    if (isset($_POST['ajouter'])) {
        $matricule = $_POST['matricule'];
        $marque = $_POST['marque'];
        $modele = $_POST['modele'];
        $num_client = $_POST['num_client'];

        $req = $db->prepare("INSERT INTO voiture VALUES (?,?,?,?)");

        $req->execute([$matricule,$marque,$modele,$num_client]);
    }
    $req = $db->query("SELECT * FROM voiture");

    $voitures = $req->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des voiture</title>
</head>
<body>
    <h2>Ajouter une voiture</h2>

    <form method="post">
        Matricule : <input type="text" name="matricule"><br><br>
        Marque : <input type="text" name="marque"><br><br>
        Modele : <input type="text" name="modele"><br><br>
        Num Client : <input type="text" name="num_client"><br><br>
        <input type="submit" name="ajouter" value="Ajouter">
    </form><br>
    <hr>
    <h2>Liste des voitures</h2>
    <table border="1">
        <tr>
            <th>Matricule</th>
            <th>Marque</th>
            <th>Modele</th>
            <th>Client</th>
            <th>Action</th>
        </tr>
        <?php foreach($voitures as $v) : ?>
            <tr>
                <td><?= $v['matricule'] ?></td>
                <td><?= $v['marque'] ?></td>
                <td><?= $v['modele'] ?></td>
                <td><?= $v['num_client'] ?></td>
            <td>
                <a href="modifier.php?matricule=<?= $v['matricule'] ?>">Modifier</a>
                |
                <a onclick="return confirm('Supprimer cette voiture?')" 
                href="supprimer.php?matricule=<?= $v['matricule'] ?>
                ">
                    Supprimer
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>