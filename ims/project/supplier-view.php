<?php 
session_start(); 
if(!isset($_SESSION['user'])) header('location: login.php'); 
$show_table='supplier';
$supplier=include('database/show.php');

?>

<html>
  <head>
    <title>view Suppliers - Inventory Management System</title>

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
                  <i class="fa fa-list"></i> List of supplier
                </h1>
                <div class="section_content">


                  <div class="users">
                    <p>
                      <?= count($supplier)?>
                      supplier
                    </p>
                    <table>
                      <thead>
                        <tr>
                          <th>#</th>                     
                           <th>Supplier Name</th>
                           <th>Supplier Location</th>
                          <th>Contact Details</th>
                          <th>Products</th>
                          <th>created by</th>
                          <th>Created At</th>
                          <th>Updated At</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php foreach($supplier as $index => $supplier){ ?>
                        <tr>
                          <td><?= $index+1 ?></td>
                          <td >
                            <?= $supplier['supplier_name']; ?>
                             </td>
                          <td ><?= $supplier['supplier_location'] ?></td>
                          <td ><?= $supplier['email'] ?></td>
                          <td >
                            <?php
                          $product_list="not set";




                           $sid =$supplier['id'];

                            $stmt = $conn->prepare("SELECT product_name FROM products,productsuppliers WHERE productsuppliers.suppliers=$sid 
                            AND productsuppliers.product=products.id" );
                            
                            $stmt->execute();
                            $row = $stmt->fetchAll(PDO::FETCH_ASSOC);
                            if($row){
                            $product_arr=array_column($row,'product_name');
                            $product_list='<li>' . implode(  "</li><li>",$product_arr);
                            }

                            echo $product_list;
                       


                          ?>

                          </td>
                          <td >
                            <?php
                            $uid =$supplier['created_by'];
                            $stmt = $conn->prepare("SELECT * FROM users WHERE id=$uid");
                            $stmt->execute();
                            $row = $stmt->fetch(PDO::FETCH_ASSOC);
                            $created_by_name= $row['first_name'].' '. $row["Last_name"];
                            echo $created_by_name;
                            ?>
                          </td>
                          
                          <td>
                            <?= date('M d,Y @ h:i:s A', strtotime($supplier['created_at'])) ?>
                          </td>
                          <td>
                            <?= date('M d,Y @ h:i:s A', strtotime($supplier['updated_at'])) ?>
                          </td>
                          <td>
                            <a
                              href="#"
                              class="updateSupplier Ebtn"
                              data-sid="<?= $supplier['id'] ?>"
                            >
                              <i class="fa fa-pencil"></i> Edit
                            </a>
                            <a
                              href="#"
                              class="deleteSupplier Dbtn"
                              data-sid="<?= $supplier['id'] ?>"
                              data-name="<?= $supplier['supplier_name'] ?>"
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

            
                          $show_table='products';

                        $products=include('database/show.php');
                        $products_arr=[];


foreach($products as $product){
    $products_arr[$product['id']] = $product['product_name'];
}
                              $products_arr=json_encode($products_arr);

                       
                        
                       
    
    
    
    ?>

  
  <script>

var productsList = <?= $products_arr ?>;

function Script() {
  var vm=this;

    this.initialize = function () {
        this.registerEvents();
    };

    this.registerEvents = function () {

        document.addEventListener("click", function (e) {

            // ================= DELETE PRODUCT =================
            let deleteEl = e.target.closest(".deleteSupplier");

            if (deleteEl) {

                e.preventDefault();

                let sId   = deleteEl.dataset.sid;
                let supplierName = deleteEl.dataset.name;

                BootstrapDialog.confirm({

                    type: BootstrapDialog.TYPE_DANGER,

                    title: "Delete ٍSupplier",

                    message:
                        "Are you sure you want to delete <strong>" +
                        supplierName +
                        "</strong> ?",

                    callback: function (isDelete) {

                        if (isDelete) {

                            $.ajax({

                                method: "POST",

                                url: "database/delete.php",

                                data: {
                                    id: sId,
                                    table: "supplier"
                                },

                                dataType: "json",

                                success: function (data) {

                                    let message = data.success
                                        ? supplierName + " successfully deleted"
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
            let updateEl = e.target.closest(".updateSupplier");

            if(updateEl){
              e.preventDefault();
                sId  = updateEl.dataset.sid;  

                 vm.showEditeDialog(sId);
              
              }



        });

   document.addEventListener('submit',function(e){
e.preventDefault();
          targetElement=e.target; 
          if(targetElement.id==='editSupplierForm'){
            vm.saveUpdatedData(targetElement);
            

         
        }



   });
   
},
this.saveUpdatedData=function (form){

          $.ajax({
          method: "POST",
        data:{
    supplier_name: document.getElementById('supplier_name').value,
    supplier_location: document.getElementById('supplier_location').value,
    email: document.getElementById('email').value,
    products: [].concat($('#products').val() || []),
    sid: document.getElementById('sid').value
},
          url: "database/update-supplier.php",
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


        $('#editSupplierForm').on('submit',function(e){
e.preventDefault();        });




      
    this.showEditeDialog=function(id){
      $.get('database/get-supplier.php',{id: id},function( supplierDetails){

let curProducts = supplierDetails['products'];
      let productOptions='';
for(const[pId,pName] of Object.entries(productsList)){
  selected= curProducts.indexOf(pId) > -1 ? 'selected' :''
productOptions+="<option  "+selected+" value='"+ pId+"'>"+pName+"</option>";
}

      BootstrapDialog.confirm({
    title: "Update <strong> " + supplierDetails.supplier_name +'</strong>'    ,
   message: `<form action='database/add.php' method='POST' enctype='multipart/form-data' id='editSupplierForm'>
    <div class='appFormInputContainer'>
        <label for='supplier_name'>Supplier Name</label>
        <input type='text' class='appFormInput' id='supplier_name' value='${supplierDetails.supplier_name}' placeholder='Enter supplier name...' name='supplier_name' />
    </div>

    <div class='appFormInputContainer'>
        <label for='supplier_location'>Location</label>
        <input type='text' class='appFormInput' value='${supplierDetails.supplier_location}' placeholder='Enter product supplier location...' id='supplier_location' name='supplier_location'>
    </div>

    <div class='appFormInputContainer'>
        <label for='email'>Email</label>
        <input type='text' class='appFormInput' value='${supplierDetails.email}' placeholder='Enter supplier email...' id='email' name='email'>
    </div>

    <div class='appFormInputContainer'>
        <label for='products'>Products</label>
        <select name='products[]' id='products' multiple=''>
            <option value=''>Select products</option>
            ${productOptions}
        </select>
    </div>

    <input type='hidden' name='sid' id="sid" value='${supplierDetails.id}' />
    <input type='submit'  value='submit' id="editSupplierSubmitBtn"  class="hidden"/>
</form>`
   ,
    callback: function (isUpdate) {
      if (isUpdate) {
        document.getElementById('editSupplierSubmitBtn').click();
}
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
