<?php
include('connection.php');

$stmt = $conn->prepare("SELECT * FROM users ORDER BY created_at");
$stmt->execute();

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

return $users;