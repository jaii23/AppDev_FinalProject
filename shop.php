<?php
session_start();
include 'db_connect.php';
include 'header.php';
include 'navbar.php';

// Check if an expanded single-product view is requested
if (isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];

    // Secure parameter using a prepared statement
    $stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE product_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $product_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $product = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if ($product) {
        // --- EXPANDED PRODUCT DETAILS VIEW ---
        ?>
        <div class="container my-5">
            <a href="shop.php" class="btn btn-outline-secondary mb-4">&larr; Back to Shop</a>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <img src="product_pics/no-image.png" class="img-fluid rounded shadow" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                </div>
                <div class="col-md-6">
                    <h1 class="mb-2"><?php echo htmlspecialchars($product['product_name']); ?></h1>
                    <h3 class="text-primary mb-3">₱<?php echo number_format($product['price'], 2); ?></h3>
                    <p class="text-muted mb-4"><?php echo htmlspecialchars($product['description']); ?></p>
                    <p><strong>Available Stock:</strong> <?php echo $product['stock']; ?></p>

                    <!-- Add to Cart Form with Quantity Selector -->
                    <form action="add_to_cart.php" method="POST" class="mt-4">
                        <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
                        
                        <div class="mb-3" style="max-width: 150px;">
                            <label for="quantity" class="form-label font-weight-bold">Quantity</label>
                            <input type="number" name="quantity" id="quantity" class="form-control" value="1" min="1" max="<?php echo $product['stock']; ?>" required>
                        </div>

                        <button type="submit" name="add_btn" class="btn btn-warning btn-lg w-100 mt-2">
                            Add to Cart
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <?php
        include 'footer.php';
        exit(); // Stop parsing so it doesn't render the main shop grid below
    } else {
        echo "<div class='container my-5'><div class='alert alert-danger'>Product not found.</div></div>";
    }
}

// --- DEFAULT MAIN SHOP GRID VIEW ---
$sql = "SELECT * FROM products";
$result = mysqli_query($conn, $sql);
$has_products = ($result && mysqli_num_rows($result) > 0);
?>

<div class="container my-5">
    <h1 class="section-title text-center mb-4">Shop Office Equipment</h1>
    
    <div class="row justify-content-center mb-4">
        <div class="col-md-6">
            <input type="text" class="form-control search-input" placeholder="Search office equipment...">
        </div>
    </div>

    <div class="row">
        <!-- LEFT SIDE -->
        <div class="col-lg-3 mb-4">
            <div class="card p-3 shadow-sm border-0 rounded-4">
                <h5 class="fw-bold mb-3 text-dark">Categories</h5>
                <div class="list-group list-group-flush">
                    <a href="#" class="list-group-item list-group-item-action category-link active rounded-3 px-3 py-2 mb-1" data-category="all">All Products</a>
                    <a href="#" class="list-group-item list-group-item-action category-link rounded-3 px-3 py-2 mb-1" data-category="Office Chairs">Office Chairs</a>
                    <a href="#" class="list-group-item list-group-item-action category-link rounded-3 px-3 py-2 mb-1" data-category="Desks">Desks</a>
                    <a href="#" class="list-group-item list-group-item-action category-link rounded-3 px-3 py-2 mb-1" data-category="Storage">Storage</a>
                    <a href="#" class="list-group-item list-group-item-action category-link rounded-3 px-3 py-2" data-category="Accessories">Accessories</a>
                </div>
            </div>
        </div>

        <!-- RIGHT SIDE -->
        <div class="col-lg-9">
            <div class="row g-4 product-grid">
                <?php 
                if ($has_products) {
                    while ($row = mysqli_fetch_assoc($result)) { 
                        $img_src = !empty($row['image']) ? $row['image'] : 'product_pics/no-image.png';
                        ?>
                        <div class="col-md-4 product-item-col" data-name="<?php echo strtolower(htmlspecialchars($row['product_name'])); ?>" data-category="<?php echo htmlspecialchars($row['category']); ?>">
                            <!-- Clickable Product Card -->
                            <div class="card product-card h-100" data-bs-toggle="modal" data-bs-target="#productModal<?php echo $row['product_id']; ?>">
                                <!-- Category Badge -->
                                <?php if (!empty($row['category'])): ?>
                                    <span class="category-badge"><?php echo htmlspecialchars($row['category']); ?></span>
                                <?php endif; ?>
                                
                                <div class="img-wrapper">
                                    <img src="<?php echo htmlspecialchars($img_src); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['product_name']); ?>">
                                </div>
                                
                                <div class="card-body d-flex flex-column p-4">
                                    <h5 class="card-title fw-bold mb-2 text-dark text-truncate"><?php echo htmlspecialchars($row['product_name']); ?></h5>
                                    <p class="card-text text-muted small text-truncate-2 mb-3"><?php echo htmlspecialchars($row['description']); ?></p>
                                    
                                    <div class="mt-auto d-flex align-items-center justify-content-between">
                                        <span class="fs-5 fw-bold text-primary">₱<?php echo number_format($row['price'], 2); ?></span>
                                        
                                        <!-- Stock Status Indicator -->
                                        <?php if ($row['stock'] > 10): ?>
                                            <span class="stock-status-badge stock-instock">In Stock</span>
                                        <?php elseif ($row['stock'] > 0): ?>
                                            <span class="stock-status-badge stock-low">Only <?php echo $row['stock']; ?> Left</span>
                                        <?php else: ?>
                                            <span class="stock-status-badge stock-out">Out of Stock</span>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <button class="btn btn-outline-primary btn-sm w-100 mt-3 rounded-pill fw-semibold">
                                        Quick View
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Modal for details -->
                        <div class="modal fade" id="productModal<?php echo $row['product_id']; ?>" tabindex="-1" aria-labelledby="productModalLabel<?php echo $row['product_id']; ?>" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content border-0">
                                    <div class="modal-header border-0 bg-light py-3 px-4">
                                        <h5 class="modal-title fw-bold text-dark" id="productModalLabel<?php echo $row['product_id']; ?>">Product Details</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <div class="row g-4">
                                            <!-- Left Side: Product Image -->
                                            <div class="col-md-6">
                                                <img src="<?php echo htmlspecialchars($img_src); ?>" class="img-fluid rounded modal-product-img shadow-sm" alt="<?php echo htmlspecialchars($row['product_name']); ?>">
                                            </div>
                                            <!-- Right Side: Details & Cart -->
                                            <div class="col-md-6 d-flex flex-column justify-content-between">
                                                <div>
                                                    <?php if (!empty($row['category'])): ?>
                                                        <span class="badge bg-secondary mb-2 px-3 py-2 rounded-pill"><?php echo htmlspecialchars($row['category']); ?></span>
                                                    <?php endif; ?>
                                                    <h2 class="fw-bold mb-2 text-dark"><?php echo htmlspecialchars($row['product_name']); ?></h2>
                                                    <h3 class="text-primary fw-bold mb-3">₱<?php echo number_format($row['price'], 2); ?></h3>
                                                    
                                                    <hr class="my-3 opacity-10">
                                                    
                                                    <p class="text-muted mb-4"><?php echo htmlspecialchars($row['description']); ?></p>
                                                    
                                                    <div class="mb-4">
                                                        <span class="d-block mb-1 text-secondary small">Availability</span>
                                                        <?php if ($row['stock'] > 10): ?>
                                                            <span class="stock-status-badge stock-instock">In Stock (<?php echo $row['stock']; ?> available)</span>
                                                        <?php elseif ($row['stock'] > 0): ?>
                                                            <span class="stock-status-badge stock-low">Low Stock (<?php echo $row['stock']; ?> left!)</span>
                                                        <?php else: ?>
                                                            <span class="stock-status-badge stock-out">Temporarily Out of Stock</span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>

                                                <!-- Add to Cart Form -->
                                                <form action="add_to_cart.php" method="POST" class="mt-auto">
                                                    <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>">
                                                    
                                                    <?php if ($row['stock'] > 0): ?>
                                                        <div class="row g-2 align-items-center mb-3">
                                                            <div class="col-auto">
                                                                <label for="quantity<?php echo $row['product_id']; ?>" class="col-form-label font-weight-bold text-secondary small">Qty:</label>
                                                            </div>
                                                            <div class="col-4">
                                                                <input type="number" name="quantity" id="quantity<?php echo $row['product_id']; ?>" class="form-control form-control-sm" value="1" min="1" max="<?php echo $row['stock']; ?>" required>
                                                            </div>
                                                        </div>
                                                        <button type="submit" name="add_btn" class="btn btn-add-cart w-100 shadow-sm py-2">
                                                            Add to Cart
                                                        </button>
                                                    <?php else: ?>
                                                        <button type="button" class="btn btn-secondary w-100 py-2" disabled>
                                                            Out of Stock
                                                        </button>
                                                    <?php endif; ?>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php 
                    } 
                } else {
                    // Fallback to sample mockup cards if database has no items or connection is down
                    $sample_products = [
                        [
                            'product_id' => 'sample-1',
                            'product_name' => 'Premium Ergonomic Office Chair',
                            'description' => 'Experience ultimate comfort with our Ergonomic Office Chair. Featuring adjustable lumbar support, breathable high-density mesh back, and 3D adjustable armrests to keep you productive and fatigue-free all day.',
                            'price' => 8499.00,
                            'stock' => 25,
                            'category' => 'Office Chairs',
                            'image' => 'https://images.unsplash.com/photo-1505797149-43b0069ec26b?w=600&auto=format&fit=crop&q=80'
                        ],
                        [
                            'product_id' => 'sample-2',
                            'product_name' => 'Electric Standing Desk',
                            'description' => 'Boost your energy and focus by transitioning between sitting and standing. Equipped with smooth dual-motor height adjustments, a digital memory controller, and a beautiful waterproof mahogany wood finish.',
                            'price' => 14999.00,
                            'stock' => 15,
                            'category' => 'Desks',
                            'image' => 'https://images.unsplash.com/photo-1595515106969-1ce29566ff1c?w=600&auto=format&fit=crop&q=80'
                        ],
                        [
                            'product_id' => 'sample-3',
                            'product_name' => 'Steel Filing Cabinet',
                            'description' => 'Keep your paperwork organized and secure. This heavy-duty steel cabinet features 3 drawers, an integrated locking system, whisper-quiet ball-bearing drawer slides, and an anti-tilt mechanism.',
                            'price' => 4500.00,
                            'stock' => 5,
                            'category' => 'Storage',
                            'image' => 'https://images.unsplash.com/photo-1595428774223-ef52624120d2?w=600&auto=format&fit=crop&q=80'
                        ]
                    ];
                    
                    foreach ($sample_products as $s) {
                        ?>
                        <div class="col-md-4 product-item-col" data-name="<?php echo strtolower(htmlspecialchars($s['product_name'])); ?>" data-category="<?php echo htmlspecialchars($s['category']); ?>">
                            <!-- Clickable Product Card (Sample) -->
                            <div class="card product-card h-100" data-bs-toggle="modal" data-bs-target="#productModal<?php echo $s['product_id']; ?>">
                                <span class="category-badge"><?php echo htmlspecialchars($s['category']); ?></span>
                                
                                <div class="img-wrapper">
                                    <img src="<?php echo htmlspecialchars($s['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($s['product_name']); ?>">
                                </div>
                                
                                <div class="card-body d-flex flex-column p-4">
                                    <h5 class="card-title fw-bold mb-2 text-dark text-truncate"><?php echo htmlspecialchars($s['product_name']); ?> <span class="badge bg-info text-dark" style="font-size:0.65rem !important;">Sample</span></h5>
                                    <p class="card-text text-muted small text-truncate-2 mb-3"><?php echo htmlspecialchars($s['description']); ?></p>
                                    
                                    <div class="mt-auto d-flex align-items-center justify-content-between">
                                        <span class="fs-5 fw-bold text-primary">₱<?php echo number_format($s['price'], 2); ?></span>
                                        
                                        <?php if ($s['stock'] > 10): ?>
                                            <span class="stock-status-badge stock-instock">In Stock</span>
                                        <?php elseif ($s['stock'] > 0): ?>
                                            <span class="stock-status-badge stock-low">Only <?php echo $s['stock']; ?> Left</span>
                                        <?php else: ?>
                                            <span class="stock-status-badge stock-out">Out of Stock</span>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <button class="btn btn-outline-primary btn-sm w-100 mt-3 rounded-pill fw-semibold">
                                        Quick View
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Modal for details (Sample) -->
                        <div class="modal fade" id="productModal<?php echo $s['product_id']; ?>" tabindex="-1" aria-labelledby="productModalLabel<?php echo $s['product_id']; ?>" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content border-0">
                                    <div class="modal-header border-0 bg-light py-3 px-4">
                                        <h5 class="modal-title fw-bold text-dark" id="productModalLabel<?php echo $s['product_id']; ?>">Product Details (Sample)</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <div class="row g-4">
                                            <div class="col-md-6">
                                                <img src="<?php echo htmlspecialchars($s['image']); ?>" class="img-fluid rounded modal-product-img shadow-sm" alt="<?php echo htmlspecialchars($s['product_name']); ?>">
                                            </div>
                                            <div class="col-md-6 d-flex flex-column justify-content-between">
                                                <div>
                                                    <span class="badge bg-secondary mb-2 px-3 py-2 rounded-pill"><?php echo htmlspecialchars($s['category']); ?></span>
                                                    <h2 class="fw-bold mb-2 text-dark"><?php echo htmlspecialchars($s['product_name']); ?></h2>
                                                    <h3 class="text-primary fw-bold mb-3">₱<?php echo number_format($s['price'], 2); ?></h3>
                                                    
                                                    <hr class="my-3 opacity-10">
                                                    
                                                    <p class="text-muted mb-4"><?php echo htmlspecialchars($s['description']); ?></p>
                                                    
                                                    <div class="mb-4">
                                                        <span class="d-block mb-1 text-secondary small">Availability</span>
                                                        <span class="stock-status-badge stock-instock">In Stock (<?php echo $s['stock']; ?> available)</span>
                                                    </div>
                                                </div>

                                                <form action="add_to_cart.php" method="POST" class="mt-auto">
                                                    <input type="hidden" name="product_id" value="1"> <!-- Mock ID for sample -->
                                                    <div class="row g-2 align-items-center mb-3">
                                                        <div class="col-auto">
                                                            <label for="quantity-s-<?php echo $s['product_id']; ?>" class="col-form-label font-weight-bold text-secondary small">Qty:</label>
                                                        </div>
                                                        <div class="col-4">
                                                            <input type="number" name="quantity" id="quantity-s-<?php echo $s['product_id']; ?>" class="form-control form-control-sm" value="1" min="1" max="<?php echo $s['stock']; ?>" required>
                                                        </div>
                                                    </div>
                                                    <button type="submit" name="add_btn" class="btn btn-add-cart w-100 shadow-sm py-2">
                                                        Add to Cart
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                } 
                ?>
            </div>
        </div>
    </div>
</div>

<!-- Client-side Interactive Search & Category Filter Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.querySelector('.search-input');
    const categoryLinks = document.querySelectorAll('.category-link');
    const productItems = document.querySelectorAll('.product-item-col');
    
    if (searchInput) {
        searchInput.addEventListener('input', filterProducts);
    }
    
    categoryLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            categoryLinks.forEach(l => l.classList.remove('active'));
            this.classList.add('active');
            
            filterProducts();
        });
    });

    // Check URL parameter for initial category filtering
    const urlParams = new URLSearchParams(window.location.search);
    const catParam = urlParams.get('category');
    if (catParam) {
        const matchingLink = Array.from(categoryLinks).find(link => 
            link.getAttribute('data-category').toLowerCase().trim() === catParam.toLowerCase().trim()
        );
        if (matchingLink) {
            categoryLinks.forEach(l => l.classList.remove('active'));
            matchingLink.classList.add('active');
        }
    }

    // Run filter initially to process any URL parameters or search state
    filterProducts();

    function filterProducts() {
        const query = searchInput ? searchInput.value.toLowerCase().trim() : '';
        const activeLink = document.querySelector('.category-link.active');
        const category = activeLink ? activeLink.getAttribute('data-category').toLowerCase().trim() : 'all';
        
        productItems.forEach(item => {
            const name = item.getAttribute('data-name');
            const itemCategory = item.getAttribute('data-category').toLowerCase().trim();
            
            const matchesSearch = name.includes(query);
            const matchesCategory = (category === 'all' || itemCategory === category.toLowerCase());
            
            if (matchesSearch && matchesCategory) {
                item.style.display = 'block';
                setTimeout(() => {
                    item.style.opacity = '1';
                }, 10);
            } else {
                item.style.opacity = '0';
                item.style.display = 'none';
            }
        });
    }
});
</script>

<?php include 'footer.php'; ?>