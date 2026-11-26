<?php
include_once "./config/db.php";
$database = new Database();
if (isset($_POST["apply"])) {
    $array_data = [
        "fname" => $_POST["fname"],
        "lname" => $_POST["lname"],
        "contact" => $_POST["contact"],
        "username" => $_POST["username"],
        "ref" => $_POST["ref"],
        "experience" => $_POST["experience"],
    ];
    $img = $_FILES["img"]["name"];
    $insert_code = $database->insertData("tbl_career", $array_data, $img);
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
                    <span class="btn btn-info fw-medium rounded-pill px-4 shadow sm_btn">Career</span>
                    <div class="fs-1 fw-bolder pt-3 pb-2">Work with <span class="text-info">Chamak</span></div>
                    <p class="fw-medium mb-5 pb-2">
                        No Further, Chamak a trusted household cleaning products company, Is Looking out for Young, Dynamic, Passion Driven and Result Oriented Individual to Drive and Scale its Mission and Vision.
                    </p>
                    <form method="post" accept-charset="UTF-8" novalidate class="row needs-validation pt-5 mb-4 px-4 text-start bg-black text-white rounded-4 shadow img-effect" autocomplete="off" id="form-hover" enctype="multipart/form-data">
                        <div class="col-md-6 mb-4">
                            <label for="fname" class="form-label fw-medium">First Name</label>
                            <input type="text" class="form-control" id="fname" required
                                placeholder="Enter First Name" name="fname">
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="lname" class="form-label fw-medium">Last Name</label>
                            <input type="text" class="form-control" id="lname" required
                                placeholder="Enter Last Name" name="lname">
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="contact" class="form-label fw-medium">Contact</label>
                            <input type="text" class="form-control" id="contact" required
                                placeholder="Contact Number" name="contact">
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="username" class="form-label fw-medium">Email</label>
                            <input type="email" class="form-control" id="username" required
                                placeholder="Email Address" name="username">
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="ref" class="form-label fw-medium">Ref By</label>
                            <input type="text" class="form-control" id="ref" required
                                placeholder="Ref By" name="ref">
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="experience" class="form-label fw-medium">Year of Experience</label>
                            <input type="text" class="form-control" id="experience" required
                                placeholder="Year of Experience" name="experience">
                        </div>
                        <div class="col-md-12 mb-4 py-3">
                            <input type="file" class="form-control" id="img" required name="img">
                        </div>
                        <div class="col-md-12 mb-4 pb-2 text-center">
                            <input type="submit" value="Apply Now" name="apply" class="btn btn-outline-info fw-medium rounded-pill px-3 py-2 sm_btn">
                        </div>
                    </form>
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