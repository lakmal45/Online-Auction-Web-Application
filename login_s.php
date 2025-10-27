<?php
require 'db.php'; 

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM sellers WHERE email='$email' AND password='$password'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {

    session_start();
    $seller = $result->fetch_assoc();
    
    $_SESSION['seller_id'] = $seller['SellerID'];
    
    header("Location: seller_details.php");
    exit(); 
} else {

    echo "Invalid email or password";
}

$conn->close();
?>
