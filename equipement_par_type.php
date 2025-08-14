<?php
$conn = new mysqli("localhost", "root", "", "delegation");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

$type = $_GET['type'] ?? null;
if (!$type) {
    die("Type d'équipement non spécifié.");
}

$stmt = $conn->prepare("SELECT id_equipement, nom_equipement, etat, date_entree FROM equipement WHERE type_equipement = ?");
$stmt->bind_param("s", $type);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>📋 Équipements de type <?= htmlspecialchars($type) ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 40px;
            background: #f4f4f4;
            color: #333;
        }

        h2 {
            color: #2c3e50;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-radius: 6px;
            overflow: hidden;
        }

        th, td {
            padding: 12px 16px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #27ae60;
            color: white;
            font-size: 16px;
        }

        tr:hover {
            background-color: #f9f9f9;
        }

        .actions {
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .actions a {
            text-decoration: none;
            padding: 8px 14px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 14px;
            transition: background-color 0.3s ease;
        }

        .update-btn {
            background-color: #3498db;
            color: white;
        }

        .update-btn:hover {
            background-color: #2980b9;
        }

        .delete-btn {
            background-color: #e74c3c;
            color: white;
        }

        .delete-btn:hover {
            background-color: #c0392b;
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
    <h2>📋 Équipements de type : <?= htmlspecialchars($type) ?></h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>État</th>
            <th>Date d'entrée</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id_equipement'] ?></td>
                <td><?= htmlspecialchars($row['nom_equipement']) ?></td>
                <td><?= htmlspecialchars($row['etat']) ?></td>
                <td><?= date('d/m/Y', strtotime($row['date_entree'])) ?></td>
                <td class="actions">
                    <a href="modifier_equipement.php?id=<?= $row['id_equipement'] ?>" class="update-btn">✏️ Modifier</a>
                    <a href="supprimer_equipement.php?id=<?= $row['id_equipement'] ?>" class="delete-btn" onclick="return confirm('Confirmer la suppression ?')">🗑️ Supprimer</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
    <a href="superAdmin.php" class="back-link"> ⬅️ Retour </a>
</body>
</html>