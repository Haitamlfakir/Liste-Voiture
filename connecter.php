<?php
session_start();
require_once "connection.php";

if(isset($_POST['connecter'])) {
    $num_client = $_POST['num_client'];
    $matricule = $_POST['matricule'];

    $req = $db->prepare("SELECT * FROM voiture WHERE num_client=? AND matricule=?");

    $req->execute([$num_client, $matricule]);

    if($req->rowCount() > 0) {
        $_SESSION['matricule'] = $matricule;
        header("Location:reparation.php");
        exit();
    }
}
?>
<form method="post">
    Num Client : <input type="text" name="num_client"><br><br>
    Matricule : <input type="text" name="matricule"><br><br>
    <input type="submit" name="connecter" value="Connecter">
</form>