<?php

include_once "./config/db.php";
session_start();
$database = new Database();
$database->checklogin();

if (isset($_POST["Submit"])) {
    $array_data = [
        "product_name" => $_POST["product_name"],
        "category_type" => $_POST["category_type"]
    ];
    $img = $_FILES["img"]["name"];
    $insert_code = $database->insertData("tbl_products", $array_data, $img);
    if ($insert_code) {
        echo "<script>alert('Message : Data Send Successfully')</script>";
    } else {
        echo "Error : Data Not Send!!";
    }
}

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
                            <li class="breadcrumb-item active" aria-current="page">Insert Products</li>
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
                        Insert Products
                    </div>
                    <div class="col-lg-6">
                        <label for="name" class="form-label fw-medium">Product Name:</label>
                        <input type="text" class="form-control lh-lg" placeholder="Enter Product Name" id="name" name="product_name" required>
                    </div>
                    <div class="col-lg-6 mt-lg-0 mt-3">
                        <label for="ct" class="form-label fw-medium">Category Type:</label>
                        <select id="ct" class="form-select lh-lg" name="category_type" required>
                            <?php
                            $database->fetchData("tbl_category_products");
                            $fetch_data = $database->getData();
                            foreach ($fetch_data as $products) { ?>
                                <option value="<?php echo $products["id"] ?>"><?php echo $products["product_category"] ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-lg-12 mt-3">
                        <label for="img" class="form-label fw-medium">Choose Image:</label>
                        <input type="file" class="form-control lh-lg" id="img" name="img" required>
                    </div>
                    <div class="col-lg-12 mt-4 text-center">
                        <input type="submit" value="Submit" name="Submit"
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