<?php
$servername = "localhost";
$username   = "root";        // change if you have another username
$password   = "";            // enter your password if set
$dbname     = "task";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    echo (" Connection failed: " . mysqli_connect_error());
}

 //echo "✅ Database connected successfully!";
?>
