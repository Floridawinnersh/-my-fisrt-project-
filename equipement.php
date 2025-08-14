<?php
// Affiche les erreurs PHP (utile pour le débogage)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Connexion MySQLi
$conn = new mysqli("localhost", "root", "", "delegation");
if ($conn->connect_error) {
  die("Erreur de connexion : " . $conn->connect_error);
}

// Récupération des utilisateurs
$users = $conn->query("SELECT id_user, username FROM utilisateur");

// Récupération des structures
$structures = $conn->query("SELECT id_structure, nom_structure FROM structure");

//Récupération des services
 $services = $conn->query("SELECT id_service, nom_service FROM service");


// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $nom_equipement = $_POST['nom_equipement'];
  $marque = $_POST['marque_equipement'];
  $serie = $_POST['serie'];
  $numero_serie = $_POST['numero_serie'];
  $id_user = $_POST['id_user'];
  $id_structure = $_POST['id_structure'];
  $id_service=$_POST['id_service'];
  $annee = $_POST['annee'];
  $commentaire = $_POST['commentaire'];
  $etat = $_POST['etat'];
  $site = $_POST['site'];
  $nom_utilisateur = $_POST['nom_utilisateur'];
  $type_equipement = $_POST['type_equipement'];

  $sql = "INSERT INTO equipement (
        nom_equipement, marque_equipement, serie, numero_serie,
        id_user, id_structure, id_service, annee,
        commentaire, etat, site ,nom_utilisateur, type_equipement
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";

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
    echo "<p style='color:green;'>✅ Équipement enregistré avec succès !</p>";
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
  <title>Ajouter un équipement</title>
  <link rel="stylesheet" href="../css/bootstrap.min.css">
  <style>
    * {
      padding: 0;
      margin: 0;
      box-sizing: border-box;
    }

    body {
      background-color: white;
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
    textarea{
      
      display: flex;
      align-items: center;
      border: 2px solid black;
      width: 100%;
      height: 30px;
      border-radius: 5px;
      margin-bottom: 15px;
    }
  </style>
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar">
    <div class="logo">🧑‍💼 Super Admin</div>
    <nav>
        <ul>
            <li><a href="superAdmin.php" >Dashboard</a></li>
            <li><a href="utilisateur.php">👥 Gérer utilisateurs</a></li>
            <li><a href="equipement.php" class="active">🛠️ Gérer équipements</a></li>
             <li><a href="dash_par_app.php">Dashboard par Appartenance</a></li>
            <li><a href="deconnexion.php">Se déconnecter</a></li>
           
        </ul>
    </nav>
</aside>

<!-- Main Content -->
<div class="main-content">
  <div style="display: flex; justify-content: flex-end; padding: 20px;">
    <a href="tab.php" class="btn-gestion">📋 Gérer les équipements</a>
  </div>

  <div class="container">
    <h2>Ajouter un équipement</h2>
    <form method="POST">
      <label>Nom de l'équipement:</label>
      <input type="text" name="nom_equipement" required><br>

      <label>Marque:</label>
      <input type="text" name="marque_equipement"><br>

      <label>Série:</label>
      <input type="text" name="serie"><br>

      <label>Numéro de série:</label>
      <input type="text" name="numero_serie"><br>

      <label>Utilisateur:</label>
      <select name="id_user" required>
        <option value="">-- Sélectionner --</option>
        <?php while ($user = $users->fetch_assoc()): ?>
          <option value="<?= $user['id_user'] ?>"><?= $user['username'] ?></option>
        <?php endwhile; ?>
      </select><br>

      <label>Structure:</label>
      <select name="id_structure" required>
        <option value="">-- Sélectionner --</option>
        <?php while ($structure = $structures->fetch_assoc()): ?>
          <option value="<?= $structure['id_structure'] ?>"><?= $structure['nom_structure'] ?></option>
        <?php endwhile; ?>
      </select><br>

      <label>Service:</label>
      <select name="id_service" required>
        <option value="">-- Sélectionner --</option>
        <?php while ($service = $services->fetch_assoc()): ?>
          <option value="<?= $service['id_service'] ?>"><?= $service['nom_service'] ?></option>
        <?php endwhile; ?>
      </select><br>

      <label>Type équipement :</label>
      <input type="text" name="type_equipement" required><br>

      <label>Année:</label>
      <input type="date" name="annee" required><br>

      <label>Commentaire:</label>
      <textarea name="commentaire"></textarea><br>

      <label>Nom de l'utilisateur : </label>
      <input type="text" name="nom_utilisateur" required><br>

      <label>État:</label>
      <select name="etat">
        <option value="Actif">Actif</option>
        <option value="Inactif">Inactif</option>
        <option value="en panne">En panne</option>
      </select><br>

      <label>Site:</label>
      <input type="text" name="site"><br>

      <button type="submit">Enregistrer</button>
    </form>
  </div>
</div>

</body>
</html>
