<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports Management - Admin</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <h2>🔐 Admin Dashboard</h2>
            </div>
            <div class="nav-menu">
                <a href="admin-dashboard.html" class="nav-link">Dashboard</a>
                <a href="admin-posts.html" class="nav-link">Posts Management</a>
                <a href="admin-users.html" class="nav-link">Users Management</a>
                <a href="admin-reports.html" class="nav-link active">Reports</a>
                <a href="#" class="nav-link" id="adminLogoutBtn">Logout</a>
            </div>
        </div>
    </nav>

    <main class="admin-main">
        <div class="admin-container">
            <h1>Reports & Flags</h1>
            <div id="reportsList" class="admin-reports-list">
                <!-- Reports will be loaded here -->
            </div>
        </div>
    </main>

    <script src="js/auth.js"></script>
    <script src="js/utils.js"></script>
    <script src="js/admin-reports.js"></script>
</body>
</html>



