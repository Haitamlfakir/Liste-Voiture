<?php
session_start();
require_once "connection.php";

$error = false;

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

    $error = true;
}

$pageTitle = 'Connexion client';
require_once "includes/header.php";
?>

<div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white text-center">
                <h2 class="h5 mb-0">Espace client</h2>
            </div>
            <div class="card-body">
                <?php if ($error) : ?>
                    <div class="alert alert-danger py-2" role="alert">
                        Identifiants incorrects.
                    </div>
                <?php endif; ?>
                <form method="post">
                    <div class="mb-3">
                        <label for="num_client" class="form-label">N° Client</label>
                        <input type="text" class="form-control" id="num_client" name="num_client" required>
                    </div>
                    <div class="mb-3">
                        <label for="matricule" class="form-label">Matricule</label>
                        <input type="text" class="form-control" id="matricule" name="matricule" required>
                    </div>
                    <button type="submit" name="connecter" class="btn btn-primary w-100">Se connecter</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once "includes/footer.php"; ?>
