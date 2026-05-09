<!DOCTYPE html>
<html lang="en">

<?php
session_start();
include "connection.php"
    ?>

<!-- Complete -->

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About Franklin's</title>
    <!-- Bootstrap CSS -->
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
                    <li>
                        <a href="index.php" class="nav-link">Home</a>
                    </li>
                    <li>
                        <a href="menu.php" class="nav-link">Menu</a>
                    </li>
                    <li>
                        <!--The current Active Page-->
                        <a href="About.php" class="nav-link active">About Us</a>
                    </li>
                    <li>
                        <a href="Contact.php" class="nav-link">Contact</a>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto text-center">
                    <?php
                    if (isset($_SESSION['cId']) && isset($_SESSION['cEmail'])) {
                         
                        // Display the basket icon with the number of items
                         $basket_count = $_SESSION["basketCount"];
                         ?>
                         <li>
                             <a href="basket.php" class="btn border-danger m-1"
                                 style="font-size: 150%; font-family: 'EB Garamond', serif;">
                                 <span><img src="images/Home/navbar/cart-plus.svg" alt="Basket Icon"
                                         class="img-fluid align-content-center" width="30" height="30"
                                         style="fill: red;"></span>
                                 <span class="badge bg-danger">
                                     <?php echo $basket_count; //basketcount is echoed.?>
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

    <div class="container-fluid pt-5 px-0 ">

        <!-- Introduction Section For Users -->
        <h1 class="pt-5 mt-5 text-center text-light display-1 "
            style="background-color: red;text-shadow: 3px 3px black; font-family: 'Gang Bangers';">
            WELCOME TO FRANKLINS</h1>
    </div>


    <div class="container-fluid px-0 text-center position-relative"
        style="background-image: url('images/Home/about_us/losangeles.png'); height: 800px; background-size: cover; background-position: center; background-repeat: no-repeat;">

        <!-- Full-screen shadow overlay -->
        <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(0, 0, 0, 0.6);"></div>

        <!-- Content container -->
        <div class="d-flex justify-content-center align-items-center position-relative h-100"
            style="font-family: 'EB Garamond',serif;">
            <div class="col-md-4 bg-transparent shadow mt-2 text-light">
                <h3>
                    Welcome to Franklin's, where passion for poultry meets culinary craftsmanship! Established
                    in the heart of Los Angeles, our journey began with a simple goal: to redefine fried chicken dining.
                    Founded by Franklin himself, a visionary with a deep love for cooking and a commitment to community,
                    Franklin's is more than a restaurant – it's a culinary haven.
                </h3>
            </div>
        </div>
    </div>

    <!--OurStory/Philosophy Row -->

    <div class="container mt-5 shadow" style="max-width: 90%;">
        <div class="row ">
            <div class="col-lg-4 border border-danger bg-danger text-light py-4">
                <h1 class="text-center"
                    style="text-shadow: 3px 3px black; font-family: 'Gang Bangers';font-size: 66px;">Our Story</h1>
                <h3 class="text-center" style="font-family: 'EB Garamond', serif;">
                    Enter the pages of our narrative to learn about Franklin's culinary experience. Explore the
                    milestones that have fashioned Franklin's into the beloved business that it is today, from humble
                    beginnings to becoming a local sensation.
                </h3>


            </div>

            <div class="col-lg-4 border border-danger d-flex align-items-center justify-content-center">
                <img src="images\franklins_logo.png" alt="1980 Logo" class="img-fluid" width="350px">
            </div>

            <div class="col-lg-4  border border-danger bg-danger text-light py-4">
                <h1 class="text-center display-4" style="text-shadow: 3px 3px black;font-family: 'Gang Bangers';">Our
                    Philosophy</h1>
                <h3 class="text-center" style="font-family: 'EB Garamond', serif;">
                    At Franklin's, we believe in creating an experience rather than merely offering food.
                    Discover our dedication to excellent products, expert preparation, and a welcoming atmosphere that
                    extends beyond our kitchen and into the heart of the neighbourhood.
                </h3>
            </div>



        </div>
    </div>

    <!--MEET FRANKLIN SAINT DIV-->

    <div class="container mt-5 shadow" style="background-color: black; max-width: 97.5%;">
        <div class="row border border-danger">

            <div class="col-lg-8  text-center p-3">

                <h1 class="pt-5 pb-3 text-light display-1"
                    style="text-shadow: 3px 3px grey;font-weight: 400; font-family: 'Gang Bangers'; ">
                    Meet Franklin Saint</h1>

                <h4 class="text-light d-flex justify-content-center align-items-center mt-3"
                    style="font-family: 'EB Garamond', serif;">
                    The man behind the fryer! <br>
                    Franklin's road trip began in the middle of the mayhem of a city rocked by social unrest.
                    Franklin was confronted with the chaotic landscape of a blighted neighbourhood plagued by
                    challenges. Nonetheless, in the middle of tragedy, he recognised
                    an opportunity to change the narrative and create something wonderful for the community.
                    <br><br>
                    Franklin had to deal with the sourcing of quality ingredients, developing his recipes, and meeting
                    the expectations of a wide and discriminating customer base. The restaurant evolved into a haven
                    where culinary brilliance satisfied the community's desire for both food and empowerment.
                </h4>

            </div>

            <div class="col-lg-4 d-flex justify-content-center align-items-center ">
                <img class="rounded-circle img-fluid h-75" src="images/About/snowfall.png" alt="Franklin Saint">

            </div>

        </div>
    </div>


    <!--Community DIV -->

    <div class="container mt-5 mx-auto " style="max-width: 90%;">
        <div class="row justify-content-center shadow">
            <!--Column within the row for the image-->
            <div class="col-lg-4  d-flex justify-content-center align-items-center">
                <img src="images/About/Fried-Chicken-14.webp" alt="Fried Chicken" class="img-fluid">

            </div>
            <!--Column within the Row for the title and descriptions-->
            <div class="col-lg-8 p-2">
                <h2 class="text-center mt-5 display-3"
                    style="text-shadow: 2px 4px 4px rgba(0,0,0,0.4); font-family: 'Gang Bangers';">
                    Community Upliftment
                    Through Cuisine</h2>
                <h3 class="text-center" style="font-family: 'EB Garamond', serif;">
                    <br>
                    Franklin's trials weren't just personal; they were intertwined with the challenges faced by the
                    community. Franklin's became more than just a restaurant; it became a symbol of hope
                    and upliftment. <br>
                    <br>
                    Through employment opportunities, community initiatives, and a commitment to
                    social
                    responsibility, Franklin aimed to create positive change, one dish at a time.
                </h3>

            </div>

        </div>
    </div>

    <div>
        <!--Restaurant future DIV-->
        <div class="container mt-5">
            <div class="row">
                <div class="text-center p-3 shadow">
                    <h2 style="font-size:60px; text-shadow: 2px 4px 4px rgba(0,0,0,0.4); font-family: 'Gang Bangers';">
                        The Restaurant Way Forward</h2>


                    <h3 style="font-family: 'EB Garamond', serif;">
                        Franklin's path, distinguished by perseverance, ingenuity, and a desire for culinary perfection,
                        serves as an inspiration to our company. <br> Join us at Franklin's where every dish tells a
                        narrative of victory over hardship and every meal exemplifies the unwavering spirit that created
                        our founder's career in the restaurant industry.
                    </h3>

                </div>

            </div>
        </div>

    </div>

    <!--Footer of the Page-->
    <footer class=" text-light py-4 mt-5" style="background-color:red; ">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <p>&copy; 1980 Franklin's. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>


    <!-- Bootstrap JS and Popper.js (required for Bootstrap) -->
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