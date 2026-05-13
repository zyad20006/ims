<?php
$data = $_POST;
$user_id    = (int) $data['user_id'];
$first_name = $data['f_name'];   
$last_name  = $data['l_name'];   

try {
    include("connection.php");

    $stmt = $conn->prepare("DELETE FROM users WHERE id = :id");

    $stmt->execute([':id' => $user_id]);  

    echo json_encode([
        'success' => true,
        'message' => $first_name . ' ' . $last_name . ' successfully deleted'
         ]);

} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error processing'
    ]);
}