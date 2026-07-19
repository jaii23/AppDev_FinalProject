<?php
include '../admin_check.php';
include '../db_connect.php';
include '../header.php';
include '../navbar.php';

// Fetch metrics for the dashboard
$total_products = 0;
$low_stock = 0;
$out_of_stock = 0;
$total_users = 0;

// Total Products count
if ($res = mysqli_query($conn, "SELECT COUNT(*) as count FROM products")) {
    $row = mysqli_fetch_assoc($res);
    $total_products = $row['count'];
}

// Low Stock (stock <= 5 but > 0)
if ($res = mysqli_query($conn, "SELECT COUNT(*) as count FROM products WHERE stock <= 5 AND stock > 0")) {
    $row = mysqli_fetch_assoc($res);
    $low_stock = $row['count'];
}

// Out of Stock (stock = 0)
if ($res = mysqli_query($conn, "SELECT COUNT(*) as count FROM products WHERE stock = 0")) {
    $row = mysqli_fetch_assoc($res);
    $out_of_stock = $row['count'];
}

// Total Users
if ($res = mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE role = 'user'")) {
    $row = mysqli_fetch_assoc($res);
    $total_users = $row['count'];
}
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
        <div>
            <h1 class="fw-bold text-dark mb-0">Admin Control Center</h1>
            <p class="text-secondary mb-0">Welcome back, Administrator. Here is a summary of the shop metrics.</p>
        </div>
        <div class="text-secondary small">
            Server Time: <?php echo date('F j, Y - g:i A'); ?>
        </div>
    </div>

    <!-- Analytics Dashboard Cards -->
    <div class="row g-4 mb-5">
        <!-- Metric 1: Total Products -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 rounded-4" style="background: linear-gradient(135deg, #1f3a5f, #2b4f80); color: white;">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-white text-dark rounded-pill px-3">Inventory</span>
                        </div>
                        <h6 class="fw-semibold text-white-50 mb-1">Total Products</h6>
                        <h2 class="fw-bold mb-0"><?php echo $total_products; ?></h2>
                    </div>
                    <div class="mt-4">
                        <a href="products.php" class="btn btn-sm btn-light w-100 rounded-pill fw-semibold py-2">Manage Catalog &rarr;</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Metric 2: Low Stock Alerts -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 rounded-4" style="background: linear-gradient(135deg, #f57f17, #fbc02d); color: white;">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-white text-warning rounded-pill px-3">Attention</span>
                        </div>
                        <h6 class="fw-semibold text-white-50 mb-1">Low Stock Alert</h6>
                        <h2 class="fw-bold mb-0"><?php echo $low_stock; ?></h2>
                    </div>
                    <div class="mt-4">
                        <a href="products.php" class="btn btn-sm btn-light w-100 rounded-pill fw-semibold py-2 text-warning">Restock Items</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Metric 3: Out of Stock -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 rounded-4" style="background: linear-gradient(135deg, #c62828, #e53935); color: white;">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-white text-danger rounded-pill px-3">Critical</span>
                        </div>
                        <h6 class="fw-semibold text-white-50 mb-1">Out of Stock</h6>
                        <h2 class="fw-bold mb-0"><?php echo $out_of_stock; ?></h2>
                    </div>
                    <div class="mt-4">
                        <a href="products.php" class="btn btn-sm btn-light w-100 rounded-pill fw-semibold py-2 text-danger">Replenish Now</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Metric 4: Registered Users -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 rounded-4" style="background: linear-gradient(135deg, #2e7d32, #43a047); color: white;">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-white text-success rounded-pill px-3">Accounts</span>
                        </div>
                        <h6 class="fw-semibold text-white-50 mb-1">Total Users</h6>
                        <h2 class="fw-bold mb-0"><?php echo $total_users; ?></h2>
                    </div>
                    <div class="mt-4">
                        <button class="btn btn-sm btn-light w-100 rounded-pill fw-semibold py-2 text-success" disabled>Database Users</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions Panel -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <h4 class="fw-bold mb-4">Quick Administrative Actions</h4>
            <div class="row g-3">
                <div class="col-md-4">
                    <a href="add_product.php" class="d-flex align-items-center p-3 border rounded-3 text-decoration-none hover-bg text-dark">
                        <div>
                            <span class="d-block fw-bold">Add Product</span>
                            <small class="text-secondary">Insert name, description, price, and stock.</small>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="products.php" class="d-flex align-items-center p-3 border rounded-3 text-decoration-none hover-bg text-dark">
                        <div>
                            <span class="d-block fw-bold">Edit Catalog</span>
                            <small class="text-secondary">Update prices, stock levels, and info.</small>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="../shop.php" target="_blank" class="d-flex align-items-center p-3 border rounded-3 text-decoration-none hover-bg text-dark">
                        <div>
                            <span class="d-block fw-bold">View Live Shop</span>
                            <small class="text-secondary">See how catalog looks to customers.</small>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.hover-bg {
    transition: all 0.2s ease;
}
.hover-bg:hover {
    background-color: #f8fafc;
    border-color: #1f3a5f !important;
}
</style>

<?php include '../footer.php'; ?>