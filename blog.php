<?php
include_once "./config/db.php";
$database = new Database();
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
                    <span class="btn btn-info fw-medium rounded-pill px-4 shadow sm_btn">Blogs</span>
                    <div class="fs-1 fw-bolder pt-3 pb-4 mb-3"><span class="text-info">Chamak</span> Blogs</div>
                    <?php
                    $database->fetchData("tbl_blog");
                    $fetch_data = $database->getData();
                    foreach ($fetch_data as $blog_data) {
                    ?>
                        <div class="card rounded-4 shadow mb-5">
                            <div class="row">
                                <div class="col-lg-5">
                                    <img src="./admin/<?php echo $blog_data["img"]; ?>" class="h-100 card-img-top rounded-4" alt="blog-img">
                                </div>
                                <div class="col-lg-7 my-auto">
                                    <div class="card-body py-4">
                                        <h5 class="card-title fw-semibold"><?php echo $blog_data["title"]; ?></h5>
                                        <div class="card-subtitle my-2 fw-medium"><?php echo $blog_data["subtitle"]; ?></div>
                                        <p class="card-text"><?php echo $blog_data["text"]; ?></p>
                                        <a href="./" class="btn btn-outline-info rounded-pill fw-semibold sm_btn shadow px-4">View Product</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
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