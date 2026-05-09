<?php
session_start();
include "connection.php";



$CustID = $_SESSION['cId'];

$sql = "SELECT fooditem.description, fooditem.price, fooditem.image, basket.basketID FROM basket JOIN fooditem ON basket.foodItemID = fooditem.foodItemID WHERE basket.customerID = $CustID;";

$result1 = $conn->query($sql);

$_SESSION["basketCount"] = $result1->num_rows;


?>

<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Your Basket</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.18.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400..800;1,400..800&display=swap"
        rel="stylesheet">
</head>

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
                                    <?php echo $basket_count;  //basketcount is echoed.?>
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

    



    <body>


    <div class="container">
            <h1 class="text-center display-2 mt-5" style="font-family: 'EB Garamond', serif;">Basket</h1>

            <div class="row row-cols-1 row-cols-md-3 g-4">

                <?php


                $result = $conn->query($sql);


                //variable to hold the total amount of the food
                $total = 0;

                // Display the items in the basket
                while ($row = $result->fetch_assoc()) {
                    
                    // adds onto the total while it iterates through the while loop
                    $total += $row['price'];
                    ?>
                    <!--creation of the card style-->
                    <!--reference: https://www.tutorialrepublic.com/twitter-bootstrap-tutorial/bootstrap-cards.php-->
                    
                    <div class=" card border">
                        <div class="col-md-4">
                            <!--showcases the image of the relevent row-->
                            <img src="<?php echo $row["image"]; ?>" class="card-img-top img-fluid rounded-start"
                                alt="Image Of Item" style="">

                        </div>

                    </div>
                    <div class="col-md-8">
                        <!--showcases the image of the relevent row-->
                        <div class="card-body">
                            <h5 class="card-title">
                                <?php echo $row['description']; ?>
                            </h5>
                            <p class="card-text mx-auto">
                                <?php echo "Price: £<span style = 'font-weight: bold;'>" . number_format($row["price"], 2) . "</span>"; ?>
                            </p>

                            <!--creates a variable so that it can be removed when running through remove_item.php-->
                            <?php $basketId = $row['basketID']; ?>
                            <div class="card-footer">
                                <?php echo "<a href='remove_item.php?basket_id=$basketId' class='btn btn-danger'>Remove from Basket</a>" ?>

                            </div>

                        </div>
                    </div>


                    

                    <?php


                    
                }
                


                ?>
            </div>
            <div class="mt-3 text-end">
                <!--Displays total amount of the basket -->
                <h4>Total: £
                    <?php echo number_format($total, 2); ?>
                </h4>
            </div>
        </div>




    </body>

</html>