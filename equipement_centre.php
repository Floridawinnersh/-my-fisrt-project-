<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Connexion à MySQL
$conn = new mysqli("localhost", "root", "", "delegation");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// Récupération des données pour le formulaire
$users = $conn->query("SELECT id_user, username FROM utilisateur");
$structures = $conn->query("SELECT id_structure, nom_structure FROM structure");
$services = $conn->query("SELECT id_service, nom_service FROM service WHERE appartenance = 'centre'");

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom_equipement = $_POST['nom_equipement'];
    $marque = $_POST['marque_equipement'];
    $serie = $_POST['serie'];
    $numero_serie = $_POST['numero_serie'];
    $id_user = $_POST['id_user'];
    $id_structure = $_POST['id_structure'];
    $id_service = $_POST['id_service'];
    $annee = $_POST['annee'];
    $commentaire = $_POST['commentaire'];
    $etat = $_POST['etat'];
    $site = $_POST['site'];
    $nom_utilisateur = $_POST['nom_utilisateur'];
    $type_equipement = $_POST['type_equipement'];

    $sql = "INSERT INTO equipement (
        nom_equipement, marque_equipement, serie, numero_serie,
        id_user, id_structure, id_service, annee,
        commentaire, etat, site, nom_utilisateur, type_equipement
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sssssiiisssss",
        $nom_equipement,
        $marque,
        $serie,
        $numero_serie,
        $id_user,
        $id_structure,
        $id_service,
        $annee,
        $commentaire,
        $etat,
        $site,
        $nom_utilisateur,
        $type_equipement
    );

    if ($stmt->execute()) {
        $message = "<div class='alert alert-success'>✅ Équipement enregistré avec succès !</div>";
    } else {
        $message = "<div class='alert alert-danger'>❌ Erreur : " . $stmt->error . "</div>";
    }
    $stmt->close();
}

// Récupération des équipements des services "centre"
$sqlEquip = "SELECT e.nom_equipement, e.marque_equipement, e.etat, 
                    s.nom_service, st.nom_structure
             FROM equipement e
             INNER JOIN structure st ON st.id_structure = e.id_structure
             INNER JOIN service s ON s.id_service = e.id_service
             WHERE s.appartenance = 'centre'
             ORDER BY st.nom_structure, s.nom_service";
$equipements = $conn->query($sqlEquip);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Admin Centre</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background-color: #f8f9fa; }
.sidebar {
    height: 100vh;
    background: #1f2d3d;
    color: white;
    padding: 20px;
    position: fixed;
    width: 250px;
}
.sidebar a {
    display: block;
    color: #cfd8dc;
    padding: 10px;
    text-decoration: none;
    border-radius: 4px;
}
.sidebar a:hover { background: #34495e; color: white; }
.main {
    margin-left: 270px;
    padding: 20px;
}
.table th {
    background-color: #1f2d3d;
    color: white;
}
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h4 class="text-center">🧑‍💼 Admin Centre</h4>
    <a href="admin_centre.php">Dashboard</a>
    <a href="equipement_centre.php" class="active"> Gérer équipements</a>
    <a href="utilisateur_centre.php">👥 Gérer utilisateurs</a>
    <a href="deconnexion.php"> Déconnexion</a>
</div>

<!-- Main content -->
<div class="main">
    <h2 class="mb-4">Bienvenue dans le service du centre</h2>
    <?php if (!empty($message)) echo $message; ?>

    <!-- Formulaire -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">Ajouter un équipement</div>
        <div class="card-body">
            <form method="POST">
                <div class="row mb-3">
                    <div class="col">
                        <label>Nom</label>
                        <input type="text" name="nom_equipement" class="form-control" required>
                    </div>
                    <div class="col">
                        <label>Marque</label>
                        <input type="text" name="marque_equipement" class="form-control">
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col">
                        <label>Série</label>
                        <input type="text" name="serie" class="form-control">
                    </div>
                    <div class="col">
                        <label>Numéro de série</label>
                        <input type="text" name="numero_serie" class="form-control">
                    </div>
                </div>
                <div class="mb-3">
                    <label>Utilisateur</label>
                    <select name="id_user" class="form-select" required>
                        <option value="">-- Sélectionner --</option>
                        <?php while ($u = $users->fetch_assoc()): ?>
                            <option value="<?= $u['id_user'] ?>"><?= $u['username'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Structure</label>
                    <select name="id_structure" class="form-select" required>
                        <option value="">-- Sélectionner --</option>
                        <?php while ($st = $structures->fetch_assoc()): ?>
                            <option value="<?= $st['id_structure'] ?>"><?= $st['nom_structure'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Service</label>
                    <select name="id_service" class="form-select" required>
                        <option value="">-- Sélectionner --</option>
                        <?php while ($sv = $services->fetch_assoc()): ?>
                            <option value="<?= $sv['id_service'] ?>"><?= $sv['nom_service'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="row mb-3">
                    <div class="col">
                        <label>Type équipement</label>
                        <input type="text" name="type_equipement" class="form-control">
                    </div>
                    <div class="col">
                        <label>Année</label>
                        <input type="date" name="annee" class="form-control">
                    </div>
                </div>
                <div class="mb-3">
                    <label>Commentaire</label>
                    <textarea name="commentaire" class="form-control"></textarea>
                </div>
                <div class="mb-3">
                    <label>Nom de l'utilisateur</label>
                    <input type="text" name="nom_utilisateur" class="form-control">
                </div>
                <div class="mb-3">
                    <label>État</label>
                    <select name="etat" class="form-select">
                        <option value="Actif">Actif</option>
                        <option value="Inactif">Inactif</option>
                        <option value="En panne">En panne</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Site</label>
                    <input type="text" name="site" class="form-control">
                </div>
                <button type="submit" class="btn btn-success">Enregistrer</button>
            </form>
        </div>
    </div>

    <!-- Tableau -->
    <div class="card">
        <div class="card-header bg-dark text-white">Liste des équipements (Appartenance = Centre)</div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Structure</th>
                        <th>Service</th>
                        <th>Équipement</th>
                        <th>Marque</th>
                        <th>État</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $equipements->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nom_structure']) ?></td>
                        <td><?= htmlspecialchars($row['nom_service']) ?></td>
                        <td><?= htmlspecialchars($row['nom_equipement']) ?></td>
                        <td><?= htmlspecialchars($row['marque_equipement']) ?></td>
                        <td><?= htmlspecialchars($row['etat']) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>
