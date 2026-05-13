<?php 
session_start(); 
if(!isset($_SESSION['user'])) header('location: login.php'); 
$_SESSION['table']='supplier';
$_SESSION['redirect_to']='supplier-add.php';

$user = $_SESSION['user']; 
?>

<html>
  <head>
    <title>Add Supplier - Inventory Management System</title>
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
                  <i class="fa fa-plus"></i> Create Supplier
                </h1>
                <div id="userAddFormContainer">
                  <form action="database/add.php" method="POST" class="appform" enctype="multipart/form-data">
                    <div class="appFormInContainer">
                      <label for="supplier_name">Supplier Name</label>
                      <input
                        type="text"
                        id="supplier_name"
                        name="supplier_name"
                        class="appFormIn"
                        placeholder="Enter product name...."
                      />
                    </div>
                    <div class="appFormInContainer">
                      <label for="supplier_location">location</label>
                      <input type="text"  id="supplier_location"
                        name="supplier_location"
                        class="appFormIn"
                        placeholder="Enter supplier location...."
                        ></input>
                    </div>
                    <div class="appFormInContainer">
                      <label for="email ">Email</label>
<input type="email"  id=" email" name=" email" class="appFormIn" placeholder="Enter supplier email...."
                        ></input>
                    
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
