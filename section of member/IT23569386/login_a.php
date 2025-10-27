<?php
include 'db.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admin WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();

        if ($password == $admin['password']) {

            header("Location: admin.php");
            exit();
        } else {
            echo "<script>alert('admin login'); window.location.href='admin.php';</script>";
        }
    } else {
        echo "<script>alert('No account found with that email.'); window.location.href='admin.php';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
