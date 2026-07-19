<?php
// 1. Session verification & dependencies
include 'session_check.php';
include 'db_connect.php';

$user_id = $_SESSION['user_id'];
$checkout_success = false;
$error_message = "";
$order_ref = "";
$receipt_items = [];
$shipping_fee = 100; // Flat-rate shipping in PHP
$grand_total = 0;
$subtotal = 0;

// Shipping details saved for the success view
$shipping_name = "";
$shipping_phone = "";
$shipping_email = "";
$shipping_address_str = "";
$payment_method_label = "";

// 2. Fetch user's cart items
$cart_query = mysqli_prepare($conn, "
    SELECT cart.cart_id, cart.quantity, products.product_id, products.product_name, products.price, products.image, products.stock
    FROM cart
    INNER JOIN products ON cart.product_id = products.product_id
    WHERE cart.user_id = ?
");
mysqli_stmt_bind_param($cart_query, "i", $user_id);
mysqli_stmt_execute($cart_query);
$cart_res = mysqli_stmt_get_result($cart_query);
$cart_items = [];
while ($row = mysqli_fetch_assoc($cart_res)) {
    $cart_items[] = $row;
    $subtotal += $row['price'] * $row['quantity'];
}
mysqli_stmt_close($cart_query);
$grand_total = $subtotal + $shipping_fee;

// 3. Process form submission (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order_btn'])) {
    if (empty($cart_items)) {
        $error_message = "Your cart is empty! Please add products before checking out.";
    } else {
        // Retrieve and sanitize input fields
        $shipping_name = trim(htmlspecialchars($_POST['full_name']));
        $shipping_phone = trim(htmlspecialchars($_POST['phone']));
        $shipping_email = trim(htmlspecialchars($_POST['email']));
        $street = trim(htmlspecialchars($_POST['street']));
        $city = trim(htmlspecialchars($_POST['city']));
        $state = trim(htmlspecialchars($_POST['state']));
        $zip = trim(htmlspecialchars($_POST['zip']));
        $shipping_address_str = "$street, $city, $state - $zip";
        
        $payment_method = $_POST['payment_method'] ?? 'cod';
        if ($payment_method === 'gcash') {
            $payment_method_label = "GCash (Simulated - " . htmlspecialchars($_POST['gcash_number'] ?? '') . ")";
        } elseif ($payment_method === 'card') {
            $card_num = $_POST['card_number'] ?? '';
            $masked_card = "•••• •••• •••• " . substr($card_num, -4);
            $payment_method_label = "Credit/Debit Card (Simulated - " . htmlspecialchars($masked_card) . ")";
        } else {
            $payment_method_label = "Cash on Delivery (COD)";
        }

        // Validate basic inputs
        if (empty($shipping_name) || empty($shipping_phone) || empty($shipping_email) || empty($street) || empty($city) || empty($state) || empty($zip)) {
            $error_message = "Please fill in all the required shipping fields.";
        } else {
            // Start Transaction to safely deduct stock & clear cart
            mysqli_begin_transaction($conn);
            $transaction_ok = true;

            // Re-verify stock before finalizing order
            foreach ($cart_items as $item) {
                $pid = $item['product_id'];
                $qty = $item['quantity'];
                
                $stock_query = mysqli_prepare($conn, "SELECT stock, product_name FROM products WHERE product_id = ? FOR UPDATE");
                mysqli_stmt_bind_param($stock_query, "i", $pid);
                mysqli_stmt_execute($stock_query);
                $stock_res = mysqli_stmt_get_result($stock_query);
                $product = mysqli_fetch_assoc($stock_res);
                mysqli_stmt_close($stock_query);

                if (!$product) {
                    $transaction_ok = false;
                    $error_message = "One of the items in your cart could not be found.";
                    break;
                }

                if ($product['stock'] < $qty) {
                    $transaction_ok = false;
                    $error_message = "Insufficient stock for product '" . htmlspecialchars($product['product_name']) . "'. Only " . $product['stock'] . " units are left.";
                    break;
                }

                // Deduct stock
                $update_stock = mysqli_prepare($conn, "UPDATE products SET stock = stock - ? WHERE product_id = ?");
                mysqli_stmt_bind_param($update_stock, "ii", $qty, $pid);
                if (!mysqli_stmt_execute($update_stock)) {
                    $transaction_ok = false;
                    $error_message = "Error updating product stock. Please try again.";
                    mysqli_stmt_close($update_stock);
                    break;
                }
                mysqli_stmt_close($update_stock);
            }

            if ($transaction_ok) {
                // Clear the cart
                $clear_cart = mysqli_prepare($conn, "DELETE FROM cart WHERE user_id = ?");
                mysqli_stmt_bind_param($clear_cart, "i", $user_id);
                if (!mysqli_stmt_execute($clear_cart)) {
                    $transaction_ok = false;
                    $error_message = "Error clearing your cart. Please try again.";
                }
                mysqli_stmt_close($clear_cart);
            }

            if ($transaction_ok) {
                // Commit transaction
                mysqli_commit($conn);
                
                // Set success variables
                $checkout_success = true;
                $order_ref = "AB-" . strtoupper(bin2hex(random_bytes(3))); // Generate order ref e.g. AB-A9F23B
                $receipt_items = $cart_items; // Save items for receipt view
                
                // Clear active cart items in PHP array so GET view won't render form
                $cart_items = [];
            } else {
                // Rollback transaction on failure
                mysqli_rollback($conn);
            }
        }
    }
}

// 4. Render page header & navigation
include 'header.php';
include 'navbar.php';
?>

<div class="container my-5">
    <?php if ($checkout_success): ?>
        <!-- === SUCCESS VIEW === -->
        <div class="row justify-content-center">
            <div class="col-md-9 col-lg-8">
                <div class="card checkout-card border-0 shadow">
                    <div class="card-body p-5">
                        
                        <div class="success-checkmark">
                            ✓
                        </div>
                        
                        <h2 class="text-center fw-bold text-success mb-2">Order Confirmed!</h2>
                        <p class="text-center text-muted mb-4">
                            Thank you for your purchase. Your order has been successfully placed and is now being prepared for shipping.
                        </p>

                        <div class="row g-3 bg-light rounded-4 p-4 mb-4">
                            <div class="col-sm-6">
                                <span class="d-block small text-secondary uppercase fw-semibold">Order Reference</span>
                                <span class="fw-bold text-dark fs-5"><?php echo $order_ref; ?></span>
                            </div>
                            <div class="col-sm-6">
                                <span class="d-block small text-secondary uppercase fw-semibold">Estimated Delivery</span>
                                <span class="fw-bold text-dark fs-5"><?php echo date('F j, Y', strtotime('+4 days')); ?></span>
                            </div>
                            <div class="col-sm-6 border-top pt-3">
                                <span class="d-block small text-secondary uppercase fw-semibold">Payment Method</span>
                                <span class="fw-semibold text-dark"><?php echo $payment_method_label; ?></span>
                            </div>
                            <div class="col-sm-6 border-top pt-3">
                                <span class="d-block small text-secondary uppercase fw-semibold">Deliver To</span>
                                <span class="fw-semibold text-dark"><?php echo htmlspecialchars($shipping_name); ?></span>
                                <span class="d-block text-secondary small"><?php echo htmlspecialchars($shipping_address_str); ?></span>
                                <span class="d-block text-secondary small">Contact: <?php echo htmlspecialchars($shipping_phone); ?></span>
                            </div>
                        </div>

                        <!-- Delivery Timeline -->
                        <h5 class="fw-bold mb-3">Delivery Timeline</h5>
                        <div class="tracking-timeline mb-5">
                            <div class="timeline-step completed">
                                <div class="step-title text-success">Order Received</div>
                                <div class="step-time"><?php echo date('F j, Y - g:i A'); ?></div>
                            </div>
                            <div class="timeline-step active">
                                <div class="step-title">Preparing Package</div>
                                <div class="step-time">Items are currently being packed & labeled</div>
                            </div>
                            <div class="timeline-step">
                                <div class="step-title text-secondary">In Transit</div>
                                <div class="step-time">Awaiting carrier pickup</div>
                            </div>
                            <div class="timeline-step">
                                <div class="step-title text-secondary">Delivered</div>
                                <div class="step-time">Expected arrival by <?php echo date('F j, Y', strtotime('+4 days')); ?></div>
                            </div>
                        </div>

                        <!-- Receipt details -->
                        <h5 class="fw-bold mb-3">Order Receipt</h5>
                        <div class="table-responsive mb-4">
                            <table class="table table-borderless align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Product</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-end">Price</th>
                                        <th class="text-end">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($receipt_items as $item): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="<?php echo !empty($item['image']) ? $item['image'] : 'product_pics/no-image.png'; ?>" 
                                                         class="rounded border me-3" style="width: 40px; height: 40px; object-fit: cover;" alt="">
                                                    <span class="fw-semibold"><?php echo htmlspecialchars($item['product_name']); ?></span>
                                                </div>
                                            </td>
                                            <td class="text-center"><?php echo $item['quantity']; ?></td>
                                            <td class="text-end">₱<?php echo number_format($item['price'], 2); ?></td>
                                            <td class="text-end fw-semibold">₱<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <tr class="border-top">
                                        <td colspan="3" class="text-end text-muted py-2">Subtotal</td>
                                        <td class="text-end py-2">₱<?php echo number_format($subtotal, 2); ?></td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" class="text-end text-muted py-2">Shipping Fee</td>
                                        <td class="text-end py-2">₱<?php echo number_format($shipping_fee, 2); ?></td>
                                    </tr>
                                    <tr class="fs-5 border-top">
                                        <td colspan="3" class="text-end fw-bold py-3">Grand Total</td>
                                        <td class="text-end fw-bold text-primary py-3">₱<?php echo number_format($grand_total, 2); ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="text-center mt-5">
                            <a href="shop.php" class="btn btn-primary btn-lg px-5 shadow-sm rounded-3">
                                Continue Shopping
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    <?php else: ?>
        <!-- === CHECKOUT FORM VIEW === -->
        <h1 class="fw-bold mb-4 text-dark">Checkout</h1>

        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger shadow-sm rounded-3 mb-4" role="alert">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <?php if (empty($cart_items)): ?>
            <div class="text-center py-5">
                <h3 class="fw-bold text-secondary">Your Cart is Empty</h3>
                <p class="text-muted">Please add products to your cart from the shop before checking out.</p>
                <a href="shop.php" class="btn btn-primary mt-3 px-4 py-2">Back to Shop</a>
            </div>
        <?php else: ?>
            <form action="checkout.php" method="POST" id="checkoutForm" class="needs-validation" novalidate>
                <div class="row g-4">
                    
                    <!-- Left Column: Shipping and Payment Form -->
                    <div class="col-lg-8">
                        
                        <!-- Shipping Section -->
                        <div class="card checkout-card border-0 mb-4 shadow-sm">
                            <div class="card-body p-4">
                                <h3 class="checkout-section-title">
                                    Shipping Information
                                </h3>
                                
                                <div class="row g-3">
                                    <div class="col-sm-6">
                                        <label for="full_name" class="form-label font-weight-bold text-secondary small">Full Name</label>
                                        <input type="text" class="form-control" name="full_name" id="full_name" 
                                               value="<?php echo htmlspecialchars($_SESSION['full_name'] ?? ''); ?>" required>
                                        <div class="invalid-feedback">Please enter your full name.</div>
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="phone" class="form-label font-weight-bold text-secondary small">Phone Number</label>
                                        <input type="tel" class="form-control" name="phone" id="phone" 
                                               placeholder="e.g. 09171234567" required>
                                        <div class="invalid-feedback">Please enter a valid phone number.</div>
                                    </div>
                                    <div class="col-12">
                                        <label for="email" class="form-label font-weight-bold text-secondary small">Email Address</label>
                                        <input type="email" class="form-control" name="email" id="email" 
                                               value="<?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?>" required>
                                        <div class="invalid-feedback">Please enter a valid email address.</div>
                                    </div>
                                    <div class="col-12">
                                        <label for="street" class="form-label font-weight-bold text-secondary small">Street Address / Unit No.</label>
                                        <input type="text" class="form-control" name="street" id="street" 
                                               placeholder="123 Rizal Ave, Brgy. 45" required>
                                        <div class="invalid-feedback">Please enter your street address.</div>
                                    </div>
                                    <div class="col-sm-4">
                                        <label for="city" class="form-label font-weight-bold text-secondary small">City / Municipality</label>
                                        <input type="text" class="form-control" name="city" id="city" required>
                                        <div class="invalid-feedback">Required.</div>
                                    </div>
                                    <div class="col-sm-4">
                                        <label for="state" class="form-label font-weight-bold text-secondary small">State / Province</label>
                                        <input type="text" class="form-control" name="state" id="state" required>
                                        <div class="invalid-feedback">Required.</div>
                                    </div>
                                    <div class="col-sm-4">
                                        <label for="zip" class="form-label font-weight-bold text-secondary small">Postal Code / ZIP</label>
                                        <input type="text" class="form-control" name="zip" id="zip" required>
                                        <div class="invalid-feedback">Required.</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Section -->
                        <div class="card checkout-card border-0 shadow-sm">
                            <div class="card-body p-4">
                                <h3 class="checkout-section-title">
                                    Payment Method
                                </h3>

                                <div class="row g-3 mb-4">
                                    <!-- COD option -->
                                    <div class="col-sm-4">
                                        <input type="radio" class="btn-check payment-method-input" name="payment_method" 
                                               value="cod" id="pay_cod" checked>
                                        <label class="payment-method-card text-center" for="pay_cod">
                                            <span class="method-title">Cash on Delivery</span>
                                            <span class="method-desc">Pay with cash when package arrives</span>
                                        </label>
                                    </div>

                                    <!-- GCash option -->
                                    <div class="col-sm-4">
                                        <input type="radio" class="btn-check payment-method-input" name="payment_method" 
                                               value="gcash" id="pay_gcash">
                                        <label class="payment-method-card text-center" for="pay_gcash">
                                            <span class="method-title">GCash / E-Wallet</span>
                                            <span class="method-desc">Simulate e-wallet authorization</span>
                                        </label>
                                    </div>

                                    <!-- Credit Card option -->
                                    <div class="col-sm-4">
                                        <input type="radio" class="btn-check payment-method-input" name="payment_method" 
                                               value="card" id="pay_card">
                                        <label class="payment-method-card text-center" for="pay_card">
                                            <span class="method-title">Credit / Debit Card</span>
                                            <span class="method-desc">Simulate online card merchant</span>
                                        </label>
                                    </div>
                                </div>

                                <!-- Dynamic GCash Form (Hidden by default) -->
                                <div id="gcash_form_wrapper" class="p-3 bg-light rounded-4 border mb-3" style="display: none;">
                                    <h6 class="fw-bold mb-3 text-primary">Simulated GCash Integration</h6>
                                    <div class="row g-3">
                                        <div class="col-sm-6">
                                            <label for="gcash_number" class="form-label font-weight-bold text-secondary small">GCash Number</label>
                                            <input type="tel" class="form-control" name="gcash_number" id="gcash_number" 
                                                   placeholder="e.g. 0917XXXXXXX">
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="gcash_pin" class="form-label font-weight-bold text-secondary small">6-Digit MPIN (Masked)</label>
                                            <input type="password" class="form-control" name="gcash_pin" id="gcash_pin" 
                                                   maxlength="6" placeholder="••••••">
                                        </div>
                                    </div>
                                    <small class="text-muted d-block mt-2">
                                        Note: This is a secure presentation layout. No payment will be processed.
                                    </small>
                                </div>

                                <!-- Dynamic Card Form (Hidden by default) -->
                                <div id="card_form_wrapper" class="p-3 bg-light rounded-4 border mb-3" style="display: none;">
                                    <h6 class="fw-bold mb-3 text-primary">Simulated Payment Gateway</h6>
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <label for="card_holder" class="form-label font-weight-bold text-secondary small">Cardholder Name</label>
                                            <input type="text" class="form-control" name="card_holder" id="card_holder" 
                                                   placeholder="Full Name as printed on card">
                                        </div>
                                        <div class="col-12">
                                            <label for="card_number" class="form-label font-weight-bold text-secondary small">Card Number</label>
                                            <input type="text" class="form-control" name="card_number" id="card_number" 
                                                   placeholder="0000 0000 0000 0000" maxlength="19">
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="card_expiry" class="form-label font-weight-bold text-secondary small">Expiry Date</label>
                                            <input type="text" class="form-control" name="card_expiry" id="card_expiry" 
                                                   placeholder="MM/YY" maxlength="5">
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="card_cvv" class="form-label font-weight-bold text-secondary small">CVV</label>
                                            <input type="password" class="form-control" name="card_cvv" id="card_cvv" 
                                                   placeholder="123" maxlength="3">
                                        </div>
                                    </div>
                                    <small class="text-muted d-block mt-2">
                                        Note: This is a secure presentation layout. No payment will be processed.
                                    </small>
                                </div>
                            </div>
                        </div>

                    </div>
                    
                    <!-- Right Column: Sticky Order Summary Card -->
                    <div class="col-lg-4">
                        <div class="card checkout-card border-0 shadow-sm sticky-top" style="top: 2rem; z-index: 10;">
                            <div class="card-body p-4">
                                <h4 class="fw-bold text-dark mb-4 pb-2 border-bottom">Order Summary</h4>
                                
                                <div class="overflow-y-auto mb-4" style="max-height: 250px;">
                                    <?php foreach ($cart_items as $item): ?>
                                        <div class="d-flex align-items-center mb-3 order-summary-item">
                                            <img src="<?php echo !empty($item['image']) ? $item['image'] : 'product_pics/no-image.png'; ?>" 
                                                 alt="" class="me-3">
                                            <div class="flex-grow-1 min-w-0">
                                                <span class="d-block fw-semibold text-truncate"><?php echo htmlspecialchars($item['product_name']); ?></span>
                                                <small class="text-muted">Qty: <?php echo $item['quantity']; ?></small>
                                            </div>
                                            <span class="fw-semibold text-dark text-nowrap ms-2">
                                                ₱<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                                            </span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <div class="border-top pt-3">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="text-secondary">Subtotal</span>
                                        <span class="fw-semibold text-dark">₱<?php echo number_format($subtotal, 2); ?></span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-3">
                                        <span class="text-secondary">Shipping Fee</span>
                                        <span class="fw-semibold text-dark">₱<?php echo number_format($shipping_fee, 2); ?></span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-4 border-top pt-3">
                                        <span class="fw-bold text-dark fs-5">Grand Total</span>
                                        <span class="fw-bold text-primary fs-5">₱<?php echo number_format($grand_total, 2); ?></span>
                                    </div>
                                </div>

                                <button type="submit" name="place_order_btn" class="btn btn-warning btn-lg w-100 shadow py-3 fw-bold">
                                    Place Simulated Order
                                </button>
                                
                                <a href="cart.php" class="btn btn-outline-secondary w-100 mt-2">
                                    &larr; Back to Cart
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </form>
        <?php endif; ?>
    <?php endif; ?>
</div>

<!-- Dynamic field toggling JS -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const payCod = document.getElementById('pay_cod');
    const payGcash = document.getElementById('pay_gcash');
    const payCard = document.getElementById('pay_card');
    
    const gcashWrapper = document.getElementById('gcash_form_wrapper');
    const cardWrapper = document.getElementById('card_form_wrapper');
    
    const gcashInputs = gcashWrapper.querySelectorAll('input');
    const cardInputs = cardWrapper.querySelectorAll('input');
    
    function toggleForms() {
        if (payCod.checked) {
            gcashWrapper.style.display = 'none';
            cardWrapper.style.display = 'none';
            setRequired(gcashInputs, false);
            setRequired(cardInputs, false);
        } else if (payGcash.checked) {
            gcashWrapper.style.display = 'block';
            cardWrapper.style.display = 'none';
            setRequired(gcashInputs, true);
            setRequired(cardInputs, false);
        } else if (payCard.checked) {
            gcashWrapper.style.display = 'none';
            cardWrapper.style.display = 'block';
            setRequired(gcashInputs, false);
            setRequired(cardInputs, true);
        }
    }
    
    function setRequired(inputs, isRequired) {
        inputs.forEach(input => {
            if (isRequired) {
                input.setAttribute('required', '');
            } else {
                input.removeAttribute('required');
            }
        });
    }

    // Attach listeners
    payCod.addEventListener('change', toggleForms);
    payGcash.addEventListener('change', toggleForms);
    payCard.addEventListener('change', toggleForms);
    
    // Initial run on page load
    toggleForms();

    // Auto format Card Number inputs
    const cardInput = document.getElementById('card_number');
    if (cardInput) {
        cardInput.addEventListener('input', function (e) {
            let target = e.target;
            let position = target.selectionEnd;
            let length = target.value.length;
            
            // Remove non-digit characters
            let value = target.value.replace(/\D/g, '');
            // Format to 0000 0000 0000 0000
            let formatted = value.replace(/(.{4})/g, '$1 ').trim();
            target.value = formatted;
            
            // Adjust caret position
            if (position < length) {
                target.setSelectionRange(position, position);
            }
        });
    }

    // Auto format Card Expiry inputs (MM/YY)
    const expiryInput = document.getElementById('card_expiry');
    if (expiryInput) {
        expiryInput.addEventListener('input', function (e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 2) {
                e.target.value = value.substring(0, 2) + '/' + value.substring(2, 4);
            } else {
                e.target.value = value;
            }
        });
    }

    // Bootstrap Form Validation feedback
    const checkoutForm = document.getElementById('checkoutForm');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', function (event) {
            if (!checkoutForm.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            checkoutForm.classList.add('was-validated');
        }, false);
    }
});
</script>

<?php include 'footer.php'; ?>
