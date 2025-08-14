<?php
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'delegation';

$conn = mysqli_connect($host, $user, $password, $dbname);

if (!$conn) {
    die("Échec de la connexion : " . mysqli_connect_error());
}
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Dashboard Équipements par Appartenance</title>
    <style>
        body { font-family: Arial; margin: 30px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f5f5f5; }
        select { padding: 5px; }
         .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #3498db;
            text-decoration: none;
            font-weight: 500;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<h2>Dashboard Équipements par Appartenance</h2>

<?php
// Récupérer les appartenances distinctes
$appartenances = [];
$result = mysqli_query($conn, "SELECT DISTINCT appartenance FROM service");
while ($row = mysqli_fetch_assoc($result)) {
    $appartenances[] = $row['appartenance'];
}

// Appartenance sélectionnée
$selectedAppartenance = isset($_GET['appartenance']) ? $_GET['appartenance'] : (count($appartenances) > 0 ? $appartenances[0] : '');

?>

<form method="get">
    <label for="appartenance">Filtrer par appartenance :</label>
    <select name="appartenance" id="appartenance" onchange="this.form.submit()">
        <?php foreach ($appartenances as $app): ?>
            <option value="<?= htmlspecialchars($app) ?>" <?= $app === $selectedAppartenance ? 'selected' : '' ?>>
                <?= htmlspecialchars($app) ?>
            </option>
        <?php endforeach; ?>
    </select>
</form>

<?php
// Requête pour récupérer les équipements liés à l'appartenance sélectionnée
$sql = "
   
    SELECT 
        e.id_equipement, 
        e.nom_equipement, 
        s.nom_service, 
        s.appartenance, 
        st.nom_structure
    FROM equipement e
    JOIN service s ON e.id_service = s.id_service
    LEFT JOIN structure st ON e.id_structure = st.id_structure
    WHERE s.appartenance = ?
";



$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 's', $selectedAppartenance);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0): ?>
   <table>
    <tr>
        <th>ID</th>
        <th>Nom Équipement</th>
        <th>Service</th>
        <th>Appartenance</th>
        <th>Structure</th> <!-- nouvelle colonne -->
    </tr>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?= $row['id_equipement'] ?></td>
            <td><?= htmlspecialchars($row['nom_equipement']) ?></td>
            <td><?= htmlspecialchars($row['nom_service']) ?></td>
            <td><?= htmlspecialchars($row['appartenance']) ?></td>
            <td><?= htmlspecialchars($row['nom_structure'] ?? 'N/A') ?></td> <!-- affichage -->
        </tr>
    <?php endwhile; ?>
</table>

<?php else: ?>
    <p>Aucun équipement trouvé pour cette appartenance.</p>
<?php endif; ?>

<a href="superAdmin.php" class="back-link"> ⬅️ Retour </a>

</body>
</html>

