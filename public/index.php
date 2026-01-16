<?php
session_start();

// Redirection si déjà connecté
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'ROLE_ADMIN') {
        header('Location: /admin/tickets.php');
    } else {
        header('Location: /tickets/list.php');
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>HelpDesk - Accueil</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
            width: 350px;
        }
        h1 {
            color: #333;
            margin-bottom: 20px;
        }
        p {
            color: #555;
            margin-bottom: 30px;
        }
        a button {
            background: #4CAF50;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }
        a button:hover {
            background: #45a049;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Bienvenue sur HelpDesk</h1>
        <p>Gérez vos tickets de support informatique facilement.</p>
        <a href="/login.php"><button>Se connecter</button></a>
    </div>
</body>
</html>
