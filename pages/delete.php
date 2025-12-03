<?php
include "../config/db.php";
$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM address WHERE id = $id");
echo "<script>alert('Record Deleted Successfully!'); window.location='index.php';</script>";
?>
