<?php
include 'db.php';
session_start(); 

if (!isset($_SESSION['seller_id'])) {
    echo "<script>alert('Please login first.'); window.location.href='login_s.html';</script>";
    exit();
}

$productID = isset($_GET['id']) ? intval($_GET['id']) : 0;
$productType = isset($_GET['type']) ? $_GET['type'] : '';

if ($productID && $productType) {
    
    if ($productType === 'phones') {
        $sql = "DELETE FROM phones WHERE PhoneID = ? AND SellerID = ?";
    } elseif ($productType === 'laptops') {
        $sql = "DELETE FROM laptops WHERE LaptopID = ? AND SellerID = ?";
    } elseif ($productType === 'cameras') {
        $sql = "DELETE FROM cameras WHERE CameraID = ? AND SellerID = ?";
    } elseif ($productType === 'speakers') {
        $sql = "DELETE FROM speakers WHERE SpeakerID = ? AND SellerID = ?";
    } elseif ($productType === 'watches') {
        $sql = "DELETE FROM watches WHERE WatchID = ? AND SellerID = ?";
    } elseif ($productType === 'laptop_accessories') {
        $sql = "DELETE FROM laptop_accessories WHERE AccessoryID = ? AND SellerID = ?";
    } else {
        echo "<script>alert('Invalid product type!'); window.location.href='seller_products.php';</script>";
        exit();
    }

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $productID, $_SESSION['seller_id']);
    
    if ($stmt->execute()) {
        echo "<script>alert('Product deleted successfully!'); window.location.href='seller_products.php';</script>";
    } else {
        echo "<script>alert('Error deleting product!'); window.location.href='seller_products.php';</script>";
    }
    
    $stmt->close();
} else {
    echo "<script>alert('Invalid product information!'); window.location.href='seller_products.php';</script>";
}

$conn->close();
?>
