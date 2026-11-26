<?php

include_once "./config/db.php";

$id = $_GET["id"];
session_start();
$database = new Database();
$database->checklogin();
if (isset($_POST["Update"])) {
    $array_data = [
        "name" => $_POST["name"]
    ];
    $img = $_FILES["img"]["name"];
    if ($database->updateData("tbl_carousel", $array_data, "id='$id'", "./manage_carousel.php", $img)) {
        echo "Message : Data Update Successfully";
    } else {
        echo "Error : Data Not Update!!";
    }
}

$database->fetchData("tbl_carousel", "id='$id'");
$fetch_data = $database->getData();
foreach ($fetch_data as $carousel_img);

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


            <!-- BreadCrumb Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="row bg-light rounded-top p-4 shadow-sm g-1 align-items-center gap-sm-0 gap-1">
                    <div class="col-sm-6 col-12 text-sm-start text-center">
                        <span class="text-info fw-bold">Chamak Care</span> Dashboard
                    </div>
                    <div class="col-sm-6 col-12">
                        <ol class="breadcrumb my-auto justify-content-sm-end justify-content-center">
                            <li class="breadcrumb-item"><a href="./dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Update Carousel</li>
                        </ol>
                    </div>
                </div>
            </div>
            <!-- BreadCrumb End -->


            <!-- Welcome page Start -->
            <div class="container-fluid pt-5 pb-3 px-4">
                <form class="row bg-light shadow border py-5 g-1 align-items-center needs-validation px-md-5 px-3 animation-effect" id="animate-hover" method="post"
                    accept-charset="UTF-8" autocomplete="off" enctype="multipart/form-data">
                    <div class="col-lg-12 text-center fs-2 fw-bolder pb-4">
                        Update Carousel
                    </div>
                    <div class="col-lg-6">
                        <label for="name" class="form-label fw-medium">Name:</label>
                        <input type="text" class="form-control lh-lg" value="<?php echo $carousel_img["name"] ?>" id="name" name="name" required>
                    </div>
                    <div class="col-lg-6 mt-lg-0 mt-3">
                        <label for="img" class="form-label fw-medium">Choose Image:</label>
                        <input type="file" class="form-control lh-lg" id="img" name="img" required>
                    </div>
                    <div class="col-lg-6 text-center ms-auto">
                        <img src="<?php echo $carousel_img["img"] ?>" alt="" class="rounded shadow-sm" width="125">
                    </div>
                    <div class="col-lg-12 mt-4 text-center">
                        <input type="submit" value="Update" name="Update"
                            class="btn btn-primary fw-bold rounded-5 mb-2 px-lg-5 px-4 py-2 shadow text-space">
                    </div>
                </form>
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