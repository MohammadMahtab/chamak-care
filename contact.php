<?php
include_once "./config/db.php";
$database = new Database();
if (isset($_POST["Submit"])) {
    $array_data = [
        "name" => $_POST["name"],
        "email" => $_POST["email"],
        "contact" => $_POST["contact"],
        "address" => $_POST["address"],
        "message" => $_POST["message"],
    ];
    $insert_code = $database->insertData("tbl_contact_form", $array_data);
    if ($insert_code) {
        echo "<script>alert('Message : Data Send Successfully')</script>";
    } else {
        echo "Error : Data Not Send!!";
    }
}
$database->fetchData("tbl_contact_info");
$fetch_data = $database->getData();
foreach ($fetch_data as $contact_info_data);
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
                    <span class="btn btn-info fw-medium rounded-pill px-4 shadow sm_btn">Contact Us</span>
                    <h2 class="fs-1 fw-bolder pt-4 pb-2">Contact with <span class="text-info">Chamak</span></h2>
                    <p class="fw-medium mb-5 pb-2">
                        <span class="fw-bold">Dear visitor</span>, <br> Please provide a few essential details, including all the fields marked *. then click the "SUBMIT ENQUIRY" button. You will receive an email confarmation of you ,message and we will contact you as soon as possible to respond to your enquiry.
                    </p>
                    <div class="row">
                        <div class="col-lg-12">
                            <iframe height="450" style="border:0" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4482906.554646604!2d-124.84897405942573!3d47.498135708058106!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x5490102df1b7a589%3A0x3af7cd49ad381214!2sWashington!5e0!3m2!1sen!2sus!4v1678418371711!5m2!1sen!2sus" class="rounded-4 shadow w-100"></iframe>
                        </div>
                        <div class="col-lg-12 py-4 pt-lg-5">
                            <div class="row p-4 text-start bg-white border rounded-4 shadow-lg img-effect" id="form-hover">
                                <div class="col-lg-6 my-auto py-lg-0 py-3">
                                    <h4 class="fs-3 fw-bold mb-4">Contact Information</h4>
                                    <p class="mb-2 fw-medium"><strong>Company Name:</strong><?php echo $contact_info_data["cname"] ?></p>
                                    <p class="mb-2 fw-medium"><strong>Contact Person:</strong><?php echo $contact_info_data["pname"] ?></p>
                                    <address class="my-4 pb-2">
                                        <?php echo $contact_info_data["text"] ?>
                                        <p>
                                            <span class="fw-semibold">Email:</span>
                                            <a class="text-dark" href="mailto:<?php echo $contact_info_data["email"] ?>"><?php echo $contact_info_data["email"] ?></a> ,
                                            <a class="text-dark" href="mailto:<?php echo $contact_info_data["email2"] ?>"><?php echo $contact_info_data["email2"] ?></a> ,
                                            <a class="text-dark" href="mailto:<?php echo $contact_info_data["email3"] ?>"><?php echo $contact_info_data["email3"] ?></a>
                                        </p>
                                    </address>
                                </div>
                                <div class="col-lg-6">
                                    <form method="post" accept-charset="UTF-8" novalidate class="row needs-validation" autocomplete="off" enctype="multipart/form-data">
                                        <div class="col-md-6 mb-3">
                                            <label for="name" class="form-label fw-medium">First Name</label>
                                            <input type="text" class="form-control" id="name" required
                                                placeholder="Enter Name" name="name">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="email" class="form-label fw-medium">Email</label>
                                            <input type="email" class="form-control" id="email" required
                                                placeholder="Email Address" name="email">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="contact" class="form-label fw-medium">Contact</label>
                                            <input type="text" class="form-control" id="contact" required
                                                placeholder="Contact Number" name="contact">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="address" class="form-label fw-medium">Address</label>
                                            <input type="text" class="form-control" id="address" required
                                                placeholder="Enter Address" name="address">
                                        </div>
                                        <div class="col-md-12 mb-3 py-3">
                                            <textarea name="message" placeholder="Message" class="form-control"></textarea>
                                        </div>
                                        <div class="col-md-12 text-center">
                                            <input type="submit" value="Submit" name="Submit" class="btn btn-info fw-medium rounded-pill shadow px-4 sm_btn">
                                        </div>
                                    </form>
                                </div>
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
    </div>

    <!-- Script Links Here -->
    <script src="./assets/js/jquery.min.js"></script>
    <script src="./assets/js/owl.carousel.min.js"></script>
    <script src="./assets/js/bootstrap.bundle.min.js"></script>
    <script src="./assets/js/index.js"></script>
</body>

</html>