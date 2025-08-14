<?php
$conn = new mysqli("localhost", "root", "", "delegation");
if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

$id = $_GET['id'] ?? null;

if ($id) {
    // Supprimer l’équipement
    $stmt = $conn->prepare("DELETE FROM equipement WHERE id_equipement = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

// Redirection vers le dashboard
header("Location: dash.php");
exit;
?>