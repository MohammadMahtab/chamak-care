<?php
include_once "./config/db.php";
$database = new Database();
$id = $_GET['id'];
if (!isset($id)) {
    header("Location: ./");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chamak Care</title>
    <meta name="description" content="Chamak Care - a beginner-level Core PHP and MySQL Home cleaning products website with an admin dashboard (CRUD).">
    <meta name="author" content="Mohammad Mahtab">
    <!-- Style links -->
    <link rel="shortcut icon" href="./assets/images/logo.png" type="image/x-icon">
    <?php include_once "./includes/link.php";  ?>
</head>

<body>
    <div class="chamak-container p-relative">
        <div class="container-fluid p-0 bg-light">

            <!-- Header Section Start -->
            <?php include_once "./includes/header.php";  ?>
            <!-- Header Section End -->

            <!-- Main Section Start -->
            <main class="chamak-main p-relative">
                <div class="container px-lg-5 px-4 py-5">
                    <div class="row text-md-start text-center pb-4">
                        <?php
                        $database->fetchData("tbl_category_products", "id='$id'");
                        $fetch_data = $database->getData();
                        foreach ($fetch_data as $cp);
                        ?>
                        <div class="col-lg-12 text-center">
                            <span class="btn btn-info fw-medium rounded-pill px-4 shadow sm_btn">Products</span>
                        </div>
                        <div class="col-md-6 fs-1 fw-bolder pt-4 mb-md-3">
                            <?php echo $cp["product_category"]; ?>
                        </div>
                        <div class="col-md-6 pt-4 mb-md-3">
                            <ol class="breadcrumb justify-content-end pb-3">
                                <li class="breadcrumb-item"><a href="./">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page"><?php echo $cp["product_category"]; ?></li>
                            </ol>
                        </div>
                        <div class="col-lg-12">
                            <div class="row text-center">
                                <?php
                                $database->fetchData("tbl_products", "category_type={$id}");
                                $fetch_data2 = $database->getData();
                                foreach ($fetch_data2 as $products) { ?>
                                    <div class="col-lg-3 col-sm-6 p-sm-3 p-4 mx-auto">
                                        <div
                                            class="tproduct-info border rounded-4 shadow-lg p-relative overflow-hidden p-2 py-lg-4 py-3 h-100 d-flex flex-column align-items-center justify-content-center">
                                            <img src="./admin/<?php echo $products["img"]; ?>" alt=""
                                                class="img-fluid pd-img" width="140">
                                            <h5 class="pd-subname fw-semibold pt-4"><?php echo $products["product_name"]; ?></h5>
                                            <a href="./" class="btn btn-info sm_btn fw-medium px-3 py-2 rounded-pill shadow">Add to Cart</a>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
            <!-- Main Section End -->

            <!-- Footer Start -->
            <?php include_once "./includes/footer.php";  ?>
            <!-- Footer End -->
        </div>
    </div>

    <!-- Script Links Here -->
    <script src="./assets/js/jquery.min.js"></script>
    <script src="./assets/js/owl.carousel.min.js"></script>
    <script src="./assets/js/bootstrap.bundle.min.js"></script>
    <script src="./assets/js/index.js"></script>
</body>

</html>