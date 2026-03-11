<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Posts Management - Admin</title>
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
                <a href="admin-posts.html" class="nav-link active">Posts Management</a>
                <a href="admin-users.html" class="nav-link">Users Management</a>
                <a href="admin-reports.html" class="nav-link">Reports</a>
                <a href="#" class="nav-link" id="adminLogoutBtn">Logout</a>
            </div>
        </div>
    </nav>

    <main class="admin-main">
        <div class="admin-container">
            <h1>Posts Management</h1>
            <div class="admin-tabs">
                <button class="tab-btn active" data-tab="pending">Pending Approval</button>
                <button class="tab-btn" data-tab="all">All Posts</button>
            </div>

            <div class="tab-content active" id="pending">
                <div id="pendingPostsList" class="admin-posts-list">
                    <!-- Pending posts will be loaded here -->
                </div>
            </div>

            <div class="tab-content" id="all">
                <div id="allPostsList" class="admin-posts-list">
                    <!-- All posts will be loaded here -->
                </div>
            </div>
        </div>
    </main>

    <script src="js/auth.js"></script>
    <script src="js/utils.js"></script>
    <script src="js/admin-posts.js"></script>
</body>
</html>



