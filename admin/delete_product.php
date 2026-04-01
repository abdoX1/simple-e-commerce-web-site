<?php
require '../config.php';
if(empty($_SESSION['is_admin'])){ header('Location: login.php'); exit; }

$id = (int)($_GET['id'] ?? 0);
if($id){
    $stmt = $pdo->prepare('DELETE FROM products WHERE id = ?');
    $stmt->execute([$id]);
}
header('Location: index.php'); exit;
