<?php
$root_path = (strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false) ? '../' : '';
?>
<nav class="navbar navbar-expand-lg navbar-dark custom-navbar">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?php echo $root_path; ?>index.php">
            AB Office Supplies.
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $root_path; ?>index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $root_path; ?>shop.php">Shop</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $root_path; ?>about.php">About</a>
                </li>

                <?php if(isset($_SESSION['user_id'])){ ?>
                    <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'){ ?>
                        <li class="nav-item">
                            <a class="nav-link fw-bold text-warning" href="<?php echo $root_path; ?>admin/dashboard.php">Admin Panel</a>
                        </li>
                    <?php } ?>

                    <li class="nav-item">
                        <span class="nav-link text-white-50">
                            Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>
                        </span>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $root_path; ?>logout.php">
                            Logout
                        </a>
                    </li>

                <?php } else { ?>

                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $root_path; ?>login.php">
                            Login
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $root_path; ?>register.php">
                            Register
                        </a>
                    </li>

                <?php } ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $root_path; ?>cart.php">Cart</a>
                </li>
            </ul>
        </div>
    </div>
</nav>