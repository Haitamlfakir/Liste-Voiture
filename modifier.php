<?php
    require_once "connection.php";

    $matricule = $_GET['matricule'];

    $req = $db->prepare("SELECT * FROM voiture WHERE matricule=?");

    $req->execute([$matricule]);

    $voiture = $req->fetch(PDO::FETCH_ASSOC);

    if(isset($_POST['modifier'])) {
        $marque = $_POST['marque'];
        $modele = $_POST['modele'];
        $num_client = $_POST['num_client'];

        $req = $db->prepare("UPDATE voiture SET marque=?, modele=?, num_client=? WHERE matricule=?");

        $ok = $req->execute([$marque,$modele,$num_client,$matricule]);

        if($ok) {
            header("Location:ListeVoiture.php?msg=modif_ok");
        }else {
            header("Location:ListeVoiture.php?msg=modif_non");
        }

        exit();
    }
?>

<form method="post">
    Matricule : <input type="text" value="<?= $voiture['matricule'] ?>" disabled><br><br>
    Marque : <input type="text" name="marque" value="<?= $voiture['marque'] ?>"><br><br>
    Modele : <input type="text" name="modele" value="<?= $voiture['modele'] ?>"><br><br>
    Client : <input type="text" name="num_client" value="<?= $voiture['num_client'] ?>"><br><br>
    <input type="submit" name="modifier" value="Modifier">
</form>