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
                <div class="container py-lg-4">
                    <div class="row py-5">
                        <div class="col-lg-5 pe-lg-4 pb-lg-0 pb-5 text-center text-lg-start">
                            <h5 class="fs-6 py-2 fw-bold">Welcome to Chamak Care</h5>
                            <div class="sm_subhead fw-bolder fs-1 pb-3">
                                Best Home Cleaning Products in <br> <span class="text-info">Chamak Care</span>
                            </div>
                            <p class="pb-3 fw-medium">Quality Assurance We always maintain superior and rigidly quality
                                control
                                procedures in the manufacturing of our products.</p>
                            <a href="tel:+91-7210018919"
                                class="rounded-pill d-inline-block btn btn-outline-info sm_btn shadow px-3 py-2 fw-medium">
                                <i class="fa-solid fa-truck fa-bounce"></i> Order Now
                            </a>
                        </div>
                        <div class="col-lg-7 ps-lg-5 my-auto px-md-0 px-4">
                            <div id="carouselExpCap" class="carousel carousel-dark slide carousel-fade"
                                data-bs-ride="carousel">
                                <div class="carousel-inner rounded-5 border border-info shadow-lg img-effect" id="cc_js">
                                    <?php
                                    $database->fetchData("tbl_carousel");
                                    $fetch_data = $database->getData();
                                    foreach ($fetch_data as $carousel_img) {
                                    ?>
                                        <div class="carousel-item" data-bs-interval="2500">
                                            <img src="./admin/<?php echo $carousel_img["img"]; ?>" class="d-block w-100" alt="<?php echo $carousel_img["name"]; ?>">
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="container py-5">
                    <div class="row py-lg-4">
                        <?php
                        $database->fetchData("tbl_cards1");
                        $fetch_data = $database->getData();
                        foreach ($fetch_data as $cards1_data) {
                        ?>
                            <div class="col-lg-3 col-sm-6 p-sm-3 p-4">
                                <div
                                    class="product-details border rounded-4 shadow p-relative text-md-start text-center overflow-hidden p-4 bg-white h-100">
                                    <img src="./admin/<?php echo $cards1_data["img"]; ?>" alt="card1-img" class="img-fluid pd-img">
                                    <h5 class="pd-subname pt-3 pb-2 fw-semibold"><?php echo $cards1_data["name"]; ?></h5>
                                    <a href="./category-products.php?id=<?php echo $cards1_data["id"]; ?>"
                                        class="rounded-4 btn btn-outline-danger px-3 fw-medium shadow sm_btn">View-Product</a>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>

                <div class="container py-4">
                    <div class="row pb-5">
                        <div class="col-lg-12 fs-2 fw-bold pb-4 text-center lh-sm">Versatile and powerful Products</div>
                        <div class="owl-carousel owl-theme px-lg-0 px-4" id="img-slider">
                            <?php
                            $database->fetchData("tbl_slider");
                            $fetch_data = $database->getData();
                            foreach ($fetch_data as $slider_data) {
                            ?>
                                <div class="item rounded-4 text-center">
                                    <img src="./admin/<?php echo $slider_data["img"]; ?>" alt="slider-img" class="img-fluid rounded-5 border shadow-sm">
                                    <h5 class="fw-semibold py-3"><?php echo $slider_data["name"]; ?></h5>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>

                <div class="container-fluid bg-white">
                    <div class="container py-lg-5 py-4">
                        <div class="row py-lg-5 py-4">
                            <div class="col-lg-5 my-auto">
                                <img src="./assets/images/slide2.jpg" alt="" class="img-fluid rounded-4 shadow border img-effect">
                            </div>
                            <div class="col-lg-7 ps-lg-5 py-lg-0 pt-5 pb-3 text-center">
                                <span class="btn btn-info fw-medium rounded-pill px-4 shadow sm_btn">Chamak</span>
                                <h5 class="fs-4 fw-bold pt-4 pb-3">Your Trusted Partner in Superior Quality Cleaning Products</h5>
                                <p class="fw-medium">
                                    To find a good partner is not easy but we are sure <span class="fw-bolder">CHAMAK</span> is the best one in the field of cleaning items and no doubt your best choice. Quality Assurance We always maintain superior and rigidly quality control procedures in the manufacturing of our products. A quality Central department and testing facilities, is the biggest asset of the company. Every team is thoroughly inspected before the Final packaging so as to ensure that only the best products will reach the hands of our valued clients.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="container-fluid px-lg-5 px-4 py-5 shadow sec-backimg">
                    <div class="container">
                        <div class="row py-4 text-center">
                            <div class="col-lg-12 fs-1 fw-bold pb-sm-4 pb-3 text-white">Our Trending
                                Products</div>
                            <?php
                            $database->fetchData("tbl_cards2");
                            $fetch_data = $database->getData();
                            foreach ($fetch_data as $cards2_data) {
                            ?>
                                <div class="col-lg-3 col-sm-6 p-sm-3 p-4">
                                    <div
                                        class="tproduct-info border rounded-4 shadow-lg p-relative overflow-hidden p-4 d-flex justify-content-center align-items-center flex-column">
                                        <img src="./admin/<?php echo $cards2_data["img"]; ?>" alt="cards2-img"
                                            class="img-fluid pd-img">
                                        <h5 class="pd-subname fw-semibold pt-lg-2"><?php echo $cards2_data["name"]; ?></h5>
                                        <div
                                            class="position-absolute d-flex justify-content-center align-items-center h-100 w-100 btn-vph">
                                            <a href="./product-detail.php?id=<?php echo $cards2_data["id"]; ?>"
                                                class="rounded-4 btn btn-danger px-3 fw-medium shadow sm_btn py-2">View-Product</a>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>

                <div class="container px-lg-5 px-4 py-5">
                    <div class="row py-4">
                        <div class="col-lg-12 fs-1 fw-bolder pb-5 text-center">Our Clients &
                            Partnerships</div>
                        <?php
                        $database->fetchData("tbl_clients");
                        $fetch_data = $database->getData();
                        foreach ($fetch_data as $clients_data) {
                        ?>
                            <div
                                class="col-lg-3 col-sm-6 p-sm-3 mb-4 p-4 cp-cont shadow-lg rounded-4 bg-white border border-info d-flex justify-content-center align-items-center mx-auto">
                                <img src="./admin/<?php echo $clients_data["img"]; ?>" alt="<?php echo $clients_data["name"]; ?>" class="img-fluid">
                            </div>
                        <?php } ?>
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