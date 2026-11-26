<?php

include_once "config/db.php";
session_start();
$database = new Database();

$database->checklogin();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin - Dashboard</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Dashboard" name="keywords">
    <meta content="This is a admin Dashboard" name="description">

    <!-- Favicon -->
    <link href="./assets/images/logo.png" rel="icon">

    <?php include_once "./includes/link.php";  ?>
</head>

<body>
    <div class="container-xxl position-relative bg-white d-flex p-0">
        <!-- Spinner Start -->
        <?php include_once "./includes/spinner.php";  ?>
        <!-- Spinner End -->


        <!-- Sidebar Start -->
        <?php include_once "./includes/sidebar.php";  ?>
        <!-- Sidebar End -->


        <!-- Content Start -->
        <div class="content">
            <!-- Navbar Start -->
            <?php include_once "./includes/header.php";  ?>
            <!-- Navbar End -->


            <!-- Welcome page Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="row bg-light text-center shadow-sm py-5 g-1 align-items-center" id="welcome-page">
                    <h2 class="fw-bold fs-1">Welcome To <br><span class="text-info fw-bolder">Chamak Care</span> Dashboard</h2>
                </div>
            </div>
            <!-- Welcome  End -->


            <!-- Footer Start -->
            <?php include_once "./includes/footer.php";  ?>
            <!-- Footer End -->
        </div>
        <!-- Content End -->


        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="./assets/js/bootstrap.bundle.min.js"></script>
    <script src="./assets/js/easing.min.js"></script>

    <!-- Template Javascript -->
    <script src="./assets/js/index.js"></script>
</body>

</html>