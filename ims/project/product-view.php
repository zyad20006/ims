<?php 
session_start(); 
if(!isset($_SESSION['user'])) header('location: login.php'); 
$show_table='products';

$products=include('database/show.php');

?>

<html>
  <head>
    <title>view Products - Inventory Management System</title>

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
                  <i class="fa fa-list"></i> List of Products
                </h1>
                <div class="section_content">
                  <div class="users">
                    <p>
                      <?= count($users)?>
                      Products
                    </p>
                    <table>
                      <thead>
                        <tr>
                          <th>#</th>                     
                           <th>Images</th>
                           <th>Product name</th>
                          <th>Description</th>
                          <th>Suppliers</th>
                          <th>created by</th>
                          <th>Created At</th>
                          <th>Updated At</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php foreach($products as $index => $product){ ?>
                        <tr>
                          <td><?= $index+1 ?></td>
                          <td class="firstName"> <img src="uploads/products/<?= $product['img']?>" alt="" class="productImages"></td>
                          <td class="lastName"><?= $product['product_name'] ?></td>
                          <td class="email"><?= $product['description'] ?></td>
                          <td class="email"><?php
                          $supplier_list="not set";




                           $pid =$product['id'];

                            $stmt = $conn->prepare("SELECT supplier_name FROM supplier,productsuppliers WHERE productsuppliers.product=$pid 
                            AND productsuppliers.suppliers=supplier.id" );
                            
                            $stmt->execute();
                            $row = $stmt->fetchAll(PDO::FETCH_ASSOC);
                            if($row){
                            $supplier_arr=array_column($row,'supplier_name');
                            $supplier_list='<li>' . implode(  "</li><li>",$supplier_arr);
                            }

                            echo $supplier_list;
                       


                          ?></td>
                          <td class="email">
                            <?php
                            $uid =$product['created_by'];
                            $stmt = $conn->prepare("SELECT * FROM users WHERE id=$uid");
                            $stmt->execute();
                            $row = $stmt->fetch(PDO::FETCH_ASSOC);
                            $created_by_name= $row['first_name'].' '. $row["Last_name"];
                            echo $created_by_name;
                            ?>
                          </td>
                          
                          <td>
                            <?= date('M d,Y @ h:i:s A', strtotime($product['created_at'])) ?>
                          </td>
                          <td>
                            <?= date('M d,Y @ h:i:s A', strtotime($product['updated_at'])) ?>
                          </td>
                          <td>
                            <a
                              href="#"
                              class="updateProduct Ebtn"
                              data-pid="<?= $product['id'] ?>"
                            >
                              <i class="fa fa-pencil"></i> Edit
                            </a>
                            <a
                            
                              href="#"
                              class="deleteProduct Dbtn"
                              data-pid="<?= $product['id'] ?>"
                              data-name="<?= $product['product_name'] ?>"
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
    <?php include('partials/app-scripts.php') ;  

            
                          $show_table='supplier';

                        $suppliers=include('database/show.php');
                        $suppliers_arr=[];


                        foreach($suppliers as $supplier){
                          $suppliers_arr[$supplier['id']] =$supplier['supplier_name'];
                              }
                              $suppliers_arr=json_encode($suppliers_arr);

                       
                        
                       
    
    
    
    ?>

  
  <script>

var suppliersList = <?= $suppliers_arr ?>;

function Script() {
  var vm=this;

    this.initialize = function () {
        this.registerEvents();
    };

    this.registerEvents = function () {

        document.addEventListener("click", function (e) {

            // ================= DELETE PRODUCT =================
            let deleteEl = e.target.closest(".deleteProduct");

            if (deleteEl) {

                e.preventDefault();

                let pId   = deleteEl.dataset.pid;
                let pName = deleteEl.dataset.name;

                BootstrapDialog.confirm({

                    type: BootstrapDialog.TYPE_DANGER,

                    title: "Delete Product",

                    message:
                        "Are you sure you want to delete <strong>" +
                        pName +
                        "</strong> ?",

                    callback: function (isDelete) {

                        if (isDelete) {

                            $.ajax({

                                method: "POST",

                                url: "database/delete.php",

                                data: {
                                    id: pId,
                                    table: "products"
                                },

                                dataType: "json",

                                success: function (data) {

                                    let message = data.success
                                        ? pName + " successfully deleted"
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

                                error: function (xhr, status, error) {

                                    BootstrapDialog.alert({

                                        type: BootstrapDialog.TYPE_DANGER,

                                        title: "Error",

                                        message:
                                            "Something went wrong: " + error

                                    });

                                }

                            });

                        }

                    }

                });

            }
            let updateEl = e.target.closest(".updateProduct");

            if(updateEl){
              e.preventDefault();
                pId  = updateEl.dataset.pid;  

                 vm.showEditeDialog(pId);
              
              }



        });

   document.addEventListener('submit',function(e){
e.preventDefault();
          targetElement=e.target; 
          if(targetElement.id==='editProductForm'){
            vm.saveUpdatedData(targetElement);
            

         
        }



   });
   
},
this.saveUpdatedData=function (form){


 


          $.ajax({
          method: "POST",
          data: new FormData(form),
          url: "database/update-product.php",
          processData:false,
          contentType:false,
          dataType:'json',
       success: function (data) {
        BootstrapDialog.alert({
          type:data.success ? BootstrapDialog.TYPE_SUCCESS : BootstrapDialog.TYPE_DANGER,
          message:data.message,
          callback:function(){
            if(data.success) location.reload();
          }
        })





},
        });
},

        //   document.addEventListener('submit',function(e){
        //     targetElement=e.target; 
        //     alert(targetElement.id);
        //     e.preventDefault();
        // });


        $('#editProductForm').on('submit',function(e){
e.preventDefault();        });




      
    this.showEditeDialog=function(id){
      $.get('database/get-product.php',{id: id},function( productDetails){

      let curSuppliers=productDetails['supplier'];
      let supplierOption='';
for(const[supId,supName] of Object.entries(suppliersList)){
  selected= curSuppliers.indexOf(supId) > -1 ? 'selected' :''
supplierOption+="<option  "+selected+" value='"+ supId+"'>"+supName+"</option>";
}

console.log(supplierOption)
      BootstrapDialog.confirm({
    title: "Update <strong> " + productDetails.product_name +'</strong>'    ,
    message: '<form action="database/add.php" method="POST" enctype="multipart/form-data" id="editProductForm" > \
    <div class="appFormInContainer">\
    <label for="product_name"> product Name </label>\
    <input type="text" class="form-control" id="product_name" name="product_name" value="'+productDetails.product_name +'" placeholder="Enter product name.... " /> \
                        <div class="appFormInContainer">\
                      <label for="description">Suppliers</label>\
                      <select name="suppliers[]" id="suppliersSelect" class="appFormIn">\
                        <option >selet supplier</option>\
                       '+ supplierOption+'\
                      </select>\
                    </div>\
<div>\
    <div class="appFormInContainer">\
    <label for="product_name"> description</label>\
   <textarea\
    class="appFormIn productTextAreaInput"\
    id="description"\
    name="description"\
    placeholder="Enter product description...."\
>' + productDetails.description + '</textarea> <div>\
    <div class="appFormInContainer">\
    <label for="product_name"> product  Image</label>\
    <input type= "file" name ="img" /> \
    <div>\
    <input type="hidden" name="pid" value="'+productDetails.id+'"/>\
    <input type="submit" value="submit" id="editProductSubmitBtn" class="hidden" />\
     </form> \
    ',
    callback: function (isUpdate) {
      if (isUpdate) {
        document.getElementById('editProductSubmitBtn').click();}
    },
  });
   
 
      },'json')








}

}

var script = new Script();
script.initialize();
</script>
  </body>
</html>
