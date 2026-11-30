<?php
require 'config.php';
require 'functions.php';

checkAuth();

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT user_id FROM requests WHERE id = ?");
$stmt->execute([$id]);
$request = $stmt->fetch();

if ($request && (isAdmin() || $request['user_id'] == $_SESSION['user_id'])) {
    $stmt = $pdo->prepare("DELETE FROM requests WHERE id = ?");
    $stmt->execute([$id]);
}

header('Location: index.php');
exit;
?>