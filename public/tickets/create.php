<?php
require '../../config/db.php';
require '../../config/auth.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare(
        "INSERT INTO tickets (owner_id,title,category,priority) VALUES (?,?,?,?)"
    );
    $stmt->execute([
        $_SESSION['user_id'],
        $_POST['title'],
        $_POST['category'],
        $_POST['priority']
    ]);
    header('Location: list.php');
}
?>

<form method="post">
  <h2>Nouveau ticket</h2>
  <input name="title" placeholder="Titre" required>
  <input name="category" placeholder="Catégorie" required>
  <select name="priority">
    <option>LOW</option>
    <option>MEDIUM</option>
    <option>HIGH</option>
  </select>
  <button>Créer</button>
</form>
