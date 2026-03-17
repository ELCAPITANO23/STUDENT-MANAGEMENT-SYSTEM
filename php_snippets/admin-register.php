<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Portal – Login</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../styles/admin.css">
</head>
<body>

<?php if (isset($_GET['error'])): ?>
<div class="toast-error" id="errorToast">
    <i class="fa-solid fa-circle-exclamation"></i>
    Invalid admin credentials. Please try again.
    <button onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button>
</div>
<?php endif; ?>

<!-- TOPBAR -->
<nav class="topbar">
    <div class="topbar-brand">
        <div class="dot"></div>
        Admin Portal
    </div>
    <a href="register.php" class="topbar-btn">
        <i class="fa-solid fa-arrow-left"></i> Back to Register
    </a>
</nav>

<!-- PAGE -->
<div class="page">
    <div class="form-card">

        <!-- Card header -->
        <div class="card-header">
            <div class="card-icon">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
            <div>
                <h1>Admin Login</h1>
                <p>Restricted access — authorised personnel only</p>
            </div>
        </div>

        <form method="POST" action="admin_login.php" class="reg-form" novalidate>

            <div class="field">
                <label for="email">
                    <i class="fa-solid fa-envelope"></i> Email Address
                </label>
                <input type="email" id="email" name="email"
                       placeholder="admin@example.com" required autocomplete="username">
            </div>

            <div class="field">
                <label for="password">
                    <i class="fa-solid fa-lock"></i> Password
                </label>
                <div class="password-wrap">
                    <input type="password" id="password" name="password"
                           placeholder="••••••••" required autocomplete="current-password">
                    <button type="button" class="eye-btn" id="eyeBtn"
                            onclick="togglePassword()" title="Show/hide password">
                        <i class="fa-solid fa-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="submit-btn">
                <i class="fa-solid fa-right-to-bracket"></i>
                Sign In to Admin Panel
            </button>

        </form>

        <div class="card-footer">
            <i class="fa-solid fa-circle-info"></i>
            Contact your system administrator if you've lost access.
        </div>

    </div>
</div>

<script>
function togglePassword() {
    const input   = document.getElementById('password');
    const icon    = document.getElementById('eyeIcon');
    const showing = input.type === 'text';
    input.type    = showing ? 'password' : 'text';
    icon.className = showing ? 'fa-solid fa-eye' : 'fa-solid fa-eye-slash';
}
</script>
</body>
</html>