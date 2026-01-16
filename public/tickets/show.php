<?php
require '../../config/db.php';
require '../../config/auth.php';
requireLogin(); // Vérifie que l'utilisateur est connecté

// Récupérer l'ID du ticket depuis l'URL
$id = $_GET['id'];

// Récupérer le ticket
$stmt = $pdo->prepare("SELECT * FROM tickets WHERE id = ?");
$stmt->execute([$id]);
$ticket = $stmt->fetch();

// Owner-check : si le ticket n'existe pas ou que l'utilisateur n'est pas owner/admin
if (!$ticket || ($ticket['owner_id'] != $_SESSION['user_id'] && $_SESSION['role'] !== 'ROLE_ADMIN')) {
    http_response_code(403);
    exit('403 Forbidden');
}

// Récupérer tous les messages du ticket
$msg = $pdo->prepare("SELECT * FROM messages WHERE ticket_id=? ORDER BY created_at");
$msg->execute([$id]);
$messages = $msg->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Ticket #<?= htmlspecialchars($ticket['id']) ?></title>
<style>
body { font-family: Arial, sans-serif; background: #f0f2f5; padding: 20px; }
.ticket-info { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 20px; }
.ticket-info h2 { margin: 0 0 10px; }
.ticket-info span { font-size: 0.9em; color: #555; }
.messages { margin-bottom: 20px; }
.message { background: #fff; padding: 10px; border-radius: 6px; margin-bottom: 10px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
.message strong { display: block; margin-bottom: 5px; }
.message small { color: #888; font-size: 0.8em; }
.status-OPEN { border-left: 5px solid #28a745; }
.status-IN_PROGRESS { border-left: 5px solid #ffc107; }
.status-CLOSED { border-left: 5px solid #6c757d; }
textarea { width: 100%; height: 80px; padding: 10px; border-radius: 6px; border: 1px solid #ccc; margin-bottom: 10px; }
button { padding: 10px 20px; border: none; border-radius: 6px; background: #4CAF50; color: #fff; cursor: pointer; }
button:hover { background: #45a049; }
</style>
</head>
<body>

<div class="ticket-info status-<?= htmlspecialchars($ticket['status']) ?>">
    <h2><?= htmlspecialchars($ticket['title']) ?> (<?= htmlspecialchars($ticket['status']) ?>)</h2>
    <span>Catégorie: <?= htmlspecialchars($ticket['category']) ?> | Priorité: <?= htmlspecialchars($ticket['priority']) ?> | Créé: <?= $ticket['created_at'] ?> | Dernière MAJ: <?= $ticket['updated_at'] ?></span>
</div>

<div class="messages">
<?php foreach ($messages as $m): ?>
    <div class="message">
        <strong><?= $m['author_id'] == $_SESSION['user_id'] ? 'Moi' : 'Admin' ?></strong>
        <p><?= htmlspecialchars($m['content']) ?></p>
        <small><?= $m['created_at'] ?></small>
    </div>
<?php endforeach; ?>
</div>

<?php if ($ticket['status'] !== 'CLOSED'): ?>
<form method="post" action="add_message.php">
    <input type="hidden" name="ticket_id" value="<?= $ticket['id'] ?>">
    <textarea name="content" placeholder="Votre message..."></textarea>
    <button>Envoyer</button>
</form>
<?php else: ?>
<p>Ticket fermé, vous ne pouvez plus poster de message.</p>
<?php endif; ?>

</body>
</html>
