<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Pet Adoption Platform</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card admin-card">
            <div class="auth-header">
                <h1>🔐 Admin Portal</h1>
                <h2>Administrator Login</h2>
                <p>Access the admin dashboard</p>
            </div>
            <form id="adminLoginForm" class="auth-form">
                <div class="form-group">
                    <label for="adminEmail">Admin Email</label>
                    <input type="email" id="adminEmail" name="adminEmail" required>
                </div>
                <div class="form-group">
                    <label for="adminPassword">Admin Password</label>
                    <input type="password" id="adminPassword" name="adminPassword" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Login as Admin</button>
            </form>
            <div class="auth-footer">
                <p><a href="login.html">Back to User Login</a></p>
            </div>
            <div id="errorMessage" class="error-message"></div>
        </div>
    </div>
    <script src="js/auth.js"></script>
    <script src="js/admin-login.js"></script>
</body>
</html>



