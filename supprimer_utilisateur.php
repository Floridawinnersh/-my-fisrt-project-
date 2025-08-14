<?php
$conn = new mysqli("localhost", "root", "", "delegation");

if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

$id = $_GET['id'] ?? null;

if ($id) {
    // Préparer et exécuter la requête de suppression
    $stmt = $conn->prepare("DELETE FROM utilisateur WHERE id_user = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        // Redirection vers la page des utilisateurs après suppression
        header("Location: liste_utilisateurs.php");
        exit;
    } else {
        echo "Erreur lors de la suppression de l'utilisateur.";
    }

    $stmt->close();
} else {
    echo "Aucun utilisateur trouvé à supprimer.";
}

$conn->close();
?>
