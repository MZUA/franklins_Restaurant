<!DOCTYPE html>
<html lang="en">



<?php
session_start();

include "connection.php";


if (isset($_SESSION['cId']) && isset($_SESSION['cEmail'])) {

$CustID = $_SESSION['cId'];
$sql = "SELECT fooditem.description, fooditem.price, fooditem.image FROM basket JOIN fooditem ON basket.foodItemID = fooditem.foodItemID WHERE basket.customerID = $CustID;";
$result = $conn->query($sql);

$_SESSION["basketCount"] = $result->num_rows;
}
    ?>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Franklin's Menu</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.18.0/font/bootstrap-icons.css" rel="stylesheet">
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
                    <li>
                        <a href="index.php" class="nav-link">Home</a>
                    </li>
                    <li>
                        <!--The current Active Page-->
                        <a href="menu.php" class="nav-link active">Menu</a>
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
                                    <?php echo $basket_count; //basketcount is echoed. ?>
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


    <!--Chicken category row-->


    <h1 class="text-center display-2 mt-5" style=" font-family: 'EB Garamond', serif;">Chicken</h1>

    <?php
    //select all the items in the category chicken and retrieve their description and price
    $sql = "SELECT fooditem.foodItemID, fooditem.description, fooditem.price, fooditem.image FROM `fooditem` WHERE fooditem.categoryID = 1";
    $result = $conn->query($sql);
    ?>

    <!--Container for the Chicken Row-->
    <div class="container d-flex justify-content-center" style="max-width: 90%;">
        <div class="row">

            <?php
            if ($result->num_rows > 0) {

                while ($row = $result->fetch_assoc()) {

                    ?>

                    <div class="col p-5" style="font-size: 125%; font-family: 'EB Garamond', serif;">
                        <!--creates a card for each item within the category of chicken-->
                        <div class="card shadow text-center d-flex justify-content-center align-content-center "
                            style="width: 18rem; height: 32rem;">
                            <!--Creates the image with the correct image-->
                            <img src="<?php echo $row["image"]; ?>" class="card-img-top img-fluid h-100" alt="Product Image">


                            <div class="card-body d-flex flex-column mt-auto">
                                <!--Creates the description-->
                                <h4 class="card-title ">
                                    <?php echo $row["description"]; ?>
                                </h4>
                                <!--Creates the price description-->
                                <p class="card-text">
                                    <!--Creates the price description-->
                                    <?php echo "Price: £<span style = 'font-weight: bold;'>" . number_format($row["price"], 2) . "</span>"; ?>
                                </p>
                                <?php
                                $fooditem_id = $row["foodItemID"];
                                

                                
                                // if user is logged in, they are allowed to add item to basket.
                                if (isset($_SESSION['cId']) && isset($_SESSION['cEmail'])) {

                                    echo "<a href='add_to_basket.php?item_id=$fooditem_id' class='btn btn-danger'>Add to basket</a>";
                                    
                                } else {//if a user is not logged in and tries to add to basket, they are redirected to the login page.
                                    echo "<a href='login.php' class='btn btn-danger'>Add to basket</a>";
                                }

                                
                                ?>
                            </div>
                        </div>
                    </div>


                    <?php
                }
                ?>

                <?php
            } else {
                // echoes the following if there is no results
                echo "0 results";
            }
            ?>
        </div>
    </div>





    <!--burgers -->




    <h1 class="text-center display-2 m-5" style=" font-family: 'EB Garamond', serif;">Burgers</h1>


    <?php
    //select all the items in the category chicken and retrieve their description and price
    $sql = "SELECT fooditem.foodItemID,fooditem.description, fooditem.price, fooditem.image FROM `fooditem` WHERE fooditem.categoryID = 2";
    $result = $conn->query($sql);
    ?>
    
    <div class="container d-flex justify-content-center" style="max-width: 90%;">
        <div class="row">

            <?php
            if ($result->num_rows > 0) {

                while ($row = $result->fetch_assoc()) {
                    ?>



                    <div class="col p-5" style="font-size: 125%; font-family: 'EB Garamond', serif;">
                        <!--creates a card for each item within the category of burger-->
                        <div class="card shadow text-center  d-flex justify-content-center align-content-center "
                            style="width: 18rem; height:32rem;">
                            <!--Creates the image with the correct image-->
                            <img src="<?php echo $row["image"]; ?>" class="card-img-top img-fluid h-100" alt="Product Image">

                            <div class="card-body d-flex flex-column mt-auto">

                                <!--Creates the description-->
                                <h4 class="card-title">
                                    <?php echo $row["description"]; ?>
                                </h4>
                                <!--Creates the price description-->
                                <p class="card-text">
                                    <?php echo "Price: £<span style = 'font-weight: bold;'>" . number_format($row["price"], 2) . "</span>"; ?>
                                </p>
                                <?php
                                $fooditem_id = $row["foodItemID"];
                                

                                
                                // if user is logged in, will allow them to add item to basket
                                if (isset($_SESSION['cId']) && isset($_SESSION['cEmail'])) {
                                    // if (in_array($fooditem_id, $_SESSION["basket"])) {
                                    //     echo "Item Already in Basket";
                                    // }else{
                                    
                                    // }
                                    echo "<a href='add_to_basket.php?item_id=$fooditem_id' class='btn btn-danger'>Add to basket</a>";
                                } else {//if user is not logged in and the try to add to basket, they will be redirected to login page.
                                    echo "<a href='login.php' class='btn btn-danger'>Add to basket</a>";
                                }

                                
                                ?>

                            </div>
                        </div>
                    </div>


                    <?php
                }
                ?>
                <?php
            } else {
                // echoes the following if there is no results
                echo "0 results";
            }
            ?>
        </div>
    </div>


    <!--Drinks-->


    <h1 class="text-center display-2 m-5" style="font-family: 'EB Garamond', serif;">Drinks</h1>


    <?php
    //select all the items in the category chicken and retrieve their description and price
    $sql = "SELECT fooditem.foodItemID, fooditem.description, fooditem.price, fooditem.image FROM `fooditem` WHERE fooditem.categoryID = 3";
    $result = $conn->query($sql);
    ?>

    <div class="container d-flex justify-content-center" style="max-width: 95%;">
        <div class="row">

            <?php
            if ($result->num_rows > 0) {

                while ($row = $result->fetch_assoc()) {
                    ?>

                    <div class="col p-5" style="font-size: 125%; font-family: 'EB Garamond', serif;">
                        <!--creates a card for each item within the category of burger-->    
                        <div class="card shadow text-center d-flex justify-content-center align-content-center"
                            style="width: 18rem; height: 32rem;">
                            <!--Creates the image with the correct image-->
                            <img src="<?php echo $row["image"]; ?>" class="card-img-top img-fluid h-100" alt="Product Image">


                            <div class="card-body d-flex flex-column mt-auto">

                                <!--Creates the description-->
                                <h4 class="card-title">
                                    <?php echo $row["description"]; ?>
                                </h4>
                                <!--Creates the price description-->
                                <p class="card-text">
                                    <?php echo "Price: £<span style = 'font-weight: bold;'>" . number_format($row["price"], 2) . "</span>"; ?>
                                </p>
                                <?php
                                $fooditem_id = $row["foodItemID"];
                                

                                
                                // if user is logged in, will allow them to add item to basket
                                if (isset($_SESSION['cId']) && isset($_SESSION['cEmail'])) {
                                    // if (in_array($fooditem_id, $_SESSION["basket"])) {
                                    //     echo "Item Already in Basket";
                                    // }else{
                                    // }
                                    echo "<a href='add_to_basket.php?item_id=$fooditem_id' class='btn btn-danger'>Add to basket</a>";

                                } else {//if a user is not logged in and tries to add to basket, they are redirected to the login page.
                                    echo "<a href='login.php' class='btn btn-danger'>Add to basket</a>";
                                }

                                
                                ?>

                            </div>
                        </div>
                    </div>


                    <?php
                }
                ?>
                <?php
            } else {
                // echoes the following if there is no results
                echo "0 results";
            }
            ?>
        </div>
    </div>

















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