<!DOCTYPE html>
<html lang="en">

<?php
session_start();
include "connection.php";


//initializes the Session basket count if not already set.

if (!isset($_SESSION['basketCount'])) {
$_SESSION["basketCount"] = 0;
}


//initialising Customer ID using session method.
$CustID = $_SESSION['cId'];

//creates the sql statement in order to get the total amount of items in the basket.
$sql = "SELECT fooditem.description, fooditem.price, fooditem.image FROM basket JOIN fooditem ON basket.foodItemID = fooditem.foodItemID WHERE basket.customerID = $CustID;";
$result = $conn->query($sql);
//sets basket count based of number of records that appear
$_SESSION["basketCount"] = $result->num_rows;


    ?>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome To Franklin's</title>
    <!-- Bootstrap & CSS styles-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400..800;1,400..800&display=swap"
        rel="stylesheet">

    <style>
        @font-face {
            font-family: 'Gang Bangers';
            /* Specify the desired font-family name */
            src: url('font/Gang Bangers.ttf') format('truetype');
            font-weight: normal;
            font-style: normal;
        }
    </style>



</head>

<!--https://www.tutorialrepublic.com/twitter-bootstrap-tutorial/-->

<body>

    <!--Container for the navbar, ensures it covers the full width-->
    <div class="container-fluid">
        
         <!--Responsive Hamburger navbar header class using bootstrap styles-->
        <nav class="navbar navbar-expand-md navbar-light border-danger border-bottom border-3 bg-white fixed-top">

            <!-- Image located on the left side of the Navbar, with a link back to the original page-->
            <a href="index.php" class="navbar-brand float-start mx-auto ps-3">
                <img src="\eCommerce_Website\images\franklins_logo_1.png" alt="Franklin's" width="200">
            </a>


            <!--Responsive Hamburger toggle button for smaller screens-->
            <button class="navbar-toggler shadow-none border-0 border-danger" type="button" data-bs-toggle="collapse"
                data-bs-target="#toggleHamburgerMenu" aria-controls="toggleHamburgerMenu" aria-expanded="false"
                aria-lable="ToggleNav">
                
                <!--Toggle Button-->
                <span class="navbar-toggler-icon"></span>
            </button>

            <!--Collapsible menu-->
            <div class="collapse navbar-collapse" id="toggleHamburgerMenu">
                <!--Links to other pages in the menu-->
                
                <ul class="navbar-nav text-center ps-2" style="font-size: 150%; font-family: 'EB Garamond', serif;">
                <!-- Nav bar items are displayed with their respective pages.-->
                    <li>
                        <!--The current Active Page-->
                        <a href="index.php" class="nav-link active">Home</a>
                    </li>
                    <li>
                        <a href="menu.php" class="nav-link">Menu</a>
                    </li>
                    <li>
                        <a href="About.php" class="nav-link">About Us</a>
                    </li>
                    <li>
                        <a href="Contact.php" class="nav-link">Contact</a>
                    </li>
                </ul>
                
                <ul class="navbar-nav ms-auto text-center ">
                    <?php
                    //if the Email and ID are Set after logging in, then proceeed.
                    if (isset($_SESSION['cId']) && isset($_SESSION['cEmail'])) {
                        
                         // basket count is set to the number of items a customer has.
                        $basket_count = $_SESSION["basketCount"];
                        ?>
                        <li>
                            <a href="basket.php" class="btn border-danger m-1"
                                style="font-size: 150%; font-family: 'EB Garamond', serif;">
                                <span><img src="images/Home/navbar/cart-plus.svg" alt="Basket Icon"
                                        class="img-fluid align-content-center" width="30" height="30"
                                        style="fill: red;"></span>
                                <span class="badge bg-danger">
                                    
                                    <?php //basketcount is echoed.
                                     echo $basket_count; ?>
                                </span>
                            </a>
                        </li>
                        <li>
                            <a href="logout.php" class="btn border-danger m-1"
                                style="font-size: 150%; font-family: 'EB Garamond', serif;">Logout</a>
                        </li>
                        <?php
                        //if The user is not logged in, then present the Login and sign up buttons
                    } else { ?>
                        <li>
                            <a href="login.php" class="btn border-danger m-1"
                                style="font-size: 150%; font-family: 'EB Garamond', serif;">Login</a>
                        </li>
                        <li>
                            <a href="register.php" class="btn btn-danger m-1"
                                style="font-size: 150%; font-family: 'EB Garamond', serif;">Sign Up</a>
                        </li>
                    <?php } ?>


                </ul>
            </div>


        </nav>
    </div>



    <!--Carousel content  -->
    <!-- Reference: https://getbootstrap.com/docs/5.0/components/carousel/ -->
    <!-- instead of having one image per slide, i wanted to have 3 images that stack over each other when its in mobile view -->



    <div class="container-lg mt-5 mb-5 pt-5">
        <div id="myCarousel" class="carousel slide" data-bs-ride="carousel">

            <!-- Carousel indicators -->
            <!-- I only need 3 slides hence only 3 index -->

            <ol class="carousel-indicators">
                <li data-bs-target="#myCarousel" data-bs-slide-to="0" class="active"></li>
                <li data-bs-target="#myCarousel" data-bs-slide-to="1"></li>
                <li data-bs-target="#myCarousel" data-bs-slide-to="2"></li>
            </ol>

            <!-- Wrapper for carousel items -->
            <div class="carousel-inner bg-transparent text-center pt-5" style="margin-top: 40px;">


                <!-- Carousel img for Smash Burger-->

                <div class="carousel-item active justify-content">
                    <div class="row mx-auto">
                        <!-- Left img of the carousel img -->
                        <div class="col-12 col-sm-4 pb-4">
                            <img src="/eCommerce_Website/images/Home/home_carousel/burger-title.png"
                                class="d-block img-fluid center shadow" alt="First Image" height="250">
                        </div>
                        <!-- Center img of the carousel img -->
                        <div class="col-12 col-sm-4">
                            <img src="/eCommerce_Website/images/Home/home_carousel/smashburger.png"
                                class="d-block img-fluid center" alt="Second Image" height="250"
                                style="margin-top: 40px;">
                            <a href="menu.php" class="btn btn-danger btn-lg"> ORDER NOW</a>
                        </div>
                        <!-- Right img of the carousel img -->
                        <div class="col-12 col-sm-4 pb-4">
                            <img src="/eCommerce_Website/images/Home/home_carousel/Number1Burger.png"
                                class="d-block img-fluid center shadow" alt="Third Image" height="250">
                        </div>
                    </div>
                </div>

                <!-- 2nd Carousel img for Southern Style Wrap-->

                <div class="carousel-item justify-content">

                    <div class="row mx-auto">
                        <!-- Left img of the carousel img -->
                        <div class="col-12 col-sm-4 pb-4">
                            <img src="/eCommerce_Website/images/Home/home_carousel/Southern-Wrap.png"
                                class="d-block img-fluid center shadow" alt="First Image" height="250">
                        </div>
                        <!-- Center img of the carousel img -->
                        <div class="col-12 col-sm-4">
                            <img src="/eCommerce_Website/images/Home/home_carousel/wrap-2.png"
                                class="d-block img-fluid center pb-4" alt="Second Image" height="250"
                                style=" margin-top: 40px;">
                            <a href="menu.php" class="btn btn-danger btn-lg"> ORDER NOW</a>
                        </div>
                        <!-- Right img of the carousel img -->
                        <div class="col-12 col-sm-4 pb-4">
                            <img src="/eCommerce_Website/images/Home/home_carousel/wrap-info.png"
                                class="d-block img-fluid center shadow" alt="Third Image" height="250">
                        </div>
                    </div>
                </div>

                <!-- 3rd Carousel img for Franklin's Fried Chicken -->

                <div class="carousel-item justify-content">

                    <div class="row mx-auto">
                        <!-- Left img of the carousel img -->
                        <div class="col-12 col-sm-4 pb-4">
                            <img src="/eCommerce_Website/images/Home/home_carousel/OG_Fried_Chicken.png"
                                class="d-block img-fluid center shadow" alt="First Image" height="250">
                        </div>
                        <!-- Main img of the carousel img -->
                        <div class="col-12 col-sm-4 ">
                            <img src="/eCommerce_Website/images/Home/home_carousel/chicken.png"
                                class="d-block img-fluid center pb-5" alt="Second Image" height="250"
                                style=" margin-top: 45px;">
                            <a href="menu.php" class="btn btn-danger btn-lg"> ORDER NOW</a>
                        </div>
                        <!-- Right img of the carousel img -->
                        <div class="col-12 col-sm-4 pb-2">
                            <img src="/eCommerce_Website/images/Home/home_carousel/Established.png"
                                class="d-block img-fluid center shadow" alt="Third Image" height="250">
                        </div>
                    </div>
                </div>

                <!-- Carousel controls -->
                <a class="carousel-control-prev" href="#myCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" style="background-color: #000000"></span>
                </a>
                <a class="carousel-control-next" href="#myCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" style="color: #cc0000; background-color: #000000"></span>
                </a>
            </div>

        </div>
    </div>


    <!-- Menu Section -->

    <div class="container-fluid shadow py-5 mt-5 position-relative p-4" style="background-image: url('images/Home/Menu/chicken.webp');
    height: 600px; background-size: cover; background-position: center; background-repeat: no-repeat;">

        <!-- Make the Image darker than usual so that the contrast is greater -->
        <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(0, 0, 0, 0.6);"></div>

        <!-- Content -->
        <div class="position-relative mt-4 ps-3">
            <!--Title for the container-->
            <h1 class="mb-4 text-light m-3 display-1 "
                style=" text-shadow: 2px 4px 4px rgba(0,0,0,1); font-family: 'Gang Bangers';">
                The CRACK <span style="font-family: arial;">-</span> ing Meal</h1>

            <div class="col-md-5 mt-5 m-3 ">
                <!--Paragraph-->
                <h4 class="mb-3 text-light"
                    style="text-shadow: 2px 4px 4px rgba(0,0,0,1); font-family: 'EB Garamond', serif;">
                    "Franklin has poured his heart and soul into perfecting the perfect fried chicken recipe, ensuring
                    that every bite is a flavorful masterpiece. You won't want to pass up the opportunity to savour the
                    Franklin's famous fried chicken- order and taste the
                    scrumptious perfection for yourself!" </h4>
            </div>
            <!--Call to Action Button to Menu-->
            <a href="menu.php" class="btn btn-danger btn-lg ms-3 mb-2 shadow" style="font-size: 150%; font-family: 'EB Garamond', serif, bold;">Start Ordering</a>
        </div>
    </div>


    <!-- About US Section -->


    <!--Container using Bootstrap styles-->
    <div class="container shadow  mt-5 rounded  p-4" style="max-width:95%; ">
        <div class="row">
            <!--Column within the container to contain the image-->
            <div class="col-md-3 d-flex justify-content-center align-items-center">
                <img src="images/franklins_logo.png" alt="Original Logo" class="img-fluid text-center">
            </div>
            <div class="col-md-9">
                <!--Another Column within the container to contain the main content speaking about the creation of the Restaurant-->
                <h1 class="text-center mb-4 display-1"
                    style=" text-shadow: 2px 4px 4px rgba(0,0,0,0.4); margin-top: 7.5%; font-family: 'Gang Bangers';">
                    How
                    Did It Happen</h1>
                <div class="text-center">
                    <blockquote class="blockquote">
                        <h4 style="font-family: 'EB Garamond', serif;">
                            "Damn right, I built this joint - every inch, every flavour. Franklin's is a heritage, a
                            story built brick by brick. And I'm not going to let someone pull it down because they don't
                            like how another guy talks. We provide pride, resilience, and a taste of victory here, not
                            just meals. So buckle up, 'cause this ain't just fast food - it's a flavour revolution, and
                            we're building it one darn tasty brick at a time."

                        </h4>
                        <footer class="blockquote-footer text-center" style=" font-family: 'EB Garamond', serif;">Franklin Saint</footer>
                    </blockquote>
                </div>
                <div class="text-center">
                    <a href="About.php" class="btn btn-danger btn-lg mb-4" style="font-family: 'EB Garamond', serif;">Find Out More</a>
                </div>
            </div>
        </div>
    </div>

    <!--Another Container to link to the About Us-->
    <div class="container mb-5 mt-5 shadow p-4 text-center" style="max-width: 50%;">
        <h2 class="display-3" style=" text-shadow: 2px 4px 4px rgba(0,0,0,0.4); font-family: 'Gang Bangers';">Contact Us
        </h2>
        <div class="mt-3">
            <h5 style="font-family: 'EB Garamond', serif;">"We appreciate your feedback and inquiries
                at <strong>Franklin's</strong>. We're here to help if you
                have any questions about our delectable menu, want to discuss your dining experience, or have special
                requests. Contact us through one of our designated customer care channels, and our team will ensure that
                your inquiries are answered with swift and personalised attention. Your happiness is our first priority,
                and we eagerly await your feedback.
                Contact us at Franklin's, where your opinion is as important as our great flavours."</h5>
        </div>
        <div class="text-center mt-5">
            <!--Call to Action to navigate to the Contact Page-->
            <a href="Contact.php" class="btn btn-danger btn-lg mb-4" style="font-family: 'EB Garamond', serif;">Contact Us</a>
        </div>


    </div>



    <!--Footer of the Page-->
    <footer class=" text-light py-4" style="background-color:red;">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <p>&copy; 1980 Franklin's. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>












    <!-- Bootstrap JS and Popper.js - required for Bootstrap -->
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"
        integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"
        integrity="sha384-DqZo8e+KanMj5QDft01L1dbTZ+a4iCbU/zUqU3L6rAuwjR8lY6Ff5JtKX4DgPcK"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>

</body>

</html>