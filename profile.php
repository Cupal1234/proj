<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Pet Adoption Platform</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <h2>🐾 PetAdopt</h2>
            </div>
            <div class="nav-menu">
                <a href="index.html" class="nav-link">Home</a>
                <a href="discover.html" class="nav-link">Discover Pets</a>
                <a href="messages.html" class="nav-link">Messages <span class="badge" id="messageBadge">0</span></a>
                <a href="profile.html" class="nav-link active">Profile</a>
                <a href="notifications.html" class="nav-link">Notifications <span class="badge" id="notificationBadge">0</span></a>
                <a href="#" class="nav-link" id="logoutBtn">Logout</a>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <div class="profile-container">
            <div class="profile-header">
                <div class="profile-avatar">
                    <div class="avatar-circle">👤</div>
                </div>
                <div class="profile-info">
                    <h1 id="profileName">User Name</h1>
                    <p id="profileEmail">user@email.com</p>
                    <p id="profileLocation">📍 Location</p>
                    <div class="profile-stats">
                        <div class="stat-item">
                            <span class="stat-number" id="postsCount">0</span>
                            <span class="stat-label">Posts</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number" id="adoptedCount">0</span>
                            <span class="stat-label">Adopted</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number" id="trustRating">⭐ 5.0</span>
                            <span class="stat-label">Trust Rating</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="profile-tabs">
                <button class="tab-btn active" data-tab="my-posts">My Posts</button>
                <button class="tab-btn" data-tab="watchlist">Watchlist</button>
            </div>

            <div class="tab-content active" id="my-posts">
                <h2>My Pet Posts</h2>
                <div id="myPostsList" class="pets-grid">
                    <!-- User's posts will be loaded here -->
                </div>
            </div>

            <div class="tab-content" id="watchlist">
                <h2>Saved Pets</h2>
                <div id="watchlistList" class="pets-grid">
                    <!-- Watchlist items will be loaded here -->
                </div>
            </div>
        </div>
    </main>

    <script src="js/auth.js"></script>
    <script src="js/utils.js"></script>
    <script src="js/profile.js"></script>
</body>
</html>



