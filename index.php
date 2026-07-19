<?php include 'header.php'; ?>
<?php include 'navbar.php'; ?>

<section class="hero-section">
    <div class="container">
        <div class="row">
            <div class="col-md-6 hero-box">
                <h1 class="display-5 fw-bold">Office Equipment for Every Workspace</h1>
                <p class="lead mt-3">
                    Shop chairs, tables, storage, and other office essentials with a fun office-inspired theme.
                </p>
                <a href="shop.php" class="btn btn-warning btn-lg mt-3">Shop Now</a>
            </div>
        </div>
    </div>
</section>

<section class="container my-5">
    <h2 class="section-title">Featured Categories</h2>
    <div class="row g-4">
        <div class="col-md-3">
            <a href="shop.php?category=Office%20Chairs" class="text-decoration-none">
                <div class="card product-card">
                    <!-- OFFICE CHAIR-->
                    <img src="product_pics/chair.jpg" class="card-img-top" alt="Office Chair">
                    <div class="card-body text-center text-dark">
                        <h5 class="card-title fw-bold">Chairs</h5>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="shop.php?category=Desks" class="text-decoration-none">
                <div class="card product-card">
                    <!--OFFICE TABLE-->
                    <img src="product_pics/desk.jpg" class="card-img-top" alt="Office Desk">
                    <div class="card-body text-center text-dark">
                        <h5 class="card-title fw-bold">Desks</h5>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="shop.php?category=Storage" class="text-decoration-none">
                <div class="card product-card">
                    <!--FILE CABINET-->
                    <img src="product_pics/cabinet.jpg" class="card-img-top" alt="Storage Cabinet">
                    <div class="card-body text-center text-dark">
                        <h5 class="card-title fw-bold">Storage</h5>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="shop.php?category=Accessories" class="text-decoration-none">
                <div class="card product-card">
                    <!--office misc stuff-->
                    <img src="product_pics/accessories.jpg" class="card-img-top" alt="Office Accessories">
                    <div class="card-body text-center text-dark">
                        <h5 class="card-title fw-bold">Accessories</h5>
                    </div>
                </div>
            </a>
        </div>
    </div>
</section>

<section class="container my-5">
    <h2 class="section-title">Welcome to AB Office Supplies!</h2>
    <p>
        We are an office equipment store that sells practical workplace products for offices and businesses.
        Our website is designed for educational purposes and built as a final project requirement.
    </p>
</section>

<?php include 'footer.php'; ?>