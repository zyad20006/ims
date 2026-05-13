<?php

include('connection.php');

$id = $_GET['id'];

$stmt = $conn->prepare("
    SELECT supplier_name, supplier.id
    FROM supplier, productsuppliers
    WHERE
        productsuppliers.product = :id
    AND
        productsuppliers.suppliers = supplier.id
");

$stmt->execute([
    ':id' => $id
]);

$suppliers = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($suppliers);
?>