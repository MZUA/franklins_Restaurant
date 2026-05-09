<?php
//session is destroyed and returns back to the index.php
session_start();
session_unset();

session_destroy();

header("Location: index.php");
?>