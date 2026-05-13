<?php 
session_start(); 
if(!isset($_SESSION['user'])) header('location: login.php'); 
$user = $_SESSION['user']; 
$_SESSION['table']='users';
$show_table='users';

$users=include('database/show.php'); 
?>

<html>
  <head>
    <title>view user - Inventory Management System</title>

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
             

              <div class="column column-7">
                <h1 class="section_header">
                  <i class="fa fa-list"></i> List of user
                </h1>
                <div class="section_content">
                  <div class="users">
                    <p>
                      <?= count($users)?>
                      Users
                    </p>
                    <table>
                      <thead>
                        <tr>
                          <th>#</th>
                          <th>First name</th>
                          <th>Last name</th>
                          <th>Email</th>
                          <th>Created At</th>
                          <th>Updated At</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php foreach($users as $index => $user){ ?>
                        <tr>
                          <td><?= $index+1 ?></td>
                          <td class="firstName"><?= $user['first_name'] ?></td>
                          <td class="lastName"><?= $user['Last_name'] ?></td>
                          <td class="email"><?= $user['email'] ?></td>
                          <td>
                            <?= date('M d,Y @ h:i:s A', strtotime($user['created_at'])) ?>
                          </td>
                          <td>
                            <?= date('M d,Y @ h:i:s A', strtotime($user['update_at'])) ?>
                          </td>
                          <td>
                            <a
                              href="#"
                              class="upateUser Ebtn"
                              data-userid="<?= $user['ID'] ?>"
                            >
                              <i class="fa fa-pencil"></i> Edit
                            </a>
                            <a
                              href="#"
                              class="deleteUser Dbtn"
                              data-userid="<?= $user['ID'] ?>"
                              data-fname="<?= $user['first_name'] ?>"
                              data-lname="<?= $user['Last_name']?>"
                            >
                              <i class="fa fa-trash"></i> Delete
                            </a>
                          </td>
                        </tr>
                        <?php } ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php include('partials/app-scripts.php') ;   ?>

  
    <script>
      function script() {
        ((this.initialize = function () {
          this.registerEvents();
        }),
          (this.registerEvents = function () {
            document.addEventListener("click", function (e) {
            // ===== DELETE USER =====
document.addEventListener("click", function (e) {
    let deleteEl = e.target.closest(".deleteUser");
    if (!deleteEl) return; 
    e.preventDefault();

    let userId = deleteEl.dataset.userid;
    let fname  = deleteEl.dataset.fname;
    let lname  = deleteEl.dataset.lname;
    let fullname = fname + " " + lname;

    BootstrapDialog.confirm({
        type: BootstrapDialog.TYPE_DANGER,
        title: "Delete User",
        message: "Are you sure you want to delete " + fullname + "?",
        callback: function(isDelete) {
            if (!isDelete) return;     
            $.ajax({
                method: "POST",
                url: "database/delete.php",
                data: { 
                id: userId,
               table: "users"  ,
                 },
                dataType: "json",
                success: function(data) {
                  

                                    let message = data.success ? fullname + " successfully deleted"
                                        : data.message;

                                    BootstrapDialog.alert({

                                        type: data.success
                                            ? BootstrapDialog.TYPE_SUCCESS
                                            : BootstrapDialog.TYPE_DANGER,

                                        title: data.success
                                            ? "Success"
                                            : "Error",

                                        message: message,

                                        callback: function () {

                                            if (data.success) {
                                                location.reload();
                                            }

                                        }

                                    });

                                
                
                },
                error: function(xhr, status, error) {
                    BootstrapDialog.alert({
                        type: BootstrapDialog.TYPE_DANGER,
                        title: "Error",
                        message: "Something went wrong: " + error
                    });
                }
            });
        }
    });
});
              // ===== UPDATE =====
   let updateEl = e.target.closest(".upateUser");
if (updateEl) {
  e.preventDefault();

  let userId = updateEl.dataset.userid; 

  firstName = updateEl.closest("tr").querySelector("td.firstName").innerHTML;
  lastName  = updateEl.closest("tr").querySelector("td.lastName").innerHTML;
  email     = updateEl.closest("tr").querySelector("td.email").innerHTML;

  BootstrapDialog.confirm({
    title: "Update " + firstName + " " + lastName,
    message: `
      <form>
        <div class="form-group">
          <label>First name:</label>
          <input type="text" class="form-control" id="firstName" value="${firstName}">
        </div>

        <div class="form-group">
          <label>Last Name:</label>
          <input type="text" class="form-control" id="lastName" value="${lastName}">
        </div>

        <div class="form-group">
          <label>Email:</label>
          <input type="email" class="form-control" id="emailUpdate" value="${email}">

        </div>
      </form>
    `,
    callback: function (isUpdate) {
      if (isUpdate) {
        $.ajax({
          method: "POST",
          data: {
            userId: userId, 
            f_name: document.getElementById("firstName").value,
            l_name: document.getElementById("lastName").value,
            email: document.getElementById("emailUpdate").value,
          },
          url: "database/update-user.php",
          dataType: "json",
       success: function (data) {
    if (data.success) {
        BootstrapDialog.alert({
            type: BootstrapDialog.TYPE_SUCCESS,
            message: data.message, 
            callback: function() {
                location.reload();
            }
        });
    } else {
        BootstrapDialog.alert({
            type: BootstrapDialog.TYPE_DANGER, 
            message: data.message 
        });
    }
},
        });
      }
    },
  });
}
            });
          }));
      }

      let Script = new script();
      Script.initialize();
    </script>
  </body>
</html>
