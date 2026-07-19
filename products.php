<?php
include '../admin_check.php';
include '../db_connect.php'; // adjusting path to reach root database file
include '../header.php';
include '../navbar.php';

$sql = "SELECT * FROM products ORDER BY product_id DESC";
$result = mysqli_query($conn, $sql);
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Manage Shop Products</h2>
        <a href="add_product.php" class="btn btn-primary">+ Add New Product</a>
    </div>

    <div class="card shadow border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-3">ID</th>
                            <th>Product Name</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Description</th>
                            <th class="text-center pe-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($result) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td class="ps-3"><?php echo $row['product_id']; ?></td>
                                    <td class="fw-bold"><?php echo htmlspecialchars($row['product_name']); ?></td>
                                    <td class="text-primary">₱<?php echo number_format($row['price'], 2); ?></td>
                                    <td><?php echo $row['stock']; ?></td>
                                    <td><small class="text-muted text-truncate d-inline-block" style="max-width: 250px;"><?php echo htmlspecialchars($row['description']); ?></small></td>
                                    <td class="text-center pe-3">
                                        <a href="edit_product.php?id=<?php echo $row['product_id']; ?>" class="btn btn-sm btn-outline-secondary me-1">Edit</a>
                                        <a href="delete_product.php?id=<?php echo $row['product_id']; ?>" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Are you sure you want to delete this product? This action cannot be undone.');">
                                            Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No products found in the database.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>