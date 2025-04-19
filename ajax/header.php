<?php 
    require_once("config/functions.php"); 
    session_start();

    $SessionUserId = $_SESSION['security_id'];
    $SessionRoleId = $_SESSION['role_id'];
    $SessionOrgId = $_SESSION['org_id'];
    
    if($SessionUserId != "") {

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <title>Health360</title>
    <!-- General CSS Files -->
    <link rel="stylesheet" href="assets/css/app.min.css">
    <link rel="stylesheet" href="assets/bundles/prism/prism.css">
    <link rel="stylesheet" href="assets/bundles/summernote/summernote-bs4.css">
    <link href="assets/bundles/lightgallery/dist/css/lightgallery.css" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/health.css">
    <!-- Template CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/components.css">
    <link rel="stylesheet" href="assets/bundles/jqvmap/dist/jqvmap.min.css">
    <!-- Custom style CSS -->
    <link rel="stylesheet" href="assets/css/custom.css">
    <link rel='shortcut icon' type='image/x-icon' href='profile_images/<?php echo $ProfileData->image_url; ?>' />

    <link rel="stylesheet" href="assets/bundles/bootstrap-daterangepicker/daterangepicker.css">
    <link rel="stylesheet" href="assets/bundles/select2/dist/css/select2.min.css">
    <link rel="stylesheet" href="assets/bundles/jquery-selectric/selectric.css">
    <link rel="stylesheet" href="assets/bundles/bootstrap-timepicker/css/bootstrap-timepicker.min.css">
    <link rel="stylesheet" href="assets/bundles/bootstrap-tagsinput/dist/bootstrap-tagsinput.css">
    <link rel="stylesheet" href="assets/bundles/pretty-checkbox/pretty-checkbox.min.css">
    <link rel="stylesheet" href="assets/bundles/datatables/datatables.min.css">
    <link rel="stylesheet" href="assets/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="assets/bundles/izitoast/css/iziToast.min.css">
    <link rel="stylesheet" href="assets/bundles/bootstrap-colorpicker/dist/css/bootstrap-colorpicker.min.css">
    <link rel='shortcut icon' type='image/x-icon' href="assets/img/health.png" />


</head>
<style>
    html {
        scroll-behavior: smooth;
    }
    
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 40px !important;
    }
    .main-sidebar .sidebar-menu li a {
        font-weight: 700 !important;
    }

    .form-group>label {
        font-weight: 800 !important;
    }
    table thead th, table th{
        font-weight: 900 !important;
    }
    table tbody td, table td{
        font-weight: 600 !important;
    }
</style>

<body>

    <div id="app">
        <div class="main-wrapper main-wrapper-1">
            <div class="navbar-bg"></div>
            <nav class="navbar navbar-expand-lg main-navbar sticky">
                <div class="form-inline me-auto">
                    <ul class="navbar-nav mr-3">
                        <li><a href="#" data-bs-toggle="sidebar" class="nav-link nav-link-lg collapse-btn" onclick="iconimage()"> 
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-menu"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg></a></li>
                        <li>
                        <form class="form-inline me-auto">
                            <div class="search-element d-flex">
                            <input class="form-control" type="search" placeholder="Search" aria-label="Search">
                            <button class="btn" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                            </div>
                        </form>
                        </li>
                    </ul>
                </div>
                <ul class="navbar-nav navbar-right">
                    <li>
                        <a href="#" class="nav-link nav-link-lg fullscreen-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-maximize">
                                <path d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2 2h3"></path>
                            </svg>
                        </a>
                    </li>
                    <li class="dropdown">
                        <?php
                        $SessionUserId = $_SESSION['security_id'];
                        $SessionRoleId = $_SESSION['role_id'];
                        $SessionOrgId = $_SESSION['org_id'];
                        
                        $qry = mysqli_query($conn, "SELECT * FROM security WHERE status='1' AND security_id='$SessionUserId'") or die(mysqli_error($conn));
                        
                        $ProfileData=mysqli_fetch_object($qry);
                        ?>
                        <a href="#" data-bs-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user"> 
                            <?php
                            $ProfileImage = $ProfileData->image_url;
                                if($ProfileImage !=""){
                                    ?>
                                    <img src="img/<?= $ProfileImage  ?>" class="user-img-radius-style"style="border-radius: 50px;height: 30px;" title="<?= $ProfileImage  ?>">
                                    <?php
                                }else{
                                    ?>
                                    <img src="assets/img/user.png" class="user-img-radius-style"style="border-radius: 50px;height: 30px;" title="User Image">
                                    <?php
                                }
                            ?>
                            <!-- <img alt="image" src="img/<?php echo $ProfileData->image_url; ?>" class="user-img-radius-style"style="border-radius: 50px;height: 30px;">  -->
                        </a>
                    
                        <div class="dropdown-menu dropdown-menu-right pullDown">
                            <div class="dropdown-title">Hello Admin</div>
                                <a href="profile.php" class="dropdown-item has-icon">
                                    <i class="far fa-user"></i> Profile
                                <!-- </a> sidebar-brand -->
                                <!-- <a href="#" class="dropdown-item has-icon" data-bs-toggle="tooltip" title="Mail">
                                    <i class="far fa-envelope"></i>Mail
                                </a>
                                <a href="#" class="dropdown-item has-icon" data-bs-toggle="tooltip" title="Chat">
                                    <i class="far fa-comment"></i>Chat
                                </a> -->
                            <div class="dropdown-divider"></div>
                            <a href="ajax/logout.php" class="dropdown-item has-icon text-danger"> <i class="fas fa-sign-out-alt"></i>
                                Logout
                            </a>
                        </div>
                    </li>
                </ul>
            </nav>

            <div class="main-sidebar sidebar-style-2" tabindex="4" style="overflow: hidden; outline: none;">    
                <aside id="sidebar-wrapper">
                    <div class="sidebar-brand">
                        <a href="dashboard.php">
                            <input type="hidden" name="image1" id="image1" value="1">
                            <?php
                            if($SessionUserId == '1'){
                            ?>
                            <img id="showLogoImage" alt="image" src="assets/img/h360.png" class="header-logo w-50 h-auto">   
                            <?php
                            }
                            if($SessionOrgId == '1'){
                            ?>
                           <img id="showLogoImage" alt="image" src="assets/img/pandas.png" class="header-logo w-50 h-auto"> 
                           <?php
                            }
                           ?>
                            <!-- <span class="logo-name"></span> -->
                        </a>
                    </div>
                <div class="sidebar-user">
                    <div class="sidebar-user-picture mt-1">         
                    <!-- <img alt="image" src="assets/img/user.png"> -->
                    <?php
                        if($ProfileImage !=""){
                            ?>
                            <img src="img/<?= $ProfileImage  ?>" class="user-img-radius-style" title="<?= $ProfileImage  ?>" >
                            <?php
                        }else{
                            ?>
                            <img src="assets/img/user.png" class="user-img-radius-style" title="User Image">
                            <?php
                        }
                    ?>
                    </div>
                    <?php
                        $qry1 = mysqli_query($conn, "SELECT * FROM security WHERE status='1' AND security_id='$SessionUserId'") or die(mysqli_error($conn));
                        $res1=mysqli_fetch_object($qry1);
                    ?>
                    <div class="sidebar-user-details ">
                        <div class="user-name">
                            <?= $res1->admin_name?>
                        </div>
                        <?php
                            $qry = mysqli_query($conn, "SELECT * FROM organization WHERE org_id='$SessionOrgId'") or die(mysqli_error($conn));
                            $res = mysqli_fetch_object($qry);
                        ?>
                        <div class="user-role">
                            <?= $res->organization_name?>
                        </div>
                        <div class="sidebar-userpic-btn mt-4">
                            <a href="profile.php" data-bs-toggle="tooltip" aria-label="Profile" data-bs-original-title="Profile">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-user">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                            </a>
                            <!-- <a href="email-inbox.html" data-bs-toggle="tooltip" aria-label="Mail" data-bs-original-title="Mail">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-mail"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                            </a>
                            <a href="chat.html" data-bs-toggle="tooltip" aria-label="Chat" data-bs-original-title="Chat">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-message-square"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                            </a> -->
                            <a href="ajax/logout.php" data-bs-toggle="tooltip" aria-label="Log Out" data-bs-original-title="Log Out">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-log-out">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                    <polyline points="16 17 21 12 16 7"></polyline>
                                    <line x1="21" y1="12" x2="9" y2="12"></line>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <ul class="sidebar-menu">
                    <li class="menu-header">Main</li>
                    <?php
                        $qryGetMenus = mysqli_query($conn, "SELECT m.menu_id, m.menu_name, m.web_icon, m.menu_web_url, m.web_class_name FROM menus m, role_menus rm WHERE m.status='1' AND m.menu_type='p' AND m.menu_id=rm.menu_id AND rm.role_id='$SessionRoleId' ORDER BY m.menu_order") or die(mysqli_error($conn));
                        while($resGetMenus = mysqli_fetch_object($qryGetMenus)){
                            $MainMenuName = $resGetMenus->menu_name;
                            
                            $icon = $resGetMenus->web_icon;
                            $mainURL = $resGetMenus->menu_web_url;
                            if($icon == "") {
                                $icon = "briefcase";
                            }
                            if($mainURL == "") {
                                $mainURL = "#";
                            }
                    ?>
                    <li class="dropdown">
                        <a href="<?=$mainURL?>" class="<?=$resGetMenus->web_class_name?>" class="menu-toggle nav-link has-dropdown toggled">
                            <i data-feather="<?=$icon?>"></i><span><?=$MainMenuName?></span>
                        </a>
                        <ul class="dropdown-menu" style="display: none;">
                        <?php
                            $qryGetSubMenus = mysqli_query($conn,"SELECT m.menu_name, m.menu_web_url FROM menus m, role_menus rm WHERE m.status='1' AND m.menu_type='s' AND rm.menu_id=m.menu_id AND m.parent_id='$resGetMenus->menu_id' AND rm.role_id='$SessionRoleId' ORDER BY menu_order") or die(mysqli_error($conn));
                            while($resGetSubMenus = mysqli_fetch_object($qryGetSubMenus)){
                                $SubMenuName = $resGetSubMenus->menu_name;
                        ?>
                            <li>
                                <a class="nav-link toggled" href="<?=$resGetSubMenus->menu_web_url?>"><?=$SubMenuName?></a>
                            </li>
                            <?php } ?>
                        </ul>
                    </li>
                    <?php } ?>
                 
                </ul>
                </aside>
            </div>
        </div>
    </div>

<?php

} else {
    header("Location:index.php");
} 
?>
<script>

function iconimage(){
    var image1 = $("#image1").val();
   
    if(image1 == "1") {
        setTimeout(function() {
            // $("#showLogoImage").removeClass('w-50');
            // $("#showLogoImage").addClass('w-75');
            $("#image1").val(0);
            $("#showLogoImage").attr("src", "assets/img/health.png");
        }, 400);
    } else {
        $("#image1").val(1);
        // $("#showLogoImage").removeClass('w-75');
        // $("#showLogoImage").addClass('w-50');
        $("#showLogoImage").attr("src", "assets/img/h360.png");
    }

}

</script>
