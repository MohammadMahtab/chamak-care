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
                    <span class="btn btn-info fw-medium rounded-pill px-4 shadow sm_btn">About Us</span>
                    <div class="fs-1 fw-bolder pt-3 pb-4 mb-3">Welcome to <span class="text-info">Chamak Care</span></div>
                    <div class="row pb-5">
                        <div class="col-lg-5 my-auto">
                            <img src="./assets/images/slide3.jpeg" alt="" class="img-fluid rounded-4 shadow border img-effect">
                        </div>
                        <div class="col-lg-7 ps-lg-5 py-lg-0 pt-4 pb-3">
                            <h5 class="fs-4 fw-bold pt-3 pb-2">Our Company</h5>
                            <p class="fw-medium">
                                A form Commitment to quality product innovation and answering determination has rewarded & CHAMAK the brand name & Raj Cleanwel Exim. Pvt. Ltd a substation growth and unparalleled name in the scrubbers & clean well wiper industry in India. Today with our vast industrial expertise and consistent effort, we have expended and business to remarkable larger market Base and have become one of the leading manufacturers in the Concerned Industry.
                            </p>
                        </div>
                        <div class="col-lg-12 py-4 mt-lg-5">
                            Working on the principles of international quality standards, we have established a brand image and mark visibility in the Word. As a good oriental Company.
                        </div>
                        <div class="col-lg-12 pb-4 fw-semibold">
                            We lead the market by our Extensive products and Price range. Our company is based on “Customer First” spirit.
                        </div>
                        <div class="col-lg-12 pb-4">
                            We have advanced equipment and prefect management and have gained years of experience in manufacturing and expanded sales net work..
                        </div>
                        <div class="col-lg-12 pb-5 fw-semibold">
                            To bring forth the most modern and perfect products to people is our aim, and also our motive fore sources. Our eyes are on the world and aim at the future
                        </div>
                        <div class="col-lg-12">
                            <h5 class="fs-4 fw-bold pt-3 pb-2">Our Strength</h5>
                            <p>
                                We are well-versed with the trends prevailing in the industry and hence we have sophisticated machines for manufacturing the best assortment of cleaning products Our ability to feed back orders with in tight deadlines has provided us a leading edge in the industry and has helped us attains remarkable position in the present competitive Markets. We attribute our phenomenal success to the continuous dedication and efforts of our experienced staff. We believe in Continual trend setting by offering innovative products, hence our team keeps on researching the changing market trends and Conditions to bring effective and high performance products to our valued clients.
                            </p>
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