<?php 
session_start(); 

if(!isset($_SESSION['user'])) {
    header('location: login.php');
    exit;
}

$show_table = 'products';
$products = include('database/show.php');
$products = json_encode($products);
?>

<html>
<head>
    <title>Order Product - Inventory Management System</title>

    <?php include('partials/app-header.php'); ?>

</head>

<body>

<div id="dashboardMainContainer">

    <?php include("partials/app-sidebar.php"); ?>

    <div class="dashboard_content_container" id="dashboard_content_container">

        <?php include("partials/app-topnav.php"); ?>

        <div class="dashboard_content">

            <div class="dashboard_content_main">

                <div class="row">

                    <div class="column column-12">

                        <h1 class="section_header">
                            <i class="fa fa-plus"></i> Order Product
                        </h1>
                        <form action="database/save-order.php  " method="POST">
                               <div class="alignRight">
                            <button type="button" class="orderBtn orderProductBtn" id="orderProductBtn">
                                Add Order Product
                            </button>
                        </div>

                        <!-- Product List -->
                        <div id="orderProductLists">
                            <p>No Product select</p>
                        </div>
                        <!-- Submit -->
                        <div class="alignRight submitBtnContainer">

                            <button type="Submit" class="orderBtn submitOrderProductBtn btn">
                                Submit Order
                            </button>

                        </div>
                        </form>


                     

                    </div>
               <?php if(isset($_SESSION['response'])) {  

    $response_message = $_SESSION['response']['message'];
    $is_success = $_SESSION['response']['success'];

?>
<div class="responseMessage">
    <p class="<?= $is_success ? 'responseMessage_success' : 'responseMessage_error' ?>">
        <?= $response_message ?>
    </p>
</div>
<?php unset($_SESSION['response']); } ?>
                </div>

            </div>

        </div>

    </div>

</div>

<?php include('partials/app-scripts.php'); ?>

<script>

    var products = <?= $products ?>;
    var counter=0;

    function script(){
        var vm=this;



        let productOptions = '\
        <div class="productSelectContainer">\
            <label for="product_name">\
                <b>PRODUCT NAME</b>\
            </label>\
            <select \
                name="products[]" \
                id="product_name" \
                class="productNameSelect">\
                <option value="">Select product</option>\
                INSERTPRODUCTHERE\
            </select>\
            <div>\
            <button class="btn removeOrderBtn"> Remove</button>\
            </div>\
        </div>';
       
        this.initialize = function(){
            this.registerEvent();
            this.renderProductOption();
        };

        this.renderProductOption = function(){


            let optionHtml = '';

            products.forEach((product) => {

                optionHtml += 
                '<option value="' + product.id + '">' 
                + product.product_name + 
                '</option>';

            });

            productOptions = productOptions.replace('INSERTPRODUCTHERE', optionHtml );


        };

        this.registerEvent = function(){

            document.addEventListener("click", function(e){

                let targetElement = e.target;
                let classList = targetElement.classList;

               if(targetElement.id === 'orderProductBtn'){

    let orderProductListsContainer = document.getElementById('orderProductLists');
orderProductLists.innerHTML+='';
    orderProductListsContainer.innerHTML += '\
        <div class="orderProductRow">\
            '+ productOptions +'\
            <div class="supplierRows" id="supplierRows_'+counter+'" data-counter="'+counter+'" >\
            </div>\
        </div>';
        counter++;

}
//if remove
if(targetElement.classList.contains('removeOrderBtn')){
    let orderRow=targetElement.closest('div.orderProductRow');
    orderRow.remove();


}



            });
            document.addEventListener("change", function(e){

                let targetElement = e.target;
                let classList = targetElement.classList;
//ADD suppliers row on product option
if(classList.contains('productNameSelect')){
    let pid=targetElement .value;
    let counterId=targetElement.closest('div.orderProductRow').querySelector('.supplierRows').dataset.counter;

  if(pid){
    $.get(
        'database/get-product-supplier.php',{ id: pid },function(suppliers){
  vm.renderSupplierRow(suppliers,counterId);


        },
        'json' );
}


}});

        },
        this.renderSupplierRow=function(suppliers,counterId){
             let supplierRows='';
             suppliers.forEach((supplier)=>{
        supplierRows+= ' \
                                    <div class="orderProductRow">\
                                        <p class="suppplierName">\
                                           <strong>supplier</strong>: '+supplier.supplier_name+'\
                                        </p>\
                                        <div class="quantityContainer">\
                                            <label for="quantity">\
                                                Quantity:\
                                            </label>\
                                            <input  type="number" id="quantity" name="quantity['+counterId+']['+supplier.id+']" class="appFormIn" placeholder="Enter quantity...." />\
                                        </div>\
                                    </div>'
             });

//append to  container
let supplierRowCounter=document.getElementById('supplierRows_'+counterId);
supplierRowCounter.innerHTML=supplierRows;

      

        }


    }

    (new script()).initialize();

</script>

</body>
</html>