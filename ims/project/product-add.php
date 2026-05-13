<?php 
session_start(); 
if(!isset($_SESSION['user'])) header('location: login.php'); 
$_SESSION['table']='products';
$_SESSION['redirect_to']='product-add.php';

$user = $_SESSION['user']; 
?>

<html>
  <head>
    <title>Add Product - Inventory Management System</title>
    <?php include('partials/app-header.php') ;   ?>
  </head>
  <body>
    <div id="dashboardMainContainer">
      <?php include("partials/app-sidebar.php") ?>
      <div class="dashboard_content_container" id="dashboard_content_container">
        <?php include("partials/app-topnav.php") ?>
        <div class="dashboard_content">
          <div class="dashboard_content_main">
            <div class="row">
              <div class="column column-5">
                <h1 class="section_header">
                  <i class="fa fa-plus"></i> Create Product
                </h1>
                <div id="userAddFormContainer">
                  <form action="database/add.php" method="POST" class="appform" enctype="multipart/form-data">
                    <div class="appFormInContainer">
                      <label for="product_name">Product Name</label>
                      <input
                        type="text"
                        id="product_name"
                        name="product_name" 
                        class="appFormIn"
                        placeholder="Enter product name...."
                      />
                    </div>
                    <div class="appFormInContainer">
                      <label for="description">Description</label>
                      <textarea  id="description"
                        name="description"
                        class="appFormIn productTextAreaInput"
                        placeholder="Enter product description...."
                        ></textarea>
                    </div>
                    <div class="appFormInContainer">
                      <label for="description">Suppliers</label>
                      <select name="suppliers[]" id="suppliersSelect" class="appFormIn">
                        <option value="">selet supplier</option>
                        <?php
                        
                          $show_table='supplier';

                        $suppliers=include('database/show.php');
                        foreach($suppliers as $supplier){
                          echo "<option value='" . $supplier['id'] . "'>".$supplier['supplier_name'] . "  </option>";
                        }

                        
                        
                        ?>

                        
                      </select>
                    
                    </div>

   <div class="appFormInContainer">
                      <label for="product_name">product Image</label>
                      <input type="file" name="img"/>
                    </div>
                      <button type="submit" class="appBtn">
                      <i class="fa fa-plus"></i> create Product
                    </button>
                  </form>
                  <?php if(isset($_SESSION['response'])) { $response_message =
                  $_SESSION['response']['message']; $is_success =
                  $_SESSION['response']['success']; ?>
                  <div class="responseMessage">
                    <p
                      class="<?= $is_success ? 'responseMessage_success' : 'responseMessage_error' ?>"
                    >
                      <?= $response_message ?>
                    </p>
                  </div>
                  <?php unset($_SESSION['response']); } ?>
                </div>
              </div>

              
            </div>
          </div>
        </div>
      </div>
    </div>

   
    <?php include('partials/app-scripts.php') ;   ?>

 
  </body>
</html>
