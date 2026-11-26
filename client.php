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
                    <span class="btn btn-info fw-medium rounded-pill px-4 shadow sm_btn">Clients</span>
                    <div class="fs-1 fw-bolder pt-3 pb-4 mb-3">Our Clients &
                        Partnerships</div>
                    <div class="row pb-2">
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