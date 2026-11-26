<?php

include_once "config/db.php";

session_start();
$database = new Database();

if (isset($_POST["Reset"])) {
    $username = $_POST["username"];
    $password = $_POST["newpassword"];
    $user = $database->verifyUser("tbl_admin", "username='$username'");
    if ($user) {
        $array_data = [
            "password" => md5($password),
        ];
        $database->updateData("tbl_admin", $array_data, "id='1'", "./");
    } else {
        echo "<script>alert('Error: Data Not Send???')</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chamak Care: Admin</title>
    <link rel="shortcut icon" href="./assets/images/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="./assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="./assets/css/style.css">
</head>

<body>
    <!-- CRUD form for Admin INSERT query -->
    <div class="container-fluid chamak-admin-cont d-flex justify-content-center align-items-center">
        <div class="container">
            <div class="row px-2">
                <div class="col-lg-10 mx-auto bg-white border border-info rounded-4 shadow-lg animate__animated animate__zoomInUp animate__fast">
                    <form class="row admin-form needs-validation py-5 px-md-5 px-3" method="post"
                        accept-charset="UTF-8" autocomplete="off" enctype="multipart/form-data">
                        <div class="col-lg-12 text-center">
                            <h2 class="text-center admin-h2 fs-1 animate__animated animate__fadeInDown animate__slow">Chamak Care</h2>
                            <span class="fw-bold">Forgot Password</span>
                        </div>
                        <div
                            class="col-lg-12 mt-4 rounded-5 shadow px-0 form-input d-flex justify-content-center align-items-center">
                            <label for="username"
                                class="form-label mb-0 d-flex justify-content-center align-items-center text-white" id="form-label"><i
                                    class="fa-solid fa-envelope fa-beat"></i></label>
                            <input type="text" id="username" name="username" required placeholder="Enter Username"
                                aria-describedby="username">
                        </div>
                        <div
                            class="col-lg-12 my-4 rounded-5 shadow px-0 form-input d-flex justify-content-center align-items-center">
                            <label for="password"
                                class="form-label mb-0 d-flex justify-content-center align-items-center text-white" id="form-label"><i
                                    class="fa-solid fa-lock fa-beat"></i></label>
                            <input type="password" id="password" name="password" required placeholder="Confirm Password"
                                aria-describedby="lock" autocomplete="off">
                        </div>
                        <div
                            class="col-lg-12 mb-2 rounded-5 shadow px-0 form-input d-flex justify-content-center align-items-center">
                            <label for="newpassword"
                                class="form-label mb-0 d-flex justify-content-center align-items-center text-white" id="form-label"><i
                                    class="fa-solid fa-lock fa-beat"></i></label>
                            <input type="password" id="newpassword" name="newpassword" required placeholder="New Password"
                                aria-describedby="nlock" autocomplete="off">
                        </div>
                        <div class="col-lg-12 mt-4 text-center">
                            <input type="submit" value="Reset" name="Reset"
                                class="btn btn-outline-primary fw-bold rounded-5 mb-2 px-lg-5 px-4 py-2 shadow text-space animate__animated animate__fadeInUp animate__slow">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="./assets/js/bootstrap.bundle.min.js"></script>
    <script src="./assets/js/index.js"></script>
</body>

</html>