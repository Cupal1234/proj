<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Pet Adoption Platform</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <h2>🔐 Admin Dashboard</h2>
            </div>
            <div class="nav-menu">
                <a href="admin-dashboard.html" class="nav-link active">Dashboard</a>
                <a href="admin-posts.html" class="nav-link">Posts Management</a>
                <a href="admin-users.html" class="nav-link">Users Management</a>
                <a href="admin-reports.html" class="nav-link">Reports <span class="badge" id="reportsBadge">0</span></a>
                <a href="#" class="nav-link" id="adminLogoutBtn">Logout</a>
            </div>
        </div>
    </nav>

    <main class="admin-main">
        <div class="admin-container">
            <h1>Admin Control Center</h1>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <div class="stat-info">
                        <h3 id="totalUsers">0</h3>
                        <p>Total Users</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">📝</div>
                    <div class="stat-info">
                        <h3 id="totalPosts">0</h3>
                        <p>Total Posts</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">⚠️</div>
                    <div class="stat-info">
                        <h3 id="totalReports">0</h3>
                        <p>Reports/Flags</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">⏳</div>
                    <div class="stat-info">
                        <h3 id="pendingPosts">0</h3>
                        <p>Pending Approval</p>
                    </div>
                </div>
            </div>

            <div class="admin-sections">
                <div class="admin-section">
                    <h2>Pending Posts for Approval</h2>
                    <div id="pendingPostsList" class="posts-list">
                        <!-- Pending posts will be loaded here -->
                    </div>
                </div>

                <div class="admin-section">
                    <h2>Recent Reports</h2>
                    <div id="recentReports" class="reports-list">
                        <!-- Recent reports will be loaded here -->
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="js/auth.js"></script>
    <script src="js/utils.js"></script>
    <script src="js/admin-dashboard.js"></script>
</body>
</html>



