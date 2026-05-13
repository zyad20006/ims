<?php

include('connection.php');

$id = $_GET['id'];

/* Product Details */
$stmt = $conn->prepare("SELECT * FROM products WHERE id = :id");
$stmt->execute([
    ':id' => $id
]);

$row = $stmt->fetch(PDO::FETCH_ASSOC);


/* Fetch suppliers */
$stmt = $conn->prepare("
    SELECT supplier_name, supplier.id
    FROM supplier
    INNER JOIN productsuppliers
        ON productsuppliers.suppliers = supplier.id
    WHERE productsuppliers.product = :id
");

$stmt->execute([
    ':id' => $id
]);

$suppliers = $stmt->fetchAll(PDO::FETCH_ASSOC);

$row['supplier'] = array_column($suppliers, 'id');

echo json_encode($row);