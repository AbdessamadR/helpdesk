<?php
require '../../config/db.php';
require '../../config/auth.php';
requireAdmin();

$tickets = $pdo->query("SELECT * FROM tickets")->fetchAll();
?>

<h2>Admin - Tickets</h2>

<?php foreach ($tickets as $t): ?>
<form method="post" action="change_status.php">
  <?= $t['title'] ?>
  <input type="hidden" name="id" value="<?= $t['id'] ?>">
  <select name="status">
    <option>OPEN</option>
    <option>IN_PROGRESS</option>
    <option>CLOSED</option>
  </select>
  <button>OK</button>
</form>
<?php endforeach; ?>
