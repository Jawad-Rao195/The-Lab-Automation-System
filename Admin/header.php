<?php
    if(!isset($path)){ $path = ""; }
    session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Lab Automation - Admin Dashboard</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="<?php echo $path; ?>img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet"> 
    
    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="<?php echo $path; ?>lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="<?php echo $path; ?>lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="<?php echo $path; ?>css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="<?php echo $path; ?>css/style.css" rel="stylesheet">
</head>
<body>
    <div class="container-fluid position-relative d-flex p-0">
    
        <!-- Sidebar Start -->
        <div class="sidebar pe-4 pb-3">
            <nav class="navbar bg-secondary navbar-dark">
                <a href="<?php echo $path; ?>index.php" class="navbar-brand mx-4 mb-3">
                    <h3 class="text-primary">Lab Automation</h3>
                </a>
                <div class="d-flex align-items-center ms-4 mb-4">
                    <a href="<?php echo $path; ?>profile.php" class="position-relative">
                        <img class="rounded-circle" src="<?php echo $path; ?>img/admin_user.png" alt="" style="width: 40px; height: 40px;">
                        <div class="bg-success rounded-circle border border-2 border-white position-absolute end-0 bottom-0 p-1"></div>
                    </a>
                    <div class="ms-3">
                        <h6 class="mb-0">
                            <a href="<?php echo $path; ?>profile.php" class="text-white text-decoration-none">
                                <?php
                                    if(isset($_SESSION['Admin'])){
                                        echo $_SESSION['Admin'];
                                    }else{
                                        header('location: logout.php');
                                    }
                                ?>
                            </a>
                        </h6>
                        <span>Admin</span>
                    </div>
                </div>
                <div class="navbar-nav w-100">
                    <?php 
                        $current_page = $_SERVER['SCRIPT_NAME'];
                        $is_dashboard = strpos($current_page, 'index.php') !== false;
                        $is_users = strpos($current_page, 'Users/') !== false;
                        $is_products = strpos($current_page, 'Product/') !== false;
                        $is_categories = strpos($current_page, 'Categories/') !== false;
                        $is_types = strpos($current_page, 'Types/') !== false;
                        $is_departments = strpos($current_page, 'Departments/') !== false;
                        $is_pending = strpos($current_page, 'Test/') !== false;
                        $is_approved = strpos($current_page, 'Approved.php') !== false;
                        $is_rejected = strpos($current_page, 'Rejected.php') !== false;
                    ?>
                    <a href="<?php echo $path; ?>index.php" class="nav-item nav-link <?php if($is_dashboard) echo 'active'; ?>"><i class="fa fa-tachometer-alt me-2"></i>Dashboard</a>

                    <a href="<?php echo $path; ?>Users/Read.php" class="nav-item nav-link <?php if($is_users) echo 'active'; ?>"><i class="fa fa-users me-2"></i>Users</a>
                    <a href="<?php echo $path; ?>Product/Read.php" class="nav-item nav-link <?php if($is_products) echo 'active'; ?>"><i class="fa fa-boxes me-2"></i>View Products</a>
                    <a href="<?php echo $path; ?>Categories/Read.php" class="nav-item nav-link <?php if($is_categories) echo 'active'; ?>"><i class="fa fa-list-alt me-2"></i>Categories</a>
                    <a href="<?php echo $path; ?>Types/Read.php" class="nav-item nav-link <?php if($is_types) echo 'active'; ?>"><i class="fa fa-microscope me-2"></i>Test Types</a>
                    <a href="<?php echo $path; ?>Departments/read.php" class="nav-item nav-link <?php if($is_departments) echo 'active'; ?>"><i class="fa fa-building me-2"></i>Departments</a>
                    <a href="<?php echo $path; ?>Test/Read.php" class="nav-item nav-link <?php if($is_pending) echo 'active'; ?>"><i class="fa fa-hourglass-half me-2"></i>Pending Products</a>
                    <a href="<?php echo $path; ?>Approved.php" class="nav-item nav-link <?php if($is_approved) echo 'active'; ?>"><i class="fa fa-check-circle me-2"></i>Approve Products</a>
                    <a href="<?php echo $path; ?>Rejected.php" class="nav-item nav-link <?php if($is_rejected) echo 'active'; ?>"><i class="fa fa-times-circle me-2"></i>Reject Products</a>
                </div>
            </nav>
        </div>
        <!-- Sidebar End -->


        <!-- Content Start -->
        <div class="content">
            <!-- Navbar Start -->
            <nav class="navbar navbar-expand bg-secondary navbar-dark sticky-top px-4 py-0">
                <a href="<?php echo $path; ?>index.php" class="navbar-brand d-flex d-lg-none me-4">
                    <h2 class="text-primary mb-0"><i class="fa fa-user-edit"></i></h2>
                </a>
                <a href="#" class="sidebar-toggler flex-shrink-0">
                    <i class="fa fa-bars"></i>
                </a>
                <div class="navbar-nav align-items-center ms-auto">
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <img class="rounded-circle me-lg-2" src="<?php echo $path; ?>img/admin_user.png" alt="" style="width: 40px; height: 40px;">
                            <span class="d-none d-lg-inline-flex">
                                <?php
                                    if(isset($_SESSION['Admin'])){
                                        echo $_SESSION['Admin'];
                                    }else{
                                        header('location: logout.php');
                                    }
                                ?>
                            </span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end bg-secondary border-0 rounded-0 rounded-bottom m-0">
                            <a href="<?php echo $path; ?>profile.php" class="dropdown-item">My Profile</a>
                            <a href="<?php echo $path; ?>logout.php" class="dropdown-item">Log Out</a>
                        </div>
                    </div>
                </div>
            </nav>
            <!-- Navbar End -->
