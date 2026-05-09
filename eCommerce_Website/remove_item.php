<?php
session_start();
include "connection.php";

?>


<?php 
//checks if the basketID is set
if (isset($_GET['basket_id'])) {
    //initialises variable basked id for upcoming sql statement
    $basket_id = $_GET['basket_id'];
    //deletes item based off the basketID
    $sql = "DELETE FROM basket WHERE basketID = $basket_id";
    
    //retuns back to the basket.php after the item is deleted.
    if ($conn->query($sql) === TRUE) {
        echo "Record deleted successfully";
        header("Location: basket.php");
      } else {
        echo "Error deleting record: " . $conn->error;
      }
}



?>