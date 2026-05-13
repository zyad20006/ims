<?php
$data = $_POST;

$user_id    = (int) $data['userId'];
$first_name = $data['f_name'];
$last_name  = $data['l_name'];
$email      = $data['email'];

try {
    include("connection.php");

    // استخدم placeholders
    $stmt = $conn->prepare("UPDATE users 
                            SET email = :email, first_name = :first_name, last_name = :last_name ,update_at=NOW()                            WHERE id = :id");

    // نفذ الاستعلام مع البيانات
    $stmt->execute([
        ':email'      => $email,
        ':first_name' => $first_name,
        ':last_name'  => $last_name,
        ':id'         => $user_id
    ]);

    echo json_encode([
        'success' => true,
        'message' => $first_name . ' ' . $last_name . ' successfully updated'
    ]);

} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error processing: ' . $e->getMessage()
    ]);
}