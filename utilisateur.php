<?php
// Connexion à la base
$conn = new mysqli("localhost", "root", "", "delegation");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// Récupération des rôles
$role = $conn->query("SELECT id_role, nom_role FROM role");

// Récupération des structures
$structure = $conn->query("SELECT id_structure, nom_structure FROM structure");

$service = $conn->query("SELECT id_service, nom_service FROM service");

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $id_role = $_POST['id_role'];
    $id_structure = $_POST['id_structure'];
    $id_service = $_POST['id_service'];

    // Hachage du mot de passe
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $regex = '/^[A-Za-z0-9]+$/';

    $erreurs = [];

    if (!preg_match($regex, $username)) {
        $erreurs[] = "Le nom d'utilisateur ne doit contenir que des lettres et chiffres, sans espace ni caractères spéciaux.";
    }

    if (!preg_match($regex, $password)) {
        $erreurs[] = "Le mot de passe ne doit contenir que des lettres et chiffres.";
    }

    if (!empty($erreurs)) {
        foreach ($erreurs as $erreur) {
            echo "<p style='color:red;'>$erreur</p>";
        }
    }

    // Insertion dans la base
    $sql = "INSERT INTO utilisateur (username, password, id_role, id_structure, id_service) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssii", $username, $hashedPassword, $id_role, $id_structure, $id_service);

    if ($stmt->execute()) {
        echo "<p style='color:green;'>✅ Utilisateur ajouté avec succès !</p>";
    } else {
        echo "<p style='color:red;'>❌ Erreur : " . $stmt->error . "</p>";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Créer un utilisateur</title>
  <link rel="stylesheet" href="../css/bootstrap.min.css">
  <style>
    *{
      padding: 0;
      margin: 0;
      box-sizing: border-box;
    }

    body {
      background-color: white;
      padding: 0 10px;
      display: flex;
    }

    .sidebar {
      width: 250px;
      background-color: #1f2d3d;
      color: white;
      display: flex;
      flex-direction: column;
      padding: 20px;
      height: 100vh;
      position: fixed;
      top: 0;
      left: 0;
      box-shadow: 2px 0px 5px rgba(0, 0, 0, 0.1);
    }

    .sidebar .logo {
      font-size: 22px;
      font-weight: bold;
      margin-bottom: 40px;
      text-align: center;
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

    .main-content {
      margin-left: 270px;
      padding: 20px;
      width: calc(100% - 270px);
    }

    .container {
      border: 5px solid black;
      max-width: 500px;
      background-color: white;
      margin: 20px auto;
      padding: 30px;
      box-shadow: 5px 5px 5px rgba(1, 53, 239, 0.5);
      border-radius: 5px;
    }

    h2 {
      font-size: 24px;
      font-weight: 700;
      margin-bottom: 25px;
      color: black;
      text-transform: uppercase;
      text-align: center;
      box-shadow: 1px 4px 8px blue;
    }

    form {
      width: 100%;
    }

    input, select {
      margin-bottom: 15px;
      display: flex;
      align-items: center;
      border: 2px solid black;
      width: 100%;
      height: 30px;
      border-radius: 5px;
    }

    label {
      width: 200px;
      margin-right: 10px;
      font-size: 16px;
      font-weight: bold;
      color: black;
    }

    button {
      border: 5px solid #ccc;
      color: black;
      background-color: gray;
      width: 150px;
      height: 25px;
      border-radius: 5px;
      margin-left: 130px;
      font-weight: bold;
      box-shadow: 1px 5px 7px blue;
    }

    .btn-gestion {
      background-color: #3498db;
      color: white;
      padding: 10px 16px;
      border-radius: 6px;
      text-decoration: none;
      font-weight: bold;
      box-shadow: 1px 4px 6px rgba(0, 0, 255, 0.3);
      transition: background-color 0.3s ease;
    }

    .btn-gestion:hover {
      background-color: #217dbb;
    }
  </style>
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar">
    <div class="logo">🧑‍💼 Super Admin</div>
    <nav>
        <ul>
            <li><a href="superAdmin.php" > Dashboard</a></li>
            <li><a href="utilisateur.php" class="active">👥 Gérer utilisateurs</a></li>
            <li><a href="equipement.php">🛠️ Gérer équipements</a></li>
              <li><a href="dash_par_app.php">Dashboard par Appartenance</a></li>
            <li><a href="deconnexion.php">Se déconnecter</a></li>
          
        </ul>
    </nav>
</aside>

<!-- Main Content -->
<div class="main-content">
  <div style="display: flex; justify-content: flex-end; padding: 20px;">
    <a href="liste_utilisateurs.php" class="btn-gestion">👥 Gérer les utilisateurs</a>
  </div>

  <div class="container">
    <h2>Créer un utilisateur</h2>

    <form method="POST" action="">
      <label>Nom d'utilisateur :</label><br>
      <input type="text" name="username" required><br><br>

      <label>Mot de passe :</label><br>
      <input type="password" name="password" required><br><br>

      <label>Rôle :</label><br>
      <select name="id_role" required>
        <option value="">-- Choisir un rôle --</option>
        <?php while ($row = $role->fetch_assoc()) {
          echo "<option value='{$row['id_role']}'>{$row['nom_role']}</option>";
        } ?>
      </select><br><br>

      <label>Service :</label><br>
      <select name="id_service" required>
        <option value="">-- Choisir un service --</option>
        <?php while ($row = $service->fetch_assoc()) {
          echo "<option value='{$row['id_service']}'>{$row['nom_service']}</option>";
        } ?>
      </select><br><br>

      <label>Structure :</label><br>
      <select name="id_structure" required>
        <option value="">-- Choisir une structure --</option>
        <?php while ($row = $structure->fetch_assoc()) {
          echo "<option value='{$row['id_structure']}'>{$row['nom_structure']}</option>";
        } ?>
      </select><br><br>

      <button type="submit">Créer</button>
    </form>
  </div>
</div>

</body>
</html>
