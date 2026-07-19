<?php
include '../admin_check.php';
include '../db_connect.php';

if (isset($_GET['id'])) {
    $product_id = intval($_GET['id']);

    // Prepare statement to prevent target manipulation injection
    $stmt = mysqli_prepare($conn, "DELETE FROM products WHERE product_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $product_id);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        echo "<script>alert('Product removed successfully.'); window.location='products.php';</script>";
        exit();
    } else {
        mysqli_stmt_close($stmt);
        echo "<script>alert('Failed to remove product.'); window.location='products.php';</script>";
        exit();
    }
} else {
    header("Location: products.php");
    exit();
}
?>