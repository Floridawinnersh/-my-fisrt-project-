<?php
session_start();

// Vérification de l'accès uniquement pour le superadmin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'superAdmin') {
    header("Location: connexion.php");

}
$conn = new mysqli("localhost", "root", "", "delegation");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

$date_debut = $_GET['date_debut'] ?? null;
$date_fin = $_GET['date_fin'] ?? null;

if ($date_debut && $date_fin) {
    $stmt = $conn->prepare("SELECT id_equipement, type_equipement, etat FROM equipement WHERE date_entree BETWEEN ? AND ?");
    $stmt->bind_param("ss", $date_debut, $date_fin);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT id_equipement, type_equipement, etat FROM equipement");
}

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
    <title>📊 Dashboard des équipements</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 0;
            color: #333;
            display: flex;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background-color: #1f2d3d;
            color: white;
            display: flex;
            flex-direction: column;
            padding: 20px;
            height: 100vh;
        }

        .sidebar .logo {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 40px;
        }

        .sidebar nav ul {
            list-style: none;
            padding-left: 0;
        }

        .sidebar nav li {
            margin-bottom: 20px;
        }

        .sidebar nav a {
            text-decoration: none;
            color: #cfd8dc;
            font-size: 16px;
            display: flex;
            align-items: center;
            padding: 10px;
            border-radius: 6px;
            transition: background 0.3s;
            cursor: pointer;
        }

        .sidebar nav a:hover {
            background-color: #34495e;
            color: white;
        }

        .sidebar nav a.active {
            background-color: #3498db;
            color: white;
        }

        /* Main Content */
        .main {
            flex: 1;
            padding: 20px;
        }

        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 22px;
        }

        form {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
            text-align: center;
        }

        input[type="date"], button {
            padding: 8px 12px;
            font-size: 14px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            background-color: #2c3e50;
            color: white;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #1a242f;
        }

        .print-btn {
            background-color: #3d3e3dff;
            margin: 20px auto;
            display: block;
            font-size: 16px;
            padding: 10px 20px;
            border-radius: 8px;
            color: white;
            transition: background-color 0.3s ease;
        }

        .print-btn:hover {
            background-color: #219150;
        }

        .table-container {
            overflow-x: auto;
            margin: 0 auto;
            max-width: 100%;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            min-width: 600px;
            background: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 12px 16px;
            text-align: center;
            border-bottom: 1px solid #ecf0f1;
        }

        th {
            background-color: #565756ff;
            color: white;
            font-size: 15px;
            text-transform: uppercase;
        }

        tr:hover {
            background-color: #f1f8f6;
        }

        .actif { background-color: #a8e6a3; font-weight: bold; }
        .en_panne { background-color: #f8a5a5; font-weight: bold; }
        .inactif { background-color: #ffdd99; font-weight: bold; }

        .actions button {
            padding: 6px 12px;
            font-size: 14px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .update-btn {
            background-color: #3498db;
            color: white;
        }

        .periode {
            text-align: center;
            font-style: italic;
            margin-bottom: 10px;
        }

        .print-header, .print-signature {
            display: none;
        }

        @media screen and (max-width: 600px) {
            h2 {
                font-size: 18px;
            }

            input[type="date"], button {
                width: 100%;
                max-width: 250px;
            }

            .actions button {
                font-size: 12px;
                padding: 6px;
            }

            th, td {
                padding: 10px 8px;
                font-size: 13px;
            }
        }

        @media print {
            body {
                background: white;
                color: #000;
                font-family: 'Georgia', serif;
                font-size: 12pt;
                margin: 40px;
            }

            .print-btn, form, .actions, th:last-child, td:last-child, h2, .periode, .sidebar {
                display: none;
            }

            .print-header {
                display: block;
                text-align: center;
                font-size: 24pt;
                font-weight: bold;
                margin-bottom: 30px;
                color: #000;
                border-bottom: 2px solid #000;
                padding-bottom: 20px;
                letter-spacing: 3px;
                
               
               
            }

             .print-signature {
                display: block;
                text-align: right;
                font-size: 11pt;
                
                margin-bottom: 30px;
                color: #000;
                
                padding-bottom: 20px;
                letter-spacing: 1px;
                margin-top: 40px;
                 
                
               
               
            }




            table {
                width: 100%;
                border-collapse: collapse;
                font-size: 11pt;
                box-shadow: none;
            }

            th, td {
                border: 1px solid #000;
                padding: 10px;
                text-align: left;
            }

            th {
                background-color: #eee;
                font-weight: bold;
            }

            .print-date {
                position: absolute;
                bottom: 10px;
                width: 100%;
                text-align: center;
                font-size: 12pt;
            }

            @page {
                margin: 40px;
            }
        }
        
        
    </style>
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar">
    <div class="logo">🧑‍💼 Super Admin</div>
    <nav>
        <ul>
            <li><a href="superAdmin.php" class="active">Dashboard</a></li>
            <li><a href="utilisateur.php">👥 Gérer utilisateurs</a></li>
            <li><a href="equipement.php">🛠️ Gérer équipements</a></li>
             <li><a href="dash_par_app.php">Dashboard par Appartenance</a></li>
            <li><a href="deconnexion.php">Se déconnecter</a></li>
            
        </ul>
    </nav>
</aside>

<!-- Main Content -->
<div class="main">
    <h2>📅 Dashboard des équipements par période</h2>

    <form method="GET">
        <label for="date_debut">📅 Date début :</label>
        <input type="date" name="date_debut" required value="<?= $date_debut ?>">
        &nbsp;&nbsp;
        <label for="date_fin">📅 Date fin :</label>
        <input type="date" name="date_fin" required value="<?= $date_fin ?>">
        &nbsp;&nbsp;
        <button type="submit">🔎 Voir le dashboard</button>
    </form>

    <?php if ($date_debut && $date_fin): ?>
        <p class="periode">📊 Période sélectionnée : <strong><?= $date_debut ?></strong> à <strong><?= $date_fin ?></strong></p>
    <?php endif; ?>

    <?php if (!empty($stats)): ?>
        <div style="text-align: center;">
            <button onclick="window.print()" class="print-btn">🖨️ Imprimer le dashboard</button>
        </div>
    <?php endif; ?>

    <table>
      <div class="print-header">
    SGPIM - Dashboard des <br>
             équipements<br><br>

    Date : <?= date('d/m/Y') ?><br><br>
</div>



        <tr>
            <th>Type</th>
            <th>Total</th>
            <th>Actif 🟩</th>
            <th>En panne 🟥</th>
            <th>Inactif 🟧</th>
            <th>Actions</th>
        </tr>
        

        <?php foreach ($stats as $type => $info): ?>
        <tr>
            <td><?= htmlspecialchars($type) ?></td>
            <td><?= $info['total'] ?></td>
            <td class="actif"><?= $info['actif'] ?></td>
            <td class="en_panne"><?= $info['en panne'] ?></td>
            <td class="inactif"><?= $info['inactif'] ?></td>
            <td class="actions">
                <a href="equipement_par_type.php?type=<?= urlencode($type) ?>">
                    <button class="update-btn">📋 Gérer</button>
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <!-- Signature Section -->
<div class="print-signature">
    Fait à Yaoundé, le <?= date('d/m/Y') ?><br>
    Responsable Technique 
</div>
</div>
                  


</body>
</html>

    