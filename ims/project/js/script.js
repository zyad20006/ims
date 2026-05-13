var sideBarIsOpen = true;

toggleBtn.addEventListener("click", (event) => {
  event.preventDefault(); // Prevents the link from reloading the page

  if (sideBarIsOpen) {
    // Collapse Sidebar
    dashboard_sidebar.style.width = "10%";
    dashboard_content_container.style.width = "90%";
    dashboard_logo.style.fontSize = "60px";
    userImage.style.width = "60px";

    // Hide menu text labels
    let menuIcons = document.getElementsByClassName("menuText");
    for (var i = 0; i < menuIcons.length; i++) {
      menuIcons[i].style.display = "none";
    }

    document.getElementsByClassName("dashboard_menu_lists")[0].style.textAlign =
      "center";
    sideBarIsOpen = false;
  } else {
    // Expand Sidebar back to default
    dashboard_sidebar.style.width = "20%";
    dashboard_content_container.style.width = "80%";
    dashboard_logo.style.fontSize = "80px";
    userImage.style.width = "80px";

    let menuIcons = document.getElementsByClassName("menuText");
    for (var i = 0; i < menuIcons.length; i++) {
      menuIcons[i].style.display = "inline-block";
    }

    document.getElementsByClassName("dashboard_menu_lists")[0].style.textAlign =
      "left";
    sideBarIsOpen = true;
  }
});

//show hide function;
document.addEventListener("click", function (e) {
  clickedE1 = e.target;
  if (clickedE1.classList.contains("showHideSubMenu")) {
    let subMenu = clickedE1.closest("li").querySelector(".subMenus");
    let mainMenuIcon = clickedE1
      .closest("li")
      .querySelector(".mainMenuIconArrow ");

    // close open submunus

    let subMenus = document.querySelectorAll(".subMenus");
    subMenus.forEach((sub) => {
      if (subMenu != sub) {
        sub.style.display = "none";
      }
    });


showHideSubMenu(subMenu,mainMenuIcon);





   
  }
});
function showHideSubMenu(subMenu,mainMenuIcon){
   if (subMenu != null) {
      if (subMenu.style.display === "none") {
        subMenu.style.display = "block";
        mainMenuIcon.classList.remove("fa-angle-left");
        mainMenuIcon.classList.add("fa-angle-down");
      } else {
        subMenu.style.display = "none";
        mainMenuIcon.classList.add("fa-angle-left");
        mainMenuIcon.classList.remove("fa-angle-down");
      }
    }
}





let pathArray = window.location.pathname.split("/");
let curFile = pathArray[pathArray.length - 1];
let curNav = document.querySelector('a[href="./' + curFile + '"]');
curNav.classList.add('subMenuActive')
let mainNav = curNav.closest(".liMainMenu");
mainNav.style.background = "#f685a1";
let subMenu=curNav.closest('subMenus');
let mainMenuIcon=mainNav.querySelector('.mainMenuIconArrow')
showHideSubMenu(subMenu,mainMenuIcon);

