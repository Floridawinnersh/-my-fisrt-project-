<?php
// Connexion à la base de données
$conn = new mysqli("localhost", "root", "", "delegation");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// Récupérer les données de l'utilisateur à modifier si un ID est passé
$id = $_GET['id'] ?? null;
$utilisateur = null;
if ($id) {
    // Sélectionner l'utilisateur avec l'ID spécifié
    $stmt = $conn->prepare("SELECT * FROM utilisateur WHERE id_user = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $utilisateur = $result->fetch_assoc();
    $stmt->close();
}

// Récupérer les rôles, structures et services disponibles pour le formulaire
$roles = $conn->query("SELECT * FROM role");
$structures = $conn->query("SELECT * FROM structure");
$services = $conn->query("SELECT * FROM service");

// Traitement du formulaire de modification
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    
    $role = $_POST['role'];
    $structure = $_POST['structure'];
    $service = $_POST['service'];
    $password = $_POST['password'];

    // Si un mot de passe est saisi, on le hache avant de le mettre à jour
    if (!empty($password)) {
        // Hacher le mot de passe
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    } else {
        // Si le mot de passe est vide, conserver l'ancien mot de passe
        $hashed_password = $utilisateur['password'];
    }

    // Mettre à jour les informations de l'utilisateur
    $stmt = $conn->prepare("UPDATE utilisateur SET username = ?, id_role = ?, id_structure = ?, id_service = ?, password = ? WHERE id_user = ?");
    $stmt->bind_param("siiisi", $username,  $role, $structure, $service, $hashed_password, $id);
    
    if ($stmt->execute()) {
        echo "<p style='color:green;'>Utilisateur modifié avec succès !</p>";
        // Optionnel : Redirection vers la liste des utilisateurs
        // header("Location: liste_utilisateurs.php");
    } else {
        echo "<p style='color:red;'>Erreur lors de la modification de l'utilisateur.</p>";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Utilisateur</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f7fa;
            padding: 40px;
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
       
        input[type="password"],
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
    <h2>Modifier Utilisateur #<?= htmlspecialchars($id) ?></h2>

    <form method="POST">
        <!-- Nom d'utilisateur -->
        <label for="username">Nom d'utilisateur :</label>
        <input type="text" name="username" id="username" value="<?= htmlspecialchars($utilisateur['username'] ?? '') ?>" required>

        
        <!-- Rôle -->
        <label for="role">Rôle :</label>
        <select name="role" id="role" required>
            <?php while ($role = $roles->fetch_assoc()) { ?>
                <option value="<?= $role['id_role'] ?>" <?= $role['id_role'] == $utilisateur['id_role'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($role['nom_role']) ?>
                </option>
            <?php } ?>
        </select>

        <!-- Structure -->
        <label for="structure">Structure :</label>
        <select name="structure" id="structure" required>
            <?php while ($structure = $structures->fetch_assoc()) { ?>
                <option value="<?= $structure['id_structure'] ?>" <?= $structure['id_structure'] == $utilisateur['id_structure'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($structure['nom_structure']) ?>
                </option>
            <?php } ?>
        </select>

        <!-- Service -->
        <label for="service">Service :</label>
        <select name="service" id="service" required>
            <?php while ($service = $services->fetch_assoc()) { ?>
                <option value="<?= $service['id_service'] ?>" <?= $service['id_service'] == $utilisateur['id_service'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($service['nom_service']) ?>
                </option>
            <?php } ?>
        </select>

        <!-- Mot de passe -->
        <label for="password">Mot de passe :</label>
        <input type="password" name="password" id="password" placeholder="Laissez vide pour ne pas changer le mot de passe">

        <input type="submit" value="Mettre à jour">
    </form>

    <a href="liste_utilisateurs.php" class="back-link">Retour à la liste des utilisateurs</a>
</div>

</body>
</html>
