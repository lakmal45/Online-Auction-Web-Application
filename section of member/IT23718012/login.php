<?php
include 'db.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if ($password == $user['password']) {

            header("Location: index_b.php");
            exit();
        } else {
            echo "<script>alert('Incorrect password. Please try again.'); window.location.href='index_b.php';</script>";
        }
    } else {
        echo "<script>alert('No account found with that email.'); window.location.href='index_b.php';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
