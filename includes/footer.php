<?php
$database->fetchData("tbl_category_products", null, 5);
$fetch_data = $database->getData();
?>

<footer class="chamak-footer py-5 p-relative sec-baccolor bg-black shadow text-white">
    <div class="container py-4">
        <div class="row text-md-start text-center">
            <div class="col-lg-3 pb-lg-0 pb-3">
                <h5 class="fs-3 fw-bold pb-lg-4 pb-3 mb-lg-3">Quick Links</h5>
                <ul class="ps-0 fw-medium">
                    <li class="pb-3"><a href="./" class="text-white">Home</a></li>
                    <li class="pb-3"><a href="./about.php" class="text-white">About Us</a></li>
                    <li class="pb-3"><a href="./blog.php" class="text-white">Blog</a></li>
                    <li class="pb-3"><a href="./contact.php" class="text-white">Contact Us</a></li>
                </ul>
            </div>
            <div class="col-lg-3 pb-lg-0 pb-3">
                <h5 class="fs-3 fw-bold pb-lg-4 pb-3 mb-lg-3">Top Category</h5>
                <ul class="ps-0 fw-medium">
                    <?php foreach ($fetch_data as $cp) { ?>
                        <li class="pb-3">
                            <a href="./category-products.php?id=<?php echo $cp["id"]; ?>" class="text-white"><?php echo $cp["product_category"] ?></a>
                        </li>
                    <?php } ?>
                </ul>
            </div>
            <div class="col-lg-3 pb-lg-0 pb-3">
                <h5 class="fs-3 fw-bold pb-lg-4 pb-3 mb-lg-3">Top Products</h5>
                <ul class="ps-0 fw-medium">
                    <?php
                    $database->fetchData("tbl_product_detail", null, 5);
                    $fetch_data = $database->getData();
                    foreach ($fetch_data as $product_detail_data) {;
                    ?>
                        <li class="pb-3"><a href="./product-detail.php?id=<?php echo $product_detail_data["id"]; ?>" class="text-white"><?php echo $product_detail_data["title"]; ?></a></li>
                    <?php } ?>
                </ul>
            </div>
            <div class="col-lg-3 pb-lg-0 pb-3">
                <h5 class="fs-3 fw-bold pb-lg-4 pb-3 mb-lg-3">Contact Us</h5>
                <ul class="ps-0 fw-medium">
                    <?php
                    $database->fetchData("tbl_contact_info");
                    $fetch_data = $database->getData();
                    foreach ($fetch_data as $contact_info_data);
                    ?>
                    <li class="pb-3">
                        <a href="https://maps.google.com/" class="text-white" target="_blank">
                            <i class="fa-sharp fa-solid fa-location-dot fa-flip me-2"></i>
                            <?php echo $contact_info_data["text"]; ?>
                        </a>
                    </li>
                    <li class="pb-3">
                        <a href="tel:+91-7210018929" class="text-white">
                            <i class="fa-sharp fa-solid fa-phone fa-beat me-2"></i>
                            +91-7210018929
                        </a>
                    </li>
                    <li class="pb-3">
                        <a href="mailto:mahtab@gmail.com" class="text-white">
                            <i class="fa-regular fa-envelope fa-shake me-2"></i>
                            Support - <?php echo $contact_info_data["email"]; ?>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="container px-4">
        <div
            class="row bg-light rounded-4 p-3 text-black align-items-center justify-content-center shadow-lg text-center gap-lg-0 gap-4">
            <div class="col-lg-3">
                <a href="./">
                    <img src="./assets/images/logo.png" class="img-fluid logo-img" alt="logo-img"
                        loading="lazy">
                </a>
            </div>
            <div class="col-lg-6 fw-semibold">
                Copyright &copy; <script>document.write(new Date().getFullYear())</script> Design by <a class="card2-h"
                    href="https://github.com/MohammadMahtab" target="_blank">Mohammad
                    Mahtab</a>
            </div>
            <div class="col-lg-3 d-flex gap-1 text justify-content-center">
                <a href="https://www.facebook.com/"
                    class="d-flex justify-content-center align-items-center f-icon text-info shadow rounded-circle border border-info">
                    <i class="fa-brands fa-facebook fa-beat fa-lg"></i>
                </a>
                <a href="https://www.instagram.com/"
                    class="d-flex justify-content-center align-items-center f-icon text-info shadow rounded-circle border border-info">
                    <i class="fa-brands fa-square-instagram fa-beat fa-lg"></i>
                </a>
                <a href="https://www.youtube.com/"
                    class="d-flex justify-content-center align-items-center f-icon text-info shadow rounded-circle border border-info">
                    <i class="fa-brands fa-youtube fa-beat fa-lg"></i>
                </a>
                <a href="https://x.com/"
                    class="d-flex justify-content-center align-items-center f-icon text-info shadow rounded-circle border border-info">
                    <i class="fa-brands fa-twitter fa-beat fa-lg"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="position-fixed bg-white z-index border border-info f-btni rounded-circle d-flex justify-content-center align-items-center text-black shadow-lg"
        id="scrolltotopbtn">
        <i class="fa-solid fa-angle-up fa-beat fa-lg"></i>
    </div>
</footer>