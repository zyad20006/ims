<?php 
session_start(); 
if(!isset($_SESSION['user'])) header('location: login.php'); 
$show_table='supplier';
$supplier=include('database/show.php');

?>

<html>
  <head>
    <title>view Purchase Orders - Inventory Management System</title>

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
                  <i class="fa fa-list"></i> List of Purchase Orders
                </h1>
                <div class="section_content">
                    <div class="polistContainers">
                      <?php
                            

                            $stmt = $conn->prepare("
                            SELECT order_product.id,products.product_name ,order_product.quantity_ordered,
                            users.first_name, users.Last_name,supplier.supplier_name,
                            order_product.status,order_product.created_at,order_product.batch,order_product.quantity_received
                            FROM  order_product, supplier, products,users
                            WHERE 
                            order_product.supplier=supplier.id
                            AND 
                            order_product.product=products.id
                            AND 
                            order_product.created_by=users.ID 
                            ORDER BY
                            order_product.created_at DESC
                                 " );
                            
                            $stmt->execute();
                            $purchase_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
                            $data=[];
                            foreach($purchase_orders as $purchase_order)
                              {
                                $data[$purchase_order['batch']][] = $purchase_order;
                              }
                             
                      ?>

                      <?php
                      foreach($data as $batch_id => $batch_pos  ){

                      
                       ?>

  <div class="polist"  id="container-<?= $batch_id ?>" >
    <p>Batch # : <?= $batch_id ?></p>
    <table>
        <thead>
            <tr>
              <th>#</th>  
              <th>Product</th>  
              <th>Qty order</th>  
              <th>Qty Received </th>  
              <th>Supplier</th>  
              <th>Status</th>  
              <th>Ordered By</th>  
              <th>Created date</th>  
            </tr>
        </thead>
        <tbody>
          <?php
          
          foreach($batch_pos  as $index =>  $batch_po ){

          
          ?>



             <tr>
              <td><?= $index + 1  ?></td>  
              <td  class="po_product"  ><?= $batch_po['product_name']   ?></td>  
              <td  class="po_qty_ordered" ><?= $batch_po['quantity_ordered']  ?></td>  
<td class="po_qty_received">
    <input type="number" value="<?= $batch_po['quantity_received'] ?>"/>
</td>              <td  class="po_qty_supplier"  ><?= $batch_po['supplier_name']  ?></td>  
              <td class="po_qty_status"> <span class="po-badge   po-badge-<?= $batch_po['status'] ?>"    ><?= $batch_po['status']  ?></span></td>  
              <td><?= $batch_po['first_name'] .' '. $batch_po['Last_name']  ?></td>  
              <td><?= $batch_po['created_at']  ?>
<input type="hidden" class="po_qty_row_id" value="<?= $batch_po['id'] ?>">            
            </td>  
            </tr>
            
                        <?php }?>

        </tbody>
    </table>
    <div class="poOrderUpdateBtnContainer alignRight" > 
      <button class="appbtn updatePoBtn " data-id="<?= $batch_id?>" >Update</button>

    </div>
   
 

</div>
            <?php }?>
            
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php include('partials/app-scripts.php') ;  ?>

  
  <script>


function Script() {
  var vm=this;

  
    this.registerEvents = function () {
          document.addEventListener("click", function (e) {

            // ================= DELETE PRODUCT =================

            targetElment=e.target;
            classList=targetElment.classList;

            if (classList.contains('updatePoBtn')) {4
                e.preventDefault();
                batchNumber=targetElment.dataset.id;

                let batchNumberContainer   = 'container-' + batchNumber
                productList =document.querySelectorAll('#' + batchNumberContainer  + ' .po_product');
                qtyOrderedList =document.querySelectorAll('#' + batchNumberContainer  + ' .po_qty_ordered');
                qtyReceivedList =document.querySelectorAll('#' + batchNumberContainer + ' .po_qty_received input');
                supplierList =document.querySelectorAll('#' + batchNumberContainer  + ' .po_qty_supplier');
                statusList  =document.querySelectorAll('#' + batchNumberContainer + ' .po_qty_status');
                rowsIds  =document.querySelectorAll('#' + batchNumberContainer + ' .po_qty_row_id');
                console.log(productList.length);
console.log(qtyOrderedList.length);
console.log(qtyReceivedList.length);
console.log(supplierList.length);
console.log(statusList.length);
console.log(rowsIds.length);
                let rows = document.querySelectorAll('#' + batchNumberContainer + ' tbody tr');
let poListsArr = [];

rows.forEach(row => {
  poListsArr.push({
    name: row.querySelector('.po_product')?.innerText || '',
    qtyOrdered: row.querySelector('.po_qty_ordered')?.innerText || '',
    qtyReceived: row.querySelector('.po_qty_received input')?.value || '',
    supplier: row.querySelector('.po_qty_supplier')?.innerText || '',
    status: row.querySelector('.po_qty_status')?.innerText || '',
    id: row.querySelector('.po_qty_row_id')?.value || ''
  });
});
       
                 productList.forEach((product,key)=>{
                  poListsArr[key]['product']=product.innerText
                 
                 });
                 var poListHtml = '\
<table id="formTable_'+batchNumber+'" >\
    <thead>\
        <tr>\
            <th>Product</th>\
            <th>Qty order</th>\
            <th>Qty Received</th>\
            <th>Supplier</th>\
            <th>Status</th>\
        </tr>\
    </thead>\
    <tbody>';
                 poListsArr.forEach((poList)=>{
                  poListHtml += '\
<tr>\
<td class="po_product alignLeft">' + poList.name + '</td>\
<td class="po_qty_ordered">' + poList.qtyOrdered + '</td>\
<td class="po_qty_received"><input type="number" value="' + poList.qtyReceived + '"/>\
</td>\
<td class="po_qty_supplier">' + poList.supplier + '</td>\
<td>\
<select class="po_qty_status" >\
<option value="pending" ' + (poList.status == 'pending' ? 'selected' : '') + '>pending</option>\
<option value="complete" ' + (poList.status == 'complete' ? 'selected' : '') + '>complete</option>\
<option value="incomplete" ' + (poList.status == 'incomplete' ? 'selected' : '') + '>incomplete</option>\
</select>\
<input type="hidden" class="po_qty_row_id" value="'+poList.id+'">\
</td>\
</tr>\
';



                 });

       poListHtml+='</tbody></table>';

                pName =targetElment.dataset.name;
                BootstrapDialog.confirm({

                    type: BootstrapDialog.TYPE_PRIMARY,

                    title: "Update Purchase Order : Batch # <strong>"+batchNumber+'</strong>',

                    message:poListHtml,

                    callback: function (toAdd) {
                    
                        if (toAdd) {
  
                formTableContainer = 'formTable_' + batchNumber;
                let batchNumberContainer   = 'container-' + batchNumber
qtyReceivedList = document.querySelectorAll('#' + formTableContainer + ' .po_qty_received input');
                statusList  =document.querySelectorAll('#' +formTableContainer + ' .po_qty_status');
                rowsIds  =document.querySelectorAll('#' + formTableContainer + ' .po_qty_row_id');
qtyOrdered      = document.querySelectorAll('#' + formTableContainer + ' .po_qty_ordered');
                 poListsArrForm=[];
                 for (let i = 0; i < qtyReceivedList.length; i++) {
                  poListsArrForm.push({
  qtyReceived: qtyReceivedList[i].value,        // input.value ✅
        status:      statusList[i].value,
        id:          rowsIds[i].value,
        qtyOrdered:  qtyOrdered[i].innerText                  });  
                  
                 }
                 

                            $.ajax({

                                method: "POST",

                                url: "database/update-order.php",

                                data: {
                                  payload:poListsArrForm
                                },

                                dataType: "json",

                                success: function (data) {

                                    let message =  data.message;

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

                               

                            });

                        }

                    }

                });

            }

      



        });

    },
      this.initialize = function () {
        this.registerEvents();
    }
}
var script = new Script();
script.initialize();



</script>
  </body>
</html>
