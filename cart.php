<?php
include 'session_check.php';
include 'db_connect.php';
include 'header.php';
include 'navbar.php';

$user_id = $_SESSION['user_id'];

$sql = "SELECT cart.cart_id,
               cart.quantity,
               products.product_name,
               products.price
        FROM cart
        INNER JOIN products
        ON cart.product_id = products.product_id
        WHERE cart.user_id='$user_id'";

$result = mysqli_query($conn, $sql);
?>

<div class="container my-5">

<h2 class="mb-4">
    My Shopping Cart
</h2>

<table class="table table-bordered">

<tr>

<th>Product</th>

<th>Price</th>

<th>Quantity</th>

<th>Total</th>

</tr>

<?php

$grandTotal = 0;

while($row = mysqli_fetch_assoc($result))
{

$total = $row['price'] * $row['quantity'];

$grandTotal += $total;

?>

<tr>

<td>
<?php echo htmlspecialchars($row['product_name']); ?>
</td>

<td>
₱<?php echo number_format($row['price'],2); ?>
</td>

<td>
<?php echo $row['quantity']; ?>
</td>

<td>
₱<?php echo number_format($total,2); ?>
</td>

</tr>

<?php } ?>

<tr>

<td colspan="3" class="text-end fw-bold">

Grand Total

</td>

<td class="fw-bold">

₱<?php echo number_format($grandTotal,2); ?>

</td>

</tr>

</table>

<a
href="checkout.php"
class="btn btn-success">

Proceed to Checkout

</a>

</div>

<?php include 'footer.php'; ?>