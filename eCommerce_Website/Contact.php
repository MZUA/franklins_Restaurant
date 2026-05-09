<!DOCTYPE html>
<html lang="en">

<?php
session_start();
include "connection.php"
    ?>



<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact Us</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400..800;1,400..800&display=swap"
        rel="stylesheet">
</head>

<!--https://www.tutorialrepublic.com/twitter-bootstrap-tutorial/-->

<body>
    <!--Container for the navbar, ensures it covers the full width-->
    <div class="container-fluid">
        <!--Responsive Hamburger navbar header class using bootstrap styles-->

        <nav class="navbar navbar-expand-md navbar-light border-danger border-bottom border-3 bg-white">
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
                        <a href="index.php" class="nav-link">Home</a>
                    </li>
                    <li>
                        <a href="menu.php" class="nav-link">Menu</a>
                    </li>
                    <li>
                        <a href="About.php" class="nav-link">About Us</a>
                    </li>
                    <li>
                        <!--The current Active Page-->
                        <a href="Contact.php" class="nav-link active">Contact</a>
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
                                     <?php echo $basket_count; ?>
                                 </span>
                             </a>
                         </li>
                        <li>
                            <a href="logout.php" class="btn border-danger m-1"
                                style="font-size: 150%; font-family: 'EB Garamond', serif;">Logout</a>
                        </li>
                        <?php //if The user is not logged in, then present the Login and sign up buttons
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


    <!-- https://getbootstrap.com/docs/5.3/forms/overview/ -->
    <!-- only inputs needed is an email and the comment the user would like to give -->

    <div class="container pb-5 mb-5 text-light">
        <h1 class="text-center text-dark pt-5 mt-5" style="font-weight: bold;">Contact Us</h1>

        <form>
            <div class="container bg-danger" style="margin-top: 40px;">
                <div class="mb-3">
                    <label for="InputEmail" class="form-label pt-2 text-uppercase"><strong>Email
                            address</strong></label>
                    <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                    <div id="emailHelp" class="form-text text-light">We'll never share your email with anyone else.
                    </div>
                </div>
                <div class="mb-3">
                    <label for="comment">Comments:</label>
                    <textarea class="form-control" rows="5" id="comment" name="text"></textarea>
                </div>

                <button type="submit" class="btn btn-primary mb-3">Submit</button>
            </div>
        </form>

    </div>







    <footer class=" text-light py-4" style="background-color:red;">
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

    <!-- Your additional scripts go here -->

</body>

</html>