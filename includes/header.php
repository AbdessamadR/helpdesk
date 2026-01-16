<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>HelpDesk</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        nav a { margin-right: 10px; }
    </style>
</head>
<body>

<nav>
<?php if (isset($_SESSION['user_id'])): ?>
    <a href="/tickets/list.php">Mes tickets</a>
    <a href="/tickets/create.php">Créer ticket</a>

    <?php if ($_SESSION['role'] === 'ROLE_ADMIN'): ?>
        <a href="/admin/tickets.php">Admin</a>
    <?php endif; ?>

    <a href="/logout.php">Logout</a>
<?php else: ?>
    <a href="/login.php">Login</a>
<?php endif; ?>
</nav>

<hr>
