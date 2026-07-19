<?php
session_start();
include 'db_connect.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<script>
            alert('Please login first.');
            window.location='login.php';
          </script>";
    exit();
}

// Check if a product ID was passed
if (!isset($_GET['id'])) {
    header("Location: shop.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$product_id = $_GET['id'];

// Check if the product is already in the cart
$check = "SELECT * FROM cart
          WHERE user_id='$user_id'
          AND product_id='$product_id'";

$result = mysqli_query($conn, $check);

if (mysqli_num_rows($result) > 0) {

    // Increase quantity
    $update = "UPDATE cart
               SET quantity = quantity + 1
               WHERE user_id='$user_id'
               AND product_id='$product_id'";

    mysqli_query($conn, $update);

} else {

    // Add new cart item
    $insert = "INSERT INTO cart
               (user_id, product_id, quantity)
               VALUES
               ('$user_id', '$product_id', 1)";

    mysqli_query($conn, $insert);
}

header("Location: cart.php");
exit();
?>