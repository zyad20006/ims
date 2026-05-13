<?php 
session_start(); 
if(!isset($_SESSION['user'])) header('location: login.php'); 
$user = $_SESSION['user']; 
$_SESSION['table']='users';
$_SESSION['redirect_to']='user-add.php';

$show_table='users';

$users=include('database/show.php'); 
?>

<html>
  <head>
    <title>Add Users - Inventory Management System</title>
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
                  <i class="fa fa-plus"></i> Insert user
                </h1>
                <div id="userAddFormContainer">
                  <form action="database/add.php" method="POST" class="appform">
                    <div class="appFormInContainer">
                      <label for="first_name">First Name</label>
                      <input
                        type="text"
                        id="first_name"
                        name="first_name"
                        class="appFormIn"
                      />
                    </div>
                    <div class="appFormInContainer">
                      <label for="Last_name">Last Name</label>
                      <input
                        type="text"
                        id="Last_name"
                        name="Last_name"
                        class="appFormIn"
                      />
                    </div>
                    <div class="appFormInContainer">
                      <label for="email">Email</label>
                      <input
                        type="email"
                        id="email"
                        name="email"
                        class="appFormIn"
                      />
                    </div>
                    <div class="appFormInContainer">
                      <label for="password">Password</label>
                      <input
                        type="password"
                        id="password"
                        name="password"
                        class="appFormIn"
                        required
                      />
                    </div>
                    <input type="hidden" name="table" value="users" />
                    <button type="submit" class="appBtn">
                      <i class="fa fa-plus"></i> add user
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
