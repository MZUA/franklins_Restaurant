<!DOCTYPE html>
<html lang="en">

<?php
session_start();
include "connection.php"
    
?>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400..800;1,400..800&display=swap"
        rel="stylesheet">
</head>

<body>
    <div class="container-fluid">
        <nav class="navbar navbar-expand-md navbar-light border-danger border-bottom border-3 bg-white">
            <a href="index.php" class="navbar-brand float-start mx-auto ps-3">
                <img src="\eCommerce_Website\images\franklins_logo_1.png" alt="Franklin's" width="200">
            </a>

            <button class="navbar-toggler shadow-none border-0 border-danger" type="button" data-bs-toggle="collapse"
                data-bs-target="#toggleHamburgerMenu" aria-controls="toggleHamburgerMenu" aria-expanded="false"
                aria-lable="ToggleNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="toggleHamburgerMenu">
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
                        <a href="Contact.php" class="nav-link active">Contact</a>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto text-center ">
                    <?php
                    if (isset($_SESSION['cId']) && isset($_SESSION['cEmail'])) {
                        ?>
                        <li>
                            <a href="logout.php" class="btn border-danger m-1"
                                style="font-size: 150%; font-family: 'EB Garamond', serif;">Logout</a>
                        </li>
                        <?php
                    } else { ?>
                        <li>
                            <a href="login.php" class="btn border-danger m-1"
                                style="font-size: 150%; font-family: 'EB Garamond', serif;">Login</a>
                        </li>
                    <?php } ?>


                </ul>


            </div>


        </nav>
    </div>


    <div class="container border rounded p-5 mt-5" style="font-size: 150%; font-family: 'EB Garamond', serif;">
    <!-- Create a form with the method post and return it back to register.php-->
        <form action="register.php" method="post">

            <h1 class="text-center"> Register an account</h1>

            
            <div class="form-group mt-5">
                <label for="exampleInputName">Name</label>
                <!-- will be using the 'name' attribute called "customerName" to get the input from user.-->
                <input type="text" class="form-control " id="exampleInputName" placeholder="Enter name"
                    name="customerName">
            </div>


            <div class="form-group mt-2">
                <label for="exampleInputEmail1">Email address</label>
                <!-- will be using the 'name' attribute called "customerEmail" to get the input from user.-->
                <input type="email" class="form-control " id="exampleInputEmail1" aria-describedby="emailHelp"
                    placeholder="Enter email" name="customerEmail">
                <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone
                    else.</small>
            </div>

            <div class="form-group mt-1">
                <label for="exampleInputPassword1">Password</label>
                <!-- will be using the 'name' attribute called "password" to get the input from user.-->
                <input type="password" class="form-control" id="exampleInputPassword1" placeholder="Password"
                    name="password">
            </div>


            <div class="form-group mt-2 mb-4">
                <label for="exampleInputNumber">Phone Numbers</label>
                <!-- will be using the 'name' attribute called "customerPN" to get the input from user.-->
                <input type="text" class="form-control " id="exampleInputNumber" placeholder="Enter Phone Number"
                    name="customerPN">
            </div>
            
            <!-- Button will submit this form as a POST request -->
            <button type="submit" class="btn btn-primary">Sign Up</button>
        </form>
    </div>


    <?php

    //uses superglobald $_SERVER to recieve the request from the form above.
    if ($_SERVER['REQUEST_METHOD'] == "POST") {

        //function created to strip the data of any special characters to prevent any errors or hackers.
        function StripData($data)
        {
            $data = trim($data);
            $data = stripslashes($data);
            $data = htmlspecialchars($data);
            return $data;
        }

        //Variables are initialised and are recieved from the form
        $custID = NULL;
        $name = StripData($_POST['customerName']);
        $email = StripData($_POST["customerEmail"]);
        $password = StripData($_POST["password"]);
        $phoneNumber = StripData($_POST['customerPN']);
        

        //if one of the fields are empty then it will return back to the register page.

        if (empty($name)) {
            header("Location: register.php?error=Customer Name is required");
            exit();
        } else if (empty($password)) {
            header("Location: register.php?error=Password is required");
            exit();
        }
        if (empty($email)) {
            header("Location: register.php?error=Customer Email is required");
            exit();
        } else if (empty($phoneNumber)) {
            header("Location: register.php?error=Phone Number is required");
            exit();
        }


        //password becomes hashed
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        //sql insertion statement made into the customer table.

        $sql = "insert into customer (customerID, customerName, customerEmail, customerPassword, customerPhoneNumber) values ('$custID', '$name', '$email', '$hashedPassword', '$phoneNumber')";

        //logic operation which executes if connection is established, else it echos an error.
        if ($conn->query($sql) === TRUE) {
            echo "New Account has been created";
            exit();
        } else {
            echo "Error: " . $sql . " <br> " . $conn->error;
        }

    }
    ?>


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