<?php
include("connection.php");

try{
$purchase_orders = $_POST['payload'];

foreach ($purchase_orders as $po) {

    $received =  (int) $po['qtyReceived'];
    $status   = $po['status'];
    $row_id   = $po['id'];
$qty_ordered =  (int) $po['qtyOrdered'];
    $qty_reming =  $qty_ordered - $received;

    $sql = "
    UPDATE order_product
    SET
        quantity_received = ?,
        status = ?,
        quantity_remaining = ?
    WHERE id = ?
";;

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        $received,
        $status,
        $qty_reming,
        $row_id
    ]);

}
$response=[
    'success'=>true,
    'message'=>"Purchase order successfully updated"
];
}catch(\Exception $e){
$response=[
    'success'=>false,
    'message'=>"error processing your request"
];
}
echo json_encode($response);
