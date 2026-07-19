<?php
session_start();
include 'db_connect.php';

// Redirect user to login page if they aren't authenticated
if (!isset($_SESSION['user_id'])) {
    echo "<script>
    alert('Please login first to add items to your cart.');
    window.location='login.php';
    </script>";
    exit();
}

if (isset($_POST['add_btn'])) {
    $user_id = $_SESSION['user_id'];
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);

    // 1. Verify that the requested item exists and has sufficient stock
    $prod_query = mysqli_prepare($conn, "SELECT stock FROM products WHERE product_id = ?");
    mysqli_stmt_bind_param($prod_query, "i", $product_id);
    mysqli_stmt_execute($prod_query);
    $prod_res = mysqli_stmt_get_result($prod_query);
    $product = mysqli_fetch_assoc($prod_res);
    mysqli_stmt_close($prod_query);

    if (!$product || $quantity > $product['stock']) {
        echo "<script>alert('Invalid quantity or item out of stock.'); window.history.back();</script>";
        exit();
    }

    // 2. Check if this product is already in the user's cart
    $check_query = mysqli_prepare($conn, "SELECT cart_id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
    mysqli_stmt_bind_param($check_query, "ii", $user_id, $product_id);
    mysqli_stmt_execute($check_query);
    $check_res = mysqli_stmt_get_result($check_query);
    $cart_item = mysqli_fetch_assoc($check_res);
    mysqli_stmt_close($check_query);

    if ($cart_item) {
        // Product exists in cart: calculate total and update quantity
        $new_quantity = $cart_item['quantity'] + $quantity;
        
        if ($new_quantity > $product['stock']) {
            $new_quantity = $product['stock']; // Cap it at total available stock
        }

        $update_stmt = mysqli_prepare($conn, "UPDATE cart SET quantity = ? WHERE cart_id = ?");
        mysqli_stmt_bind_param($update_stmt, "ii", $new_quantity, $cart_item['cart_id']);
        mysqli_stmt_execute($update_stmt);
        mysqli_stmt_close($update_stmt);
    } else {
        // Product is new to the cart: run a standard insertion
        $insert_stmt = mysqli_prepare($conn, "INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($insert_stmt, "iii", $user_id, $product_id, $quantity);
        mysqli_stmt_execute($insert_stmt);
        mysqli_stmt_close($insert_stmt);
    }

    echo "<script>
    alert('Product successfully added to cart!');
    window.location='shop.php';
    </script>";
    exit();
} else {
    header("Location: shop.php");
    exit();
}
?>