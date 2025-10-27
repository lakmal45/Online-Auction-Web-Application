<?php
include 'db.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM processor WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $processor = $result->fetch_assoc();

        if ($password == $processor['Password']) {
            
            header("Location: payment_processor.php");
            exit();
        } else {
            //echo "<script>alert('Payment processor login'); window.location.href='payment_processor.php';</script>";
            echo "<script>alert('Email or Password incorrect!!'); window.location.href='login_p.html';</script>";
        }
    } else {
        //echo "<script>alert('No account found with that email.'); window.location.href='payment_processor.php';</script>";
        echo "<script>alert('No account found with that email.'); window.location.href='login_p.html';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
