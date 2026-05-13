<?php
include('connection.php');
$table_name=$show_table;

$stmt = $conn->prepare("SELECT * FROM $table_name ORDER BY created_at");
$stmt->execute();

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

return $users;