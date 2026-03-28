<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <link rel="shortcut icon" href="images/favicon.png" type="image/x-icon">
    <title>The Bakery</title>
</head>



<body>

    <!-- NABAR -->
    <header>
        <nav class="navbar navbar-expand-lg fixed-top">
            <div class="container">
                <a class="navbar-brand fs-sm-1" id="header-title" href="index.php">The Bakery.</a>
                <div class="buttons text-end d-flex gap-3">
                    <button id="wishlist-btn" onclick="openWishlist()"><i class="bi bi-heart"></i></button>
                    <button onclick="openCart()"><i class="bi bi-cart2"></i></button>

                    <div class="dropdown">
                        <button class="btn d-flex align-items-center p-0 m-0" id="account-btn" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <i class="bi bi-person"></i>
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end p-1" aria-labelledby="account-btn"
                            style="min-width:auto;">
                            <div id="register-buttons">
                                <li><button class="dropdown-item" type="button" onclick="openSignUp()">Sign Up</button>
                                </li>
                                <li><button class="dropdown-item" type="button" onclick="openLogIn()">Log In</button>
                                </li>
                            </div>
                            <!-- buttons if logged in -->
                            <div id="logout-button">
                                <li><button id="last-order-btn" class="dropdown-item" type="button"
                                        onclick="lastOrder()">Last Order</button></li>
                                <li><button class="dropdown-item text-danger" type="button" onclick="openLogOut()">Log
                                        Out</button></li>
                            </div>
                        </ul>
                    </div>
                </div>
        </nav>
    </header>

    <!-- MESSAGE + SIDEBARS -->
    <div id="message"></div>
    <div class="container wishlistSidebar" id="wishlistSidebar"></div>
    <div class="container cartSidebar" id="cartSidebar"></div>


    <!-- SECTION1: TITLE + IMAGE -->
    <section id="section1" class="fade-section" style="z-index: -1;">
        <div class="container">
            <div class="row d-flex justify-content-center align-items-center">
                <div class="col-sm-12 col-md-7 text-center text-md-start">
                    <h1 class="mb-4 large">Welcome to <br />Our Savory Bakery!</h1>
                    <p class="mb-4">A place where you can enjoy delicious savory pastries and baked goods. </p>
                    <button class="mb-5 d-none d-md-flex" id="shop-btn"><a style="text-decoration: none; color: white;"
                            href="#products">Shop Now</a></button>
                </div>
                <div class="col-sm-12 col-md-5 text-center text-md-end">
                    <img id="logo" src="images/logo.png" width="350" height="auto" class="img-fluid" alt="logo">
                </div>
            </div>
        </div>

        <!-- SIGNUP/LOGIN MODALS -->
        <?php include("auth/signup.php"); ?>
        <?php include("auth/login.php"); ?>
        <?php include("auth/logout.php"); ?>

    </section>

    <!-- SECTION 2: ABOUT -->
    <section id="about" class="my-5 fade-section">
        <div class="container">
            <div class="row text-center pt-4">
                <h1 class="title large">About Us</h1>
                <p>We've been serving delicious meals and creating happy customers for years.</p>
            </div>
            <div class="row d-flex align-items-center text-center">
                <div class="col-12 col-md-6 pb-3 pb-md-0">
                    <img src="images/about-image.png" class="img-fluid" id="about-image" alt="image" width="350"
                        height="auto">
                </div>
                <div class="col-12 col-md-6 d-flex flex-column gap-5">
                    <div class="first">
                        <h1 class="large" id="customers-count">1,000+</h1>
                        <p class="mb-0">Satisfied Customers</p>
                    </div>
                    <div class="sec">
                        <h1 class="large" id="years-count">0</h1>
                        <p class="mb-0">Years of Experience</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 3: PRODUCTS -->
    <section id="products" class="my-5 fade-section">
        <div class="container">
            <div class="row text-center pb-3">
                <h1 class="large">Products</h1>
            </div>
            <div class="row d-flex justify-content-center justify-content-md-between">
                <div class="col-auto categories">
                    <button onclick="renderProducts('all')" id="all-btn">All</button>
                    <button onclick="renderProducts('pastries')" id="pastries-btn">Pastries</button>
                    <button onclick="renderProducts('drinks')" id="drinks-btn">Drinks</button>
                    <button onclick="renderProducts('vegetables')" id="vegetables">Vegetables</button>
                </div>
                <div class="col-auto d-flex align-items-center price pt-3 pt-md-0">
                    <p class="pe-4 mb-0">Price</p>
                    <button id="up-btn" onclick="sortGreater()"><i class="bi bi-arrow-bar-up pe-2"></i></button>
                    <button id="down-btn" onclick="sortSmaller()"><i class="bi bi-arrow-bar-down"></i></button>
                </div>
            </div>

            <div class="swiper mySwiper">
                <div class="swiper-wrapper pt-4" id="product-list"></div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
            </div>
        </div>

        <!-- Product Detail Modal -->


        <div class="modal fade" id="productDetailModal" tabindex="-1" aria-hidden="false">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content" style="box-shadow: 1px 1px 2px lightgrey;">
                    <div class="modal-header">
                        <h5 class="modal-title" id="productDetailName"></h5>
                        <button type="button" class="btn-close" id="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="container">
                            <div class="row">

                                <div class="col-md-6 text-center">
                                    <img id="productDetailImage" src="" class="img-fluid" alt="Product Image"
                                        style="border-radius: 20px;">
                                </div>

                                <div class="col-md-6">
                                    <h4 id="productDetailPrice" class="fw-bold"></h4>


                                    <div class="mb-3" id="productDetailOptions">
                                        <label class="form-label fw-bold">Size: </label>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="size" value="small"
                                                id="optionSmall">
                                            <label class="form-check-label" for="optionSmall">Small</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="size" value="medium"
                                                id="optionMedium" checked>
                                            <label class="form-check-label" for="optionMedium">Medium</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="size" value="large"
                                                id="optionLarge">
                                            <label class="form-check-label" for="optionLarge">Large</label>
                                        </div>

                                        <br><label class="form-label mt-2 fw-bold">Type: </label>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="type" value="regular"
                                                id="optionRegular" checked>
                                            <label class="form-check-label" for="optionRegular">Regular</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="type" value="diet"
                                                id="optionDiet">
                                            <label class="form-check-label" for="optionDiet">Diet</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="type" value="sugar-free"
                                                id="optionSugarFree">
                                            <label class="form-check-label" for="optionSugarFree">Sugar-free</label>
                                        </div>


                                    </div>

                                    <div class="d-flex align-items-center mb-3">
                                        <label class="form-label mt-2 fw-bold">Quantity: </label>
                                        <input type="number" id="productQty" value="1" min="1" class="form-control mx-2"
                                            style="width: 70px;">
                                    </div>

                                    <div class="mb-3">
                                        <label for="productDetailNote" class="form-label fw-bold">Note:</label>
                                        <textarea class="form-control" id="productDetailNote" rows="2"
                                            placeholder="Add a note"></textarea>
                                    </div>

                                    <button id="addToCartDetail" onclick="addToCart()" class="btn w-100"
                                        style="background-color: #916950; color: white;">Add to Cart</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- CHECKOUT MODAL -->
        <div class="modal fade" id="checkoutModal" tabindex="-1" aria-hidden="false">
            <div class="container modal-dialog modal-md modal-dialog-centered">
                <div class="modal-content" style="box-shadow: 1px 1px 2px lightgrey;">
                    <div class="modal-header">
                        <h5 class="modal-title" id="title">Checkout</h5>
                        <button type="button" class="btn-close" id="checkout-close-btn" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="container">
                            <div class="row d-flex align-items-center">
                                <div class="col-6">


                                    <div class="row">
                                        <label for="location">Location: </label>
                                        <textarea name="location" id="location" placeholder="Enter your exact location"
                                            required></textarea>
                                    </div>
                                    <div class="row">
                                        <p id="error" style="color: var(--red);"></p>
                                    </div>
                                    <div class="row">
                                        <button class="btn mt-2" id="checkout-submit-btn"
                                            style="background-color: var(--red); color: white; width: 100px; height: 40px;">Submit</button>
                                    </div>
                                </div>

                                <div class="col-6 text-end">
                                    <img src="images/checkout-image.png" alt="image" width="250" height="auto"
                                        class="img-fluid">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>

    </section>

    <!-- SECTION 4: CONTACT -->
    <section id="contact" class="fade-section">
        <div class="container pt-4">
            <div class="row text-center">
                <h1 class="large">Contact Us</h1>
            </div>
            <div class="row d-flex  align-items-center text-center">

                <div class="col-12 col-md-6 d-flex flex-column gap-3">
                    <div class="first">
                        <a href="#"><i class="bi bi-geo-alt"></i></a>
                        <p class="mb-0">Beirut, Lebanon</p>
                    </div>

                    <div class="sec">
                        <a href="#"><i class="bi bi-whatsapp"></i></a>
                        <p class="mb-0">03 123 456</p>
                    </div>

                    <div class="third">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <p class="0">The Bakery</p>
                    </div>

                </div>
                <div class="col-12 col-md-6">
                    <img src="images/contact-image.png" class="img-fluid" alt="image" width="350" height="auto">
                </div>
            </div>
        </div>
    </section>


    <!-- FOOTER -->
    <footer class="footer">
        <div class="container py-5">
            <div class="row d-flex justify-content-center align-items-center">
                <div class="col">
                    <h1 class="footer-brand"><a href="index.php" style="text-decoration: none; color: black;">The
                            Bakery.</a></h1>
                    <p class="footer-text">A place where you can enjoy delicious savory pastries and baked goods.</p>
                </div>

                <div class="col text-md-end">
                    <p>For more info: <a style="text-decoration: none; color: black;" href="#">thebakery@info.com</a>
                    </p>

                </div>
            </div>

            <hr>
            <div class="copyright text-start">
                © <span id="year"></span> Reem. All rights reserved.
            </div>
        </div>
    </footer>


    <script>
        const year = new Date().getFullYear();
        document.getElementById('year').innerText = year;
    </script>



    <script src="index.js"></script>



</body>

</html>