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

    $pageTitle = 'Liste des voitures';
    require_once "includes/header.php";
?>

<?php if (isset($_GET['msg']) && $_GET['msg'] === 'modif_ok') : ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        Voiture modifiée avec succès.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'modif_non') : ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        La modification a échoué.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h2 class="h5 mb-0">Ajouter une voiture</h2>
            </div>
            <div class="card-body">
                <form method="post">
                    <div class="mb-3">
                        <label for="matricule" class="form-label">Matricule</label>
                        <input type="text" class="form-control" id="matricule" name="matricule" required>
                    </div>
                    <div class="mb-3">
                        <label for="marque" class="form-label">Marque</label>
                        <input type="text" class="form-control" id="marque" name="marque" required>
                    </div>
                    <div class="mb-3">
                        <label for="modele" class="form-label">Modèle</label>
                        <input type="text" class="form-control" id="modele" name="modele" required>
                    </div>
                    <div class="mb-3">
                        <label for="num_client" class="form-label">N° Client</label>
                        <input type="text" class="form-control" id="num_client" name="num_client" required>
                    </div>
                    <button type="submit" name="ajouter" class="btn btn-primary w-100">Ajouter</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h2 class="h5 mb-0">Liste des voitures</h2>
                <span class="badge text-bg-secondary"><?= count($voitures) ?> voiture(s)</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Matricule</th>
                                <th>Marque</th>
                                <th>Modèle</th>
                                <th>Client</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($voitures)) : ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Aucune voiture enregistrée.</td>
                                </tr>
                            <?php else : ?>
                                <?php foreach($voitures as $v) : ?>
                                    <tr>
                                        <td><?= htmlspecialchars($v['matricule']) ?></td>
                                        <td><?= htmlspecialchars($v['marque']) ?></td>
                                        <td><?= htmlspecialchars($v['modele']) ?></td>
                                        <td><?= htmlspecialchars($v['num_client']) ?></td>
                                        <td class="text-end">
                                            <a href="modifier.php?matricule=<?= urlencode($v['matricule']) ?>" class="btn btn-sm btn-outline-primary">Modifier</a>
                                            <a onclick="return confirm('Supprimer cette voiture ?')"
                                               href="supprimer.php?matricule=<?= urlencode($v['matricule']) ?>"
                                               class="btn btn-sm btn-outline-danger">Supprimer</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once "includes/footer.php"; ?>
