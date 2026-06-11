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

    $pageTitle = 'Modifier une voiture';
    require_once "includes/header.php";
?>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h2 class="h5 mb-0">Modifier une voiture</h2>
            </div>
            <div class="card-body">
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Matricule</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($voiture['matricule']) ?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label for="marque" class="form-label">Marque</label>
                        <input type="text" class="form-control" id="marque" name="marque" value="<?= htmlspecialchars($voiture['marque']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="modele" class="form-label">Modèle</label>
                        <input type="text" class="form-control" id="modele" name="modele" value="<?= htmlspecialchars($voiture['modele']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="num_client" class="form-label">N° Client</label>
                        <input type="text" class="form-control" id="num_client" name="num_client" value="<?= htmlspecialchars($voiture['num_client']) ?>" required>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" name="modifier" class="btn btn-primary">Enregistrer</button>
                        <a href="ListeVoiture.php" class="btn btn-outline-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once "includes/footer.php"; ?>
