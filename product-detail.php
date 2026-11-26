<?php
include_once "./config/db.php";
$database = new Database();
$id = $_GET["id"];
if (!isset($id)) {
    header("Location: ./");
}
$database->fetchData("tbl_product_detail", "id='$id'");
$fetch_data = $database->getData();
foreach ($fetch_data as $product_detail_data);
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
                <div class="container px-lg-5 px-4 py-5 text-center">
                    <span class="btn btn-info fw-medium rounded-pill px-4 shadow sm_btn">Category Product</span>
                    <div class="fs-1 fw-bolder py-3"><?php echo $product_detail_data["title"] ?></div>
                    <div class="row py-lg-4 pb-4">
                        <div class="col-lg-6">
                            <img src="./admin/<?php echo $product_detail_data["img"]; ?>" alt="" class="pd-img img-fluid" width="350">
                        </div>
                        <div class="col-lg-6 my-auto">
                            <ol class="breadcrumb justify-content-end pb-3">
                                <li class="breadcrumb-item"><a href="./">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page"><?php echo $product_detail_data["title"] ?></li>
                            </ol>
                            <h4 class="fw-semibold pb-1"><?php echo $product_detail_data["title"] ?></h4>
                            <p class="fw-medium"><?php echo $product_detail_data["subtitle"] ?></p>
                            <a href="./" class="btn btn-info px-4 shadow-sm">Place Inquiry</a>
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