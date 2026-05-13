<?php

$product_name = $_POST['product_name'];
$description  = $_POST['description'];
$pid          = $_POST['pid'];


// ================= IMAGE =================

$target_dir = "../uploads/products/";

$file_name_value = NULL;

$file_data = $_FILES['img'];

if($file_data['tmp_name'] != ''){

    $file_name = $file_data['name'];

    $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);

    $file_name = 'product-' . time() . '.' . $file_ext;

    // validate image
    $check = getimagesize($file_data['tmp_name']);

    if($check){

        // upload image
        if(
            move_uploaded_file(
                $file_data['tmp_name'],
                $target_dir . $file_name
            )
        ){

            $file_name_value = $file_name;

        }

    }

}


try{

    include("connection.php");


    // ================= UPDATE PRODUCT =================

    if($file_name_value){

        $sql = "
            UPDATE products
            SET
                product_name = ?,
                description  = ?,
                img          = ?
            WHERE id = ?
        ";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            $product_name,
            $description,
            $file_name_value,
            $pid
        ]);

    }else{

        $sql = "
            UPDATE products
            SET
                product_name = ?,
                description  = ?
            WHERE id = ?
        ";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            $product_name,
            $description,
            $pid
        ]);

    }



    // ================= DELETE OLD SUPPLIERS =================

    $sql = "DELETE FROM productsuppliers WHERE product = ?";

    $stmt = $conn->prepare($sql);

    $stmt->execute([$pid]);



    // ================= INSERT NEW SUPPLIERS =================

    $suppliers = isset($_POST['suppliers'])
        ? $_POST['suppliers']
        : [];


    foreach($suppliers as $supplier){

        $supplier_data = [

            'supplier_id' => $supplier,

            'product_id'  => $pid,

            'updated_at'  => date('Y-m-d H:i:s'),

            'created_at'  => date('Y-m-d H:i:s')

        ];


        $sql = "
            INSERT INTO productsuppliers
            (
                suppliers,
                product,
                updated_at,
                created_at
            )
            VALUES
            (
                :supplier_id,
                :product_id,
                :updated_at,
                :created_at
            )
        ";


        $stmt = $conn->prepare($sql);

        $stmt->execute($supplier_data);

    }



    $response = [

        'success' => true,

        'message' => "<strong>$product_name</strong> successfully updated."

    ]; 


}catch(Exception $e){

    $response = [

        'success' => false,

        'message' => $e->getMessage()

    ];

}


echo json_encode($response);