<?php
$conn = new mysqli("localhost", "root", "", "delegation");
if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

$id = $_GET['id'] ?? null;

if ($id) {
    $stmt = $conn->prepare("SELECT * FROM equipement WHERE id_equipement = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $equipement = $result->fetch_assoc();
    $stmt->close();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nom = $_POST['nom_equipement'];
        $etat = $_POST['etat'];
        $date_entree = $_POST['date_entree'];
        $type = $_POST['type'];

        $stmt = $conn->prepare("UPDATE equipement SET nom_equipement = ?, etat = ?, date_entree = ?, type_equipement = ? WHERE id_equipement = ?");
        $stmt->bind_param("ssssi", $nom, $etat, $date_entree, $type, $id);
        $stmt->execute();
        $stmt->close();

       header("Location: equipement_par_type.php?type=" . urlencode($type));
exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>🛠️ Modifier Équipement</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #eef2f5;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 60px auto;
            background-color: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #34495e;
        }

        input[type="text"],
        input[type="date"],
        select {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
            background-color: #fdfdfd;
        }

        input[type="submit"] {
            width: 100%;
            background-color: #27ae60;
            color: white;
            border: none;
            padding: 14px;
            font-size: 16px;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #219150;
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
        <h2>🛠️ Modifier l'Équipement #<?= htmlspecialchars($id) ?></h2>

        <form method="POST">
            <label for="nom_equipement">Nom :</label>
            <input type="text" name="nom_equipement" id="nom_equipement" value="<?= htmlspecialchars($equipement['nom_equipement']) ?>" required>

            <label for="etat">État :</label>
            <select name="etat" id="etat" required>
                <option value="actif" <?= $equipement['etat'] === 'actif' ? 'selected' : '' ?>>Actif</option>
                <option value="inactif" <?= $equipement['etat'] === 'inactif' ? 'selected' : '' ?>>Inactif</option>
                <option value="en panne" <?= $equipement['etat'] === 'en panne' ? 'selected' : '' ?>>En panne</option>
            </select>

            <label for="date_entree">Date d’entrée :</label>
            <input type="date" name="date_entree" id="date_entree" value="<?= htmlspecialchars($equipement['date_entree']) ?>" required>

            <label for="type">Type :</label>
            <input type="text" name="type" id="type" value="<?= htmlspecialchars($equipement['type_equipement']) ?>" required>

            <input type="submit" value="💾 Enregistrer">
        </form>

        <a href="dash.php" class="back-link">⬅️ Retour au tableau de bord</a>
    </div>
</body>
</html>