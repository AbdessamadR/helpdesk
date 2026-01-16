<?php
require '../../config/db.php';
require '../../config/auth.php';
requireAdmin();

$pdo->prepare(
  "UPDATE tickets SET status=? WHERE id=?"
)->execute([$_POST['status'], $_POST['id']]);

header('Location: tickets.php');
