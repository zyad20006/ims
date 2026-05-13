  <?php
  
  $user = $_SESSION['user'];
  
  
  ?>
  
  
  
  <div class="dashboard_sidebar" id="dashboard_sidebar">
    <h3 class="dashboard_logo" id="dashboard_logo">IMS</h3>

    <div class="dashboard_sidebar_user">
        <img src="image/images1.jpeg" alt="User image." id="userImage" />
        <span><?= $user['first_name'] . ' ' . $user['Last_name'] ?></span>
    </div>

    <div class="dashboard_sidebar_menus">
        <ul class="dashboard_menu_lists">
            <!-- class="menuActive" -->
            <li class="liMainMenu">
                <a href="./dashboard.php">
                    <i class="fa fa-dashboard"></i>
                    <span class="menuText">Dashboard</span>
                </a>
            </li>

        

            <li class="liMainMenu">
                
                 <a href="javascript:void(0);" class="showHideSubMenu">
                    <i class="fa-solid fa-tag  showHideSubMenu"    ></i>
                    <span class="menuText showHideSubMenu" >Product </span>
                    <i class="fa fa-angle-left mainMenuIconArrow  showHideSubMenu"  ></i>
                </a>
                <ul class="subMenus" id="user">
                    <li>
                        <a href="./product-view.php"  class="subMenuLink"> <i class="fa fa-o"></i> View Product</a>

                    </li>
                    <li>
                        <a href="./product-add.php" class="subMenuLink"><i class="fa fa-o"></i> Add Product</a>

                    </li>
            

                </ul>
            </li>

            <li class="liMainMenu">
                <a href="./users-add.php">
                </a>
                 <a href="javascript:void(0);" class="showHideSubMenu">
                    <i class="fa-solid fa-car  showHideSubMenu"    ></i>
                    <span class="menuText showHideSubMenu" >Supplier </span>
                    <i class="fa fa-angle-left mainMenuIconArrow  showHideSubMenu"  ></i>
                </a>
                <ul class="subMenus" id="user">
                    <li>
                        <a href="./supplier-view.php"  class="subMenuLink"> <i class="fa fa-o"></i> View supplier</a>

                    </li>
                    <li>
                        <a href="./supplier-add.php" class="subMenuLink"><i class="fa fa-o"></i> Add supplier</a>

                    </li>

                </ul>
            </li>
            <li class="liMainMenu">
                <a href="./users-add.php">
                </a>
                 <a href="javascript:void(0);" class="showHideSubMenu">
                    <i class="fa-solid fa-shopping-cart showHideSubMenu"    ></i>
                    <span class="menuText showHideSubMenu" >purchase Order </span>
                    <i class="fa fa-angle-left mainMenuIconArrow  showHideSubMenu"  ></i>
                </a>
                <ul class="subMenus" id="user">
                    <li>
                        <a href="./product-order.php"  class="subMenuLink"> <i class="fa fa-o"></i> Create Order</a>

                    </li>
                    <li>
                        <a href="./view-order.php" class="subMenuLink"><i class="fa fa-o"></i> view Orders</a>

        

                </ul>
            </li>

            <li class="liMainMenu showHideSubMenu" >
                <a href="javascript:void(0);" class="showHideSubMenu">
                    <i class="fa fa-user-plus  showHideSubMenu"    ></i>
                    <span class="menuText showHideSubMenu" >User </span>
                    <i class="fa fa-angle-left mainMenuIconArrow  showHideSubMenu"  ></i>
                </a>
                <ul class="subMenus" id="user">
                    <li>
                        <a href="./user-view.php"  class="subMenuLink"> <i class="fa fa-o"></i> View Users</a>

                    </li>
                    <li>
                        <a href="./user-add.php" class="subMenuLink"><i class="fa fa-o"></i> Add Users</a>

                    </li>

                </ul>
            </li>
        </ul>
    </div>
</div>