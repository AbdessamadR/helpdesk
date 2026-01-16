<?php
require '../../config/db.php';
require '../../config/auth.php';
requireLogin();

// Requête avec filtres GET
$sql = "SELECT * FROM tickets WHERE owner_id = ?";
$params = [$_SESSION['user_id']];

foreach (['status','priority','category'] as $f) {
    if (!empty($_GET[$f])) {
        $sql .= " AND $f = ?";
        $params[] = $_GET[$f];
    }
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tickets = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Mes tickets</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f0f2f5;
    padding: 20px;
}
h2 { color: #333; margin-bottom: 20px; }
.filters { margin-bottom: 20px; }
.filters select { padding: 8px; margin-right: 10px; border-radius: 5px; }
button { padding: 8px 15px; border-radius: 5px; cursor: pointer; background: #4CAF50; color: white; border: none; }
button:hover { background: #45a049; }
.ticket-list a {
    display: block;
    background: #fff;
    margin-bottom: 10px;
    padding: 12px 15px;
    border-radius: 8px;
    text-decoration: none;
    color: #333;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    transition: transform 0.1s, box-shadow 0.2s;
}
.ticket-list a:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
}
.status-open { border-left: 5px solid #28a745; }
.status-in_progress { border-left: 5px solid #ffc107; }
.status-closed { border-left: 5px solid #6c757d; }
</style>
</head>
<body>

<h2>Mes tickets</h2>

<div class="filters">
    <select id="filterStatus">
        <option value="">Tous statuts</option>
        <option value="OPEN">OPEN</option>
        <option value="IN_PROGRESS">IN_PROGRESS</option>
        <option value="CLOSED">CLOSED</option>
    </select>

    <select id="filterPriority">
        <option value="">Toutes priorités</option>
        <option value="LOW">LOW</option>
        <option value="MEDIUM">MEDIUM</option>
        <option value="HIGH">HIGH</option>
    </select>

    <select id="filterCategory">
        <option value="">Toutes catégories</option>
        <option value="Hardware">Hardware</option>
        <option value="Software">Software</option>
        <option value="Network">Network</option>
    </select>

    <button onclick="applyFilters()">Filtrer</button>
</div>

<div class="ticket-list">
<?php foreach ($tickets as $t): ?>
  <?php 
    $statusClass = strtolower($t['status']); // open, in_progress, closed
  ?>
  <a href="show.php?id=<?= $t['id'] ?>" class="status-<?= $statusClass ?>">
    <strong><?= htmlspecialchars($t['title']) ?></strong>
    <span> | <?= $t['category'] ?> | <?= $t['priority'] ?> | <?= $t['status'] ?></span>
  </a>
<?php endforeach; ?>
</div>

<script>
function applyFilters() {
    const status = document.getElementById('filterStatus').value;
    const priority = document.getElementById('filterPriority').value;
    const category = document.getElementById('filterCategory').value;

    let url = 'list.php?';
    if (status) url += 'status=' + encodeURIComponent(status) + '&';
    if (priority) url += 'priority=' + encodeURIComponent(priority) + '&';
    if (category) url += 'category=' + encodeURIComponent(category);

    window.location.href = url;
}

// garder la sélection après rechargement
window.onload = () => {
    const params = new URLSearchParams(window.location.search);
    if(params.get('status')) document.getElementById('filterStatus').value = params.get('status');
    if(params.get('priority')) document.getElementById('filterPriority').value = params.get('priority');
    if(params.get('category')) document.getElementById('filterCategory').value = params.get('category');
}
</script>

</body>
</html>
