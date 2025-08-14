<?php
session_start();

// Connexion à la base de données
$conn = new mysqli("localhost", "root", "", "delegation");

if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
}

    // Requête avec jointure pour récupérer le rôle
    $stmt = $conn->prepare("
        SELECT u.*, r.nom_role AS nom_role
        FROM utilisateur u
        INNER JOIN role r ON u.id_role = r.id_role
        WHERE u.username = ?
    ");

    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    // Vérification du mot de passe
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['nom_role'];

        // Redirection selon le rôle
       // echo  $user['nom_role'];
        switch ($user['nom_role']) {
            case 'user':
                header("Location: user.php");
                break;
            case 'admin':
                header("Location:admin.php");
                break;
            case 'superAdmin':
                header("Location: superAdmin.php");
                break;
            default:
                $erreur = "Rôle inconnu.";
                exit();
        }
        exit();
    } else {
        $erreur = "❌ Identifiants incorrects.";
    }
    

?>

  


<!DOCTYPE html <html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Plateforme de Délégation</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #ccc;
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-box {
            background: linear-gradient( #4456cfff , #4456cfff) ;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10 15px rgba(0, 0, 0, 0.3);
            width: 380px;
        }

        h2 {
            margin-bottom: 10px;
            text-align: center;
        }

        .description {
            text-align: center;
            font-size: 14px;
            margin-bottom: 20px;
            color: #eee;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: none;
            border-radius: 8px;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #2980b9;
            border: none;
            border-radius: 8px;
            color: #fff;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background-color: #1abc9c;
        }

        .links {
            margin-top: 10px;
            text-align: center;
            font-size: 13px;
        }

        .links a {
            color: #ecf0f1;
            text-decoration: underline;
        }

        .footer {
            margin-top: 25px;
            text-align: center;
            font-size: 11px;
            color: #ccc;
        }
    </style>
</head>

<body>

    <div class="login-box">
        <h2>Bienvenue</h2>
        <div class="description">
            Accédez à votre espace personnel de gestion de vos équipements.
        </div>
        <form method="POST">

            <label>Username :</label><br>
            <input type="text" name="username" required><br><br>

            <label>Password :</label><br>
            <input type="password" name="password" required><br><br>

            <button type="submit">Se connecter ✅</button>

        </form>
        <div class="links">
            <div class="links">
                <span>🔐 Votre mot de passe vous est fourni par l’administrateur de votre structure.</span> <br>

            </div>
            <div class="etoile"></div>
        </div>
        <div class="footer">
            © 2025 Plateforme de Délégation. <br>
            À propos : Solution numérique pour une gestion simplifiée et collaborative des équipes et des missions.
        </div>
    </div>

</body>

</html>




