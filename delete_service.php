<?php
include 'db.php';
session_start();

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Check ownership or admin role 
    $stmt = $pdo->prepare("SELECT user_id FROM services WHERE id = ?");
    $stmt->execute([$id]);
    $service = $stmt->fetch();

    if ($service && ($service['user_id'] == $_SESSION['user_id'] || $_SESSION['role'] == 'admin')) {
        $del = $pdo->prepare("DELETE FROM services WHERE id = ?");
        $del->execute([$id]);
    }
}
header("Location: dashboard.php");
exit();
