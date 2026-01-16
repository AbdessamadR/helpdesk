<?php
require '../../config/db.php';
require '../../config/auth.php';
requireLogin();

$stmt = $pdo->prepare("SELECT status FROM tickets WHERE id=?");
$stmt->execute([$_POST['ticket_id']]);
$ticket = $stmt->fetch();

if ($ticket['status'] === 'CLOSED') {
    die("Ticket clôturé");
}

$stmt = $pdo->prepare(
    "INSERT INTO messages(ticket_id,author_id,content) VALUES (?,?,?)"
);
$stmt->execute([
    $_POST['ticket_id'],
    $_SESSION['user_id'],
    $_POST['content']
]);

header("Location: show.php?id=".$_POST['ticket_id']);
