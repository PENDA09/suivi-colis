<?php
$fichier = 'colis.json';
$tab_colis = json_decode(file_get_contents($fichier), true);

if (isset($_POST['ajouter'])) {
    $tab_colis[] = [
        'numero'      => $_POST['numero'],
        'client'      => $_POST['client'],
        'telephone'   => $_POST['telephone'],
        'description' => $_POST['description'],
        'statut'      => $_POST['statut']
    ];
    file_put_contents($fichier, json_encode($tab_colis, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

$tab_filtres = $tab_colis;
if (isset($_GET['recherche'])) {
    $recherche = $_GET['recherche'];
    $tab_filtres = array_filter($tab_colis, function($colis) use ($recherche) {
        return str_contains($colis['numero'], $recherche) ||
               str_contains($colis['telephone'], $recherche);
    });
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Suivi de Colis</title>
    <link rel="stylesheet" href="CSS/bootstrap.css">
</head>
<body>
    <h1 class="text-center mt-4">Suivi de Colis</h1>
    <div class="container mt-4">
        <div class="row">

            <div class="col-md-4">
                <div class="card">
                    <form method="post">
                        <div class="card-header bg-primary text-white">Ajouter un colis</div>
                        <div class="card-body">
                            <div>
                                <label>Numéro de suivi</label>
                                <input class="form-control" type="text" name="numero">
                            </div>
                            <div class="mt-2">
                                <label>Nom du client</label>
                                <input class="form-control" type="text" name="client">
                            </div>
                            <div class="mt-2">
                                <label>Téléphone</label>
                                <input class="form-control" type="text" name="telephone">
                            </div>
                            <div class="mt-2">
                                <label>Description</label>
                                <input class="form-control" type="text" name="description">
                            </div>
                            <div class="mt-2">
                                <label>Statut</label>
                                <select class="form-control" name="statut">
                                    <option value="En attente">En attente</option>
                                    <option value="En cours">En cours</option>
                                    <option value="Livré">Livré</option>
                                </select>
                            </div>
                            <div class="mt-3">
                                <button class="btn btn-primary" name="ajouter">Enregistrer</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">Liste des colis</div>
                    <div class="card-body">

                        <form method="get" class="mb-3">
                            <div class="input-group">
                                <input class="form-control" type="text" name="recherche" placeholder="Rechercher par numéro ou téléphone...">
                                <button class="btn btn-primary">Rechercher</button>
                            </div>
                        </form>

                        <table class="table table-bordered">
                            <tr>
                                <th>Numéro</th>
                                <th>Client</th>
                                <th>Téléphone</th>
                                <th>Description</th>
                                <th>Statut</th>
                            </tr>
                            <?php foreach ($tab_filtres as $colis) { ?>
                                <tr>
                                    <td><?= $colis['numero'] ?></td>
                                    <td><?= $colis['client'] ?></td>
                                    <td><?= $colis['telephone'] ?></td>
                                    <td><?= $colis['description'] ?></td>
                                    <td><?= $colis['statut'] ?></td>
                                </tr>
                            <?php } ?>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</body>
</html>