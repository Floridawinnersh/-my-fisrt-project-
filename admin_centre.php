<?php
session_start();
$conn= new mysqli("localhost", "root" , "" , "delegation");


// Valeur fixe pour appartenance
$centre_nom = "centre";

// Récupération uniquement des structures liées aux services d'appartenance = centre
$sqlStructures = "
    SELECT DISTINCT st.id_structure, st.nom_structure
    FROM structure st
    INNER JOIN equipement e ON e.id_structure = st.id_structure
    INNER JOIN service s ON s.id_service = e.id_service
    WHERE s.appartenance = ?
    ORDER BY st.nom_structure ASC
";
$stmtStructures = $conn->prepare($sqlStructures);
$stmtStructures->bind_param("s", $centre_nom);
$stmtStructures->execute();
$structures = $stmtStructures->get_result();


// Récupération des services dont appartenance = centre
$sqlServices = "SELECT id_service, nom_service FROM service WHERE appartenance = ? ORDER BY nom_service ASC";
$stmtServices = $conn->prepare($sqlServices);
$stmtServices->bind_param("s", $centre_nom);
$stmtServices->execute();
$services = $stmtServices->get_result();

// Récupération des filtres choisis
$structure_id = isset($_GET['structure']) ? (int)$_GET['structure'] : 0;
$service_id   = isset($_GET['service']) ? (int)$_GET['service'] : 0;

// Message de bienvenue dynamique
$nom_structure = "";
$nom_service   = "";
if ($structure_id > 0) {
    $res = $conn->query("SELECT nom_structure FROM structure WHERE id_structure = $structure_id");
    if ($row = $res->fetch_assoc()) {
        $nom_structure = $row['nom_structure'];
    }
}
if ($service_id > 0) {
    $res = $conn->query("SELECT nom_service FROM service WHERE id_service = $service_id");
    if ($row = $res->fetch_assoc()) {
        $nom_service = $row['nom_service'];
    }
}

// Requête des équipements filtrés
$sql = "SELECT 
            st.nom_structure,
            s.nom_service,
            e.nom_equipement,
            e.etat
        FROM equipement e
        INNER JOIN structure st ON st.id_structure = e.id_structure
        INNER JOIN service s ON s.id_service = e.id_service
        WHERE s.appartenance = ?
        ";

$params = [$centre_nom];
$types  = "s";

if ($structure_id > 0) {
    $sql .= " AND e.id_structure = ? ";
    $params[] = $structure_id;
    $types .= "i";
}
if ($service_id > 0) {
    $sql .= " AND e.id_service = ? ";
    $params[] = $service_id;
    $types .= "i";
}

$sql .= " ORDER BY st.nom_structure ASC, s.nom_service ASC, e.nom_equipement ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$equipements = $stmt->get_result();

// Stats filtrées
$sqlStats = "SELECT 
                COUNT(e.id_equipement) AS total_equipements,
                COUNT(DISTINCT s.id_service) AS total_services,
                COUNT(DISTINCT st.id_structure) AS total_structures
            FROM equipement e
            INNER JOIN structure st ON st.id_structure = e.id_structure
            INNER JOIN service s ON s.id_service = e.id_service
            WHERE s.appartenance = ?";
$statParams = [$centre_nom];
$statTypes = "s";
if ($structure_id > 0) {
    $sqlStats .= " AND e.id_structure = ?";
    $statParams[] = $structure_id;
    $statTypes .= "i";
}
if ($service_id > 0) {
    $sqlStats .= " AND e.id_service = ?";
    $statParams[] = $service_id;
    $statTypes .= "i";
}
$stmtStats = $conn->prepare($sqlStats);
$stmtStats->bind_param($statTypes, ...$statParams);
$stmtStats->execute();
$stats = $stmtStats->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Dashboard Centre</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { display:flex; min-height:100vh; margin:0; }
.sidebar { width:220px; background:#2c3e50; color:white; }
.sidebar a { display:block; padding:12px; color:white; text-decoration:none; }
.sidebar a:hover, .sidebar a.active { background:#34495e; }
.content { flex:1; }
.header { background:#4f46e5; color:white; padding:15px; }
.stats-card { background:white; padding:15px; border-radius:10px; box-shadow:0 2px 5px rgba(0,0,0,0.1); }
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h4 class="text-center py-3"> 🧑‍💼Admin centre</h4>
    <a href="admin_centre.php" class="active">Dashboard</a>
    <a href="equipement_centre.php">Gérer équipements</a>
    <a href="utilisateur_centre.php">Gérer utilisateurs</a>
    <a href="deconnexion.php">Déconnexion</a>
</div>

<!-- Main -->
<div class="content">
    <div class="header">
        <?php if ($nom_structure && $nom_service): ?>
            Bienvenue dans le service du centre <strong><?php echo htmlspecialchars($nom_service); ?></strong> 
            et de la structure <strong><?php echo htmlspecialchars($nom_structure); ?></strong>
        <?php elseif ($nom_structure): ?>
            Bienvenue dans le service du centre et de la structure <strong><?php echo htmlspecialchars($nom_structure); ?></strong>
        <?php elseif ($nom_service): ?>
            Bienvenue dans le service du centre <strong><?php echo htmlspecialchars($nom_service); ?></strong>
        <?php else: ?>
            Bienvenue dans le service du centre
        <?php endif; ?>
    </div>

    <div class="container py-4">

        <!-- Formulaire de filtre -->
        <form method="GET" class="row g-3 mb-4">
            <div class="col-md-5">
                <label class="form-label">Structure</label>
                <select name="structure" class="form-select">
                    <option value="0">-- Toutes les structures --</option>
                    <?php while($row = $structures->fetch_assoc()): ?>
                        <option value="<?php echo $row['id_structure']; ?>" <?php if ($structure_id == $row['id_structure']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($row['nom_structure']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label">Service (appartenance = centre)</label>
                <select name="service" class="form-select">
                    <option value="0">-- Tous les services --</option>
                    <?php while($row = $services->fetch_assoc()): ?>
                        <option value="<?php echo $row['id_service']; ?>" <?php if ($service_id == $row['id_service']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($row['nom_service']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">Filtrer</button>
            </div>
        </form>

        <!-- Stats -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="stats-card text-center">
                    <h6>Total Équipements</h6>
                    <h3><?php echo $stats['total_equipements']; ?></h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card text-center">
                    <h6>Total Services</h6>
                    <h3><?php echo $stats['total_services']; ?></h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card text-center">
                    <h6>Total Structures</h6>
                    <h3><?php echo $stats['total_structures']; ?></h3>
                </div>
            </div>
        </div>

        <!-- Tableau -->
        <div class="card">
            <div class="card-header">Liste des équipements</div>
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                   <thead>
    <tr>
        <th>Structure</th>
        <th>Service</th>
        <th>Équipement</th>
        <th>État</th>
    </tr>
</thead>
<tbody>
    <?php while($row = $equipements->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['nom_structure']); ?></td>
            <td><?php echo htmlspecialchars($row['nom_service']); ?></td>
            <td><?php echo htmlspecialchars($row['nom_equipement']); ?></td>
            <td><?php echo htmlspecialchars($row['etat']); ?></td>
        </tr>
    <?php endwhile; ?>
</tbody>

                </table>
            </div>
        </div>

    </div>
</div>
</body>
</html>
