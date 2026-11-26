<?php
$database->fetchData("tbl_category_products");
$fetch_data = $database->getData();
?>

<header class="chamak-header z-index container-fluid bg-light p-relative" id="sticky-navbar">
    <nav class="navbar navbar-expand-lg">
        <div class="container p-relative ps-0">
            <a class="navbar-brand" href="./">
                <img src="./assets/images/logo.png" class="img-fluid logo-img" alt="logo-img"
                    loading="lazy">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#chamak-navbar" aria-controls="chamak-navbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="offcanvas offcanvas-end" data-bs-backdrop="static" tabindex="-1"
                aria-labelledby="chamak-navbar" id="chamak-navbar">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title fw-bolder">Chamak Care</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    <ul class="navbar-nav d-lg-flex align-items-center text-center d-none ms-auto">
                        <li class="nav-item p-relative">
                            <a class="nav-link hov_link py-4 px-3 fw-semibold active" aria-current="page"
                                href="./">Home</a>
                        </li>
                        <li class="nav-item p-relative dropdown1">
                            <a class="nav-link hov_link py-4 px-3 fw-semibold" href="#products">Products</a>
                            <ul class="ps-0 drop1 hov_nav row">
                                <?php
                                foreach ($fetch_data as $cp) {
                                ?>
                                    <li class="nav-item col-lg-6 p-1">
                                        <a href="./category-products.php?id=<?php echo $cp["id"]; ?>"
                                            class="nav-link p-3 bg-white rounded-4 shadow border">
                                            <span class="pt-3 fw-semibold"><?php echo $cp["product_category"] ?></span>
                                        </a>
                                    </li>
                                <?php } ?>
                            </ul>
                        </li>
                        <li class="nav-item p-relative">
                            <a class="nav-link hov_link py-4 px-3 fw-semibold" href="./client.php">Our
                                Partner</a>
                        </li>
                        <li class="nav-item p-relative">
                            <a class="nav-link hov_link py-4 px-3 fw-semibold" href="./blog.php">Blogs</a>
                        </li>
                        <li class="nav-item p-relative dropdown2">
                            <a class="nav-link hov_link py-4 px-3 fw-semibold" href="#about-us">About
                                US</a>
                            <ul class="ps-0 drop2 hov_nav">
                                <li class="nav-item">
                                    <a href="./about.php"
                                        class="nav-link p-3 fw-semibold border bg-white rounded-4 shadow">Company</a>
                                </li>
                                <li class="nav-item">
                                    <a href="./career.php"
                                        class="nav-link p-3 fw-semibold border bg-white rounded-4 shadow my-1">Career</a>
                                </li>
                                <li class="nav-item">
                                    <a href="./contact.php"
                                        class="nav-link p-3 fw-semibold border bg-white rounded-4 shadow my-1">Contact</a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                    <ul class="navbar-nav d-lg-none d-flex">
                        <li class="nav-item">
                            <a class="nav-link p-3 fw-semibold active" aria-current="page"
                                href="./">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link p-3 fw-semibold" data-bs-toggle="collapse" href="#products"
                                role="button" aria-expanded="false" aria-controls="products">Products</a>
                            <ul class="collapse hov_nav text-center ps-0" id="products">
                                <?php foreach ($fetch_data as $cp) { ?>
                                    <li class="nav-item">
                                        <a href="./category-products.php?id=<?php echo $cp["id"]; ?>" class="nav-link p-3 rounded-4 shadow border">
                                            <span class="pt-3 fw-semibold"><?php echo $cp["product_category"] ?></span>
                                        </a>
                                    </li>
                                <?php } ?>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link p-3 fw-semibold" href="./client.php">Our Partner</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link p-3 fw-semibold" href="./blogs.php">Blogs</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link p-3 fw-semibold" data-bs-toggle="collapse" href="#about-us"
                                role="button" aria-expanded="false" aria-controls="about-us">About
                                US</a>
                            <ul class="collapse ps-0 hov_nav text-center" id="about-us">
                                <li class="nav-item">
                                    <a href="./about.php"
                                        class="nav-link p-3 fw-semibold rounded-4 shadow border">Company</a>
                                </li>
                                <li class="nav-item">
                                    <a href="./career.php"
                                        class="nav-link p-3 fw-semibold rounded-4 shadow border my-1">Career</a>
                                </li>
                                <li class="nav-item">
                                    <a href="./contact.php"
                                        class="nav-link p-3 fw-semibold rounded-4 shadow border my-1">Contact</a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
</header>