
<?php
session_start();
include "connection.php";

?>



<?php
// Check if the item_id is provided
if (isset($_GET['item_id'])) {
    //gets the item id from search and stores in variable
    $item_id = $_GET['item_id'];
    

        // Initializes variables
        $_SESSION['basket'][] = $item_id;
        $baskID = NULL;
        $custID = $_SESSION['cId'];
        //creates a sql query to execute
        $sql = "INSERT INTO basket (basketID, quantity, extraNotes, customerID, foodItemID) values ('$baskID', 1 , NULL, '$custID', '$item_id')";

        
        if ($conn->query($sql) === TRUE) {
            //executes the query and returns back to the menu to add another item to basket.
            header("Location: menu.php");
            exit();
        } else {
            echo "Error: " . $sql . " <br> " . $conn->error;
        }


    
    
} else {
    // Redirect if item_id is not provided
    header("Location: menu.php");
    exit();
}
 
?>
    

