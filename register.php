<?php
include 'db_connect.php';

if (isset($_POST['register'])) {

    $fullname = $_POST['full_name'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];
    $address  = $_POST['address'];
    $contact  = $_POST['contact_number'];
    $role     = $_POST['role'] ?? 'user';
    
    // Safety check for role values
    if ($role !== 'admin') {
        $role = 'user';
    }

    if ($password != $confirm) {
        echo "<script>alert('Passwords do not match!');</script>";
    } else {
        // Check if email already exists using a prepared statement
        $checkEmail = "SELECT email FROM users WHERE email = ?";
        $stmt = mysqli_prepare($conn, $checkEmail);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            echo "<script>alert('Email already exists!');</script>";
            mysqli_stmt_close($stmt);
        } else {
            mysqli_stmt_close($stmt);

            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insert user using a prepared statement
            $sql = "INSERT INTO users (full_name, email, password, address, contact_number, role) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "ssssss", $fullname, $email, $hashedPassword, $address, $contact, $role);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                echo "<script>
                alert('Registration Successful!');
                window.location='login.php';
                </script>";
                exit(); // Stop execution here after a successful redirect
            } else {
                mysqli_stmt_close($stmt);
                echo "<script>alert('Registration Failed!');</script>";
            }
        }
    }
}

// These look better placed immediately before the HTML content opens
include 'header.php';
include 'navbar.php';

// REMOVED: The stray block that was redirecting users automatically has been deleted.
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>
<body>
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card shadow">
                    <div class="card-body">

                        <h2 class="text-center mb-4">Create an Account</h2>

                        <form action="" method="POST">
                            <!-- Complete Name -->
                            <div class="mb-3">
                                <label class="form-label">Complete Name</label>
                                <input type="text" class="form-control" name="full_name" required>
                            </div>

                            <!-- Email Address -->
                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>

                            <!-- Password -->
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control" name="password" required>
                            </div>

                            <!-- Confirming Password -->
                            <div class="mb-3">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" name="confirm_password" required>
                            </div>

                            <!-- Complete Address -->
                            <div class="mb-3">
                                <label class="form-label">Complete Address</label>
                                <textarea class="form-control" name="address" rows="3" required></textarea>
                            </div>

                            <!-- Contact Number -->
                            <div class="mb-3">
                                <label class="form-label">Contact Number</label>
                                <input type="text" class="form-control" name="contact_number" required>
                            </div>

                            <!-- Account Type (Role) -->
                            <div class="mb-3">
                                <label class="form-label">Account Type</label>
                                <select class="form-select" name="role" required>
                                    <option value="user">Buyer</option>
                                    <option value="admin">Administrator</option>
                                </select>
                            </div>

                            <!-- Register button -->
                            <div class="text-center">
                                <button class="btn btn-primary" type="submit" name="register">Register</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>