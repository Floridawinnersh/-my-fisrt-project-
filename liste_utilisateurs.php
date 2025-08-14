<?php
$conn = new mysqli("localhost", "root", "", "delegation");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// Récupération des utilisateurs
$utilisateurs = $conn->query("SELECT u.id_user, u.username, r.nom_role, s.nom_structure, sv.nom_service 
                              FROM utilisateur u
                              JOIN role r ON u.id_role = r.id_role
                              JOIN structure s ON u.id_structure = s.id_structure
                              JOIN service sv ON u.id_service = sv.id_service");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>👥 Liste des utilisateurs</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f4f7fa;
      padding: 40px;
    }
    h2 {
      text-align: center;
      color: #2c3e50;
      margin-bottom: 30px;
    }
    table {
      border-collapse: collapse;
      width: 95%;
      margin: 0 auto;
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
    a.btn {
      padding: 6px 12px;
      border-radius: 4px;
      text-decoration: none;
      font-weight: bold;
    }
    .modifier {
      background-color: #28a745;
      color: white;
    }
    .supprimer {
      background-color: #dc3545;
      color: white;
    }
    .modifier:hover {
      background-color: #218838;
    }
    .supprimer:hover {
      background-color: #c82333;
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

<h2>👥 Liste des utilisateurs</h2>

<table>
  <tr>
    <th>Nom d'utilisateur</th>
    <th>Rôle</th>
    <th>Structure</th>
    <th>Service</th>
    <th>Actions</th>
  </tr>
  <?php while ($row = $utilisateurs->fetch_assoc()) { ?>
    <tr>
      <td><?= htmlspecialchars($row['username']) ?></td>
      <td><?= htmlspecialchars($row['nom_role']) ?></td>
      <td><?= htmlspecialchars($row['nom_structure']) ?></td>
      <td><?= htmlspecialchars($row['nom_service']) ?></td>
      <td>
        <a href="modifier_utilisateur.php?id=<?= $row['id_user'] ?>" class="btn modifier">✏️ Modifier</a>
        <a href="supprimer_utilisateur.php?id=<?= $row['id_user'] ?>" class="btn supprimer" onclick="return confirm('Confirmer la suppression ?');">🗑️ Supprimer</a>
      </td>
    </tr>
  <?php } ?>
</table>
<a href="utilisateur.php" class="back-link"> ⬅️ Retour </a>

</body>
</html>