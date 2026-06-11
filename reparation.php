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

    $pageTitle = 'Historique des réparations';
    require_once "includes/header.php";
?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h2 class="h5 mb-0">Informations voiture</h2>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-5">Matricule</dt>
                    <dd class="col-sm-7"><?= htmlspecialchars($voiture['matricule']) ?></dd>
                    <dt class="col-sm-5">Marque</dt>
                    <dd class="col-sm-7"><?= htmlspecialchars($voiture['marque']) ?></dd>
                    <dt class="col-sm-5">Modèle</dt>
                    <dd class="col-sm-7"><?= htmlspecialchars($voiture['modele']) ?></dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h2 class="h5 mb-0">Historique des réparations</h2>
                <span class="badge text-bg-secondary"><?= count($reparations) ?> réparation(s)</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Date</th>
                                <th>Description</th>
                                <th class="text-end">Coût</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($reparations)) : ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Aucune réparation enregistrée.</td>
                                </tr>
                            <?php else : ?>
                                <?php foreach($reparations as $r) : ?>
                                    <tr>
                                        <td><?= htmlspecialchars($r['id']) ?></td>
                                        <td><?= htmlspecialchars($r['date_reparation']) ?></td>
                                        <td><?= htmlspecialchars($r['description']) ?></td>
                                        <td class="text-end"><?= htmlspecialchars($r['cout']) ?></td>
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
