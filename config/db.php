<?php
$conn = new mysqli("localhost","root","","velvet_vogue");
if($conn->connect_error){
    die("DB Connection Failed: " . $conn->connect_error);
}
?>
