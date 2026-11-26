<?php

include_once "./config/db.php";
session_start();
$database = new Database();
$database->checklogin();
$database->fetchData("tbl_category_products");
$fetch_data = $database->getData();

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
                            <li class="breadcrumb-item active" aria-current="page">Manage Products</li>
                        </ol>
                    </div>
                </div>
            </div>
            <!-- BreadCrumb End -->


            <!-- Welcome page Start -->
            <div class="container-fluid pt-5 pb-3 px-4 table-responsive animation-effect" id="animate-hover">
                <table class="bg-light shadow py-5 g-1 px-md-5 px-3 table table-striped table-hover table-borderless align-middle caption-top text-center">
                    <thead class="table-light">
                        <caption class="text-center fs-2 fw-bolder">
                            Manage Products
                        </caption>
                        <tr>
                            <th>ID</th>
                            <th>Product Name</th>
                            <th>Product Img</th>
                            <th>Category Type</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody class="table-group-divider">
                        <?php foreach ($fetch_data as $cp) {
                            $database->fetchData("tbl_products", "category_type='{$cp['id']}'");
                            $fetch_data2 = $database->getData();
                            foreach ($fetch_data2 as $products) {
                        ?>
                                <tr class="table-primary">
                                    <td><?php echo $products["id"] ?></td>
                                    <td><?php echo $products["product_name"] ?></td>
                                    <td>
                                        <img src="<?php echo $products["img"] ?>" alt="" class="rounded shadow-sm" width="125">
                                    </td>
                                    <td><?php echo $cp["product_category"] ?></td>
                                    <td>
                                        <a href="./update_products.php?id=<?php echo $products["id"]; ?>" class="btn btn-success me-sm-3"><i class="fa-solid fa-pen-to-square fa-beat"></i></a>
                                        <a href="./delete_products.php?id=<?php echo $products["id"]; ?>" class="btn btn-danger"><i class="fa-solid fa-trash fa-beat"></i></a>
                                    </td>
                                </tr>
                        <?php }
                        } ?>
                    </tbody>
                </table>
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