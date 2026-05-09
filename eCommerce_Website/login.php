<!DOCTYPE html>
<html lang="en">

<?php
session_start();

include "connection.php"
    ?>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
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
                        <a href="Contact.php" class="nav-link">Contact</a>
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
                            <a href="register.php" class="btn btn-danger m-1"
                                style="font-size: 150%; font-family: 'EB Garamond', serif;">Sign Up</a>
                        </li>
                    <?php } ?>


                </ul>


            </div>


        </nav>
    </div>

    <!-- from:https://getbootstrap.com/docs/4.0/components/forms/  -->
    <div class="container border rounded p-5 mt-5" style="font-size: 150%; font-family: 'EB Garamond', serif;">
        <!-- form created, processes email address and password using the POST method. -->
        <form action="login.php" method="post">

            <h1 class="text-center mt-5">Log In</h1>

            <div class="form-group mt-5">
                <label for="exampleInputEmail1">Email address</label>
                <input type="email" class="form-control " id="exampleInputEmail1" aria-describedby="emailHelp"
                    placeholder="Enter email" name="customerEmail">
                <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone
                    else.</small>
            </div>

            <div class="form-group">
                <label for="exampleInputPassword1">Password</label>
                <input type="password" class="form-control" id="exampleInputPassword1" placeholder="Password"
                    name="password">
            </div>

            <button type="submit" class="btn btn-primary">Login</button>
        </form>
    </div>

    <?php
    //function makes sure that when data is submitted, the given data passed cannot be used to exploit the database.
    if (isset($_POST["customerEmail"]) && isset($_POST["password"])) {
        //function strips the data of any addition slashes or special characters that could be potentially harmful.
        function StripData($data)
        {
            $data = trim($data);
            $data = stripslashes($data);
            $data = htmlspecialchars($data);
            return $data;
        }

        // store the Email and password in variables
        $email = StripData($_POST["customerEmail"]);
        $password = StripData($_POST["password"]);


        // Checks if the variable is empty, if it is, return them back to the login page
    

        if (empty($email)) {
            header("Location: login.php?error=Customer Email is required");
            exit();
        } else if (empty($password)) {
            header("Location: login.php?error=Password is required");
            exit();
        }



        // SQL query to select the records that match the email
        $sql = "SELECT * FROM customer WHERE customerEmail='$email'";

        // Create a connection to the database
        $result = $conn->query($sql);

        // If there are more than 0 rows display them.
        if ($result->num_rows > 0) {
            // Fetch the first row
            $row = $result->fetch_assoc();

            // Verify the password
            if (password_verify($password, $row["customerPassword"])) {
                echo "Logged in";
                // Create session variables for the home page
                $_SESSION["cEmail"] = $row["customerEmail"];
                $_SESSION["cName"] = $row["customerName"];
                $_SESSION["cId"] = $row["customerID"];
                // Redirect to index.php
                header("Location: index.php");
                exit();
            } else {
                // Incorrect password
                header("Location: login.php?error=Incorrect Username or Password");
                exit();
            }
        } else {
            // User not found
            header("Location: login.php?error=Incorrect Username or Password");
            exit();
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