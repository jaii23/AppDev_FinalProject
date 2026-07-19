<?php
include '../admin_check.php';
include '../db_connect.php';
include '../header.php';
include '../navbar.php';

$error_message = "";

if (!isset($_GET['id'])) {
    header("Location: products.php");
    exit();
}

$id = intval($_GET['id']);

// Fetch active product details
$stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE product_id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$product) {
    echo "<script>
            alert('Product not found!');
            window.location='products.php';
          </script>";
    exit();
}

// Handle Form Submission (POST)
if (isset($_POST['update_product'])) {
    $product_name = trim($_POST['product_name']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $category = trim($_POST['category']);
    $image_path = $product['image']; // Default to keeping the old image

    // Image Upload Handling
    if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
        $file_name = $_FILES['image']['name'];
        $file_size = $_FILES['image']['size'];
        $file_tmp = $_FILES['image']['tmp_name'];
        
        $temp_ext = explode('.', $file_name);
        $file_ext = strtolower(end($temp_ext));
        $allowed_extensions = array("jpg", "jpeg", "png", "webp", "gif");

        if (!in_array($file_ext, $allowed_extensions)) {
            $error_message = "Invalid file type. Only JPG, JPEG, PNG, WEBP, and GIF are allowed.";
        } elseif ($file_size > 5 * 1024 * 1024) { // 5MB limit
            $error_message = "File size must be under 5MB.";
        } else {
            // Generate a unique filename
            $new_filename = uniqid('prod_', true) . '.' . $file_ext;
            $upload_dir = '../product_pics/';
            
            // Ensure folder exists
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $dest_path = $upload_dir . $new_filename;

            if (move_uploaded_file($file_tmp, $dest_path)) {
                // Delete old image file if it exists and is not the default
                if (!empty($product['image']) && file_exists('../' . $product['image'])) {
                    // Check that it's in the product_pics directory to avoid accidental root file deletions
                    if (strpos($product['image'], 'product_pics/') === 0) {
                        unlink('../' . $product['image']);
                    }
                }
                // Store the relative path in database
                $image_path = 'product_pics/' . $new_filename;
            } else {
                $error_message = "Failed to upload new image to destination folder.";
            }
        }
    }

    if (empty($error_message)) {
        if (empty($product_name) || empty($category) || $price < 0 || $stock < 0) {
            $error_message = "Please fill in all fields with valid values.";
        } else {
            // Prepare statement to avoid SQL injection
            $update_stmt = mysqli_prepare($conn, "
                UPDATE products 
                SET product_name = ?, description = ?, price = ?, stock = ?, category = ?, image = ? 
                WHERE product_id = ?
            ");
            mysqli_stmt_bind_param($update_stmt, "ssdissi", $product_name, $description, $price, $stock, $category, $image_path, $id);

            if (mysqli_stmt_execute($update_stmt)) {
                mysqli_stmt_close($update_stmt);
                echo "<script>
                        alert('Product Updated Successfully!');
                        window.location='products.php';
                      </script>";
                exit();
            } else {
                $error_message = "Database execution error: " . mysqli_error($conn);
                mysqli_stmt_close($update_stmt);
            }
        }
    }
}
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-5">
                    
                    <div class="d-flex align-items-center mb-4">
                        <a href="products.php" class="btn btn-outline-secondary btn-sm me-3 rounded-circle" style="width: 38px; height: 38px; line-height: 24px;">&larr;</a>
                        <h2 class="fw-bold text-dark mb-0">Edit Product</h2>
                    </div>

                    <?php if (!empty($error_message)): ?>
                        <div class="alert alert-danger shadow-sm rounded-3 mb-4" role="alert">
                            ⚠️ <?php echo htmlspecialchars($error_message); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                        
                        <!-- Product Name -->
                        <div class="mb-4">
                            <label for="product_name" class="form-label fw-semibold text-secondary">Product Name</label>
                            <input type="text" name="product_name" id="product_name" class="form-control py-2.5 rounded-3" 
                                   value="<?php echo htmlspecialchars($product['product_name']); ?>" required>
                            <div class="invalid-feedback">Please provide a product name.</div>
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <label for="description" class="form-label fw-semibold text-secondary">Description</label>
                            <textarea name="description" id="description" class="form-control rounded-3" rows="4" 
                                      required><?php echo htmlspecialchars($product['description']); ?></textarea>
                            <div class="invalid-feedback">Please write a short description.</div>
                        </div>

                        <div class="row g-3 mb-4">
                            <!-- Price -->
                            <div class="col-sm-6">
                                <label for="price" class="form-label fw-semibold text-secondary">Price (₱)</label>
                                <div class="input-group">
                                    <span class="input-group-text rounded-start-3 bg-light">₱</span>
                                    <input type="number" name="price" id="price" class="form-control py-2.5 rounded-end-3" 
                                           step="0.01" min="0" value="<?php echo htmlspecialchars($product['price']); ?>" required>
                                    <div class="invalid-feedback">Please enter a valid price.</div>
                                </div>
                            </div>

                            <!-- Stock -->
                            <div class="col-sm-6">
                                <label for="stock" class="form-label fw-semibold text-secondary">Stock Quantity</label>
                                <input type="number" name="stock" id="stock" class="form-control py-2.5 rounded-3" 
                                       min="0" value="<?php echo htmlspecialchars($product['stock']); ?>" required>
                                <div class="invalid-feedback">Please specify the stock count.</div>
                            </div>
                        </div>

                        <!-- Category & Image Upload -->
                        <div class="row g-3 mb-5">
                            <!-- Category -->
                            <div class="col-sm-6">
                                <label for="category" class="form-label fw-semibold text-secondary">Category</label>
                                <select name="category" id="category" class="form-select py-2.5 rounded-3" required>
                                    <option value="Office Chairs" <?php if($product['category'] == "Office Chairs") echo "selected"; ?>>Office Chairs</option>
                                    <option value="Desks" <?php if($product['category'] == "Desks") echo "selected"; ?>>Desks</option>
                                    <option value="Storage" <?php if($product['category'] == "Storage") echo "selected"; ?>>Storage</option>
                                    <option value="Accessories" <?php if($product['category'] == "Accessories") echo "selected"; ?>>Accessories</option>
                                </select>
                                <div class="invalid-feedback">Please select a category.</div>
                            </div>

                            <!-- Image Preview & Upload -->
                            <div class="col-sm-6">
                                <label for="image" class="form-label fw-semibold text-secondary">Replace Product Image</label>
                                <input type="file" name="image" id="image" class="form-control py-2.5 rounded-3" accept="image/*">
                                <div class="form-text small text-muted">Supports JPG, PNG, WEBP, or GIF. Max 5MB.</div>
                                
                                <?php if (!empty($product['image'])): ?>
                                    <div class="mt-3 p-2 border rounded-3 bg-light d-flex align-items-center">
                                        <img src="../<?php echo htmlspecialchars($product['image']); ?>" 
                                             class="rounded border me-3" style="width: 50px; height: 50px; object-fit: cover;" alt="">
                                        <div>
                                            <span class="d-block small fw-semibold text-dark">Current Image Active</span>
                                            <span class="d-block text-secondary text-truncate small" style="max-width: 180px;">
                                                <?php echo basename($product['image']); ?>
                                            </span>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-end gap-2 border-top pt-4">
                            <a href="products.php" class="btn btn-outline-secondary px-4 py-2.5 rounded-3">Cancel</a>
                            <button type="submit" name="update_product" class="btn btn-warning px-5 py-2.5 rounded-3 fw-bold text-dark">Update Product</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Enable Bootstrap form styling feedback
(function () {
    'use strict'
    var forms = document.querySelectorAll('.needs-validation')
    Array.prototype.slice.call(forms)
        .forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }
                form.classList.add('was-validated')
            }, false)
        })
})()
</script>

<?php include '../footer.php'; ?>