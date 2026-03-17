<?php
$success = isset($_GET['success']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Registration</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../styles/register.css">
</head>
<body>

<!-- SUCCESS POPUP -->
<?php if ($success): ?>hnbnb 
<div class="popup-overlay" id="popup">
    <div class="popup-box">
        <div class="popup-icon">
            <i class="fa-solid fa-circle-check"></i>
        </div>
        <h3>Registration Successful!</h3>
        <p>The student has been registered successfully.</p>
        <div class="popup-actions">
            <a href="register.php" class="btn-primary">
                <i class="fa-solid fa-plus"></i> Register Another
            </a>
            <a href="admin-register.php" class="btn-ghost">
                <i class="fa-solid fa-list"></i> View Students
            </a>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
<div class="toast-error" id="errorToast">
    <i class="fa-solid fa-circle-exclamation"></i>
    All fields are required.
    <button onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button>
</div>
<?php endif; ?>

<!-- TOPBAR -->
<nav class="topbar">
    <div class="topbar-brand">
        <div class="dot"></div>
        Student Portal
    </div>
    <a href="admin-register.php" class="topbar-btn">
        <i class="fa-solid fa-lock"></i> Admin Login
    </a>
</nav>

<!-- PAGE -->
<div class="page">
    <div class="form-card">

        <!-- Card header -->
        <div class="card-header">
            <div class="card-icon">
                <i class="fa-solid fa-user-pen"></i>
            </div>
            <div>
                <h1>Online Registration</h1>
                <p>Fill in your details to register</p>
            </div>
        </div>

        <form method="POST" action="register_php.php" class="reg-form" novalidate>

            <div class="form-row">
                <div class="field">
                    <label for="firstname">
                        <i class="fa-solid fa-user"></i> First Name
                    </label>
                    <input type="text" id="firstname" name="firstname"
                           placeholder="e.g. John" required>
                </div>
                <div class="field">
                    <label for="lastname">
                        <i class="fa-solid fa-user"></i> Last Name
                    </label>
                    <input type="text" id="lastname" name="lastname"
                           placeholder="e.g. Doe" required>
                </div>
            </div>

            <div class="field">
                <label for="email">
                    <i class="fa-solid fa-envelope"></i> Email Address
                </label>
                <input type="email" id="email" name="email"
                       placeholder="you@example.com" required>
            </div>

            <div class="field">
                <label for="phone">
                    <i class="fa-solid fa-phone"></i> Phone Number
                </label>
                <input type="text" id="phone" name="phone"
                       placeholder="+255 7XX XXX XXX" required>
            </div>

            <button type="submit" class="submit-btn">
                <i class="fa-solid fa-paper-plane"></i>
                Submit Registration
            </button>

        </form>

        <div class="card-footer">
            <i class="fa-solid fa-shield-halved"></i>
            Your information is securely stored and protected.
        </div>

    </div>
</div>

</body>
</html>