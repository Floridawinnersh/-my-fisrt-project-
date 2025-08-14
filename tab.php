<?php
// Connexion à la base de données
$conn = new mysqli("localhost", "root", "", "delegation");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// Récupération des dates de début et de fin si elles existent
$date_debut = $_GET['date_debut'] ?? null;
$date_fin = $_GET['date_fin'] ?? null;

// Requête SQL
if ($date_debut && $date_fin) {
    $stmt = $conn->prepare("SELECT id_equipement, type_equipement, etat FROM equipement WHERE date_entree BETWEEN ? AND ?");
    $stmt->bind_param("ss", $date_debut, $date_fin);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT id_equipement, type_equipement, etat FROM equipement");
}

// Traitement des résultats
$stats = [];
while ($row = $result->fetch_assoc()) {
    $type = $row['type_equipement'];
    $etat = strtolower(trim($row['etat']));
    $id = $row['id_equipement'];

    if (!isset($stats[$type])) {
        $stats[$type] = [
            'total' => 0,
            'actif' => 0,
            'en panne' => 0,
            'inactif' => 0,
            'ids' => []
        ];
    }

    $stats[$type]['total']++;
    if (isset($stats[$type][$etat])) {
        $stats[$type][$etat]++;
    }

    $stats[$type]['ids'][] = $id;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #eef2f5;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            background-color: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 12px;
            text-align: center;
            border: 1px solid #ddd;
        }

        th {
            background-color: #34495e;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .actif {
            background-color: #27ae60;
            color: white;
            font-weight: bold;
        }

        .en_panne {
            background-color: #e74c3c;
            color: white;
            font-weight: bold;
        }

        .inactif {
            background-color: #f39c12;
            color: white;
            font-weight: bold;
        }

        .table-container {
            overflow-x: auto;
        }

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

<div class="container">
    <h1>Dashboard</h1>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Total</th>
                    <th>Actif 🟩</th>
                    <th>En panne 🟥</th>
                    <th>Inactif 🟧</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Affichage des données dans le tableau
                foreach ($stats as $type => $info):
                ?>
                    <tr>
                        <td><?= htmlspecialchars($type) ?></td>
                        <td><?= $info['total'] ?></td>
                        <td class="actif"><?= $info['actif'] ?></td>
                        <td class="en_panne"><?= $info['en panne'] ?></td>
                        <td class="inactif"><?= $info['inactif'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<a href="equipement.php" class="back-link"> ⬅️ Retour </a>


</body>
</html>
