<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Adoption Platform - Home</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <h2>🐾 PetAdopt</h2>
            </div>
            <div class="nav-menu" id="navMenu">
                <a href="index.html" class="nav-link active">Home</a>
                <a href="discover.html" class="nav-link">Discover Pets</a>
                <a href="messages.html" class="nav-link">Messages <span class="badge" id="messageBadge">0</span></a>
                <a href="profile.html" class="nav-link">Profile</a>
                <a href="notifications.html" class="nav-link">Notifications <span class="badge" id="notificationBadge">0</span></a>
                <a href="#" class="nav-link" id="logoutBtn">Logout</a>
            </div>
            <div class="hamburger" id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <div class="hero-section">
            <h1>Find Your Perfect Companion</h1>
            <p>Connect loving pets with caring families</p>
            <div class="hero-actions">
                <a href="discover.html" class="btn btn-primary">Browse Pets</a>
                <a href="post-pet.html" class="btn btn-secondary">Post a Pet</a>
            </div>
        </div>

        <section class="location-section">
            <h2>Pets Near You</h2>
            <div id="nearbyPets" class="pets-grid">
                <!-- Nearby pets will be loaded here -->
            </div>
        </section>

        <section class="recent-section">
            <h2>Recent Posts</h2>
            <div id="recentPets" class="pets-grid">
                <!-- Recent posts will be loaded here -->
            </div>
        </section>
    </main>

    <script src="js/auth.js"></script>
    <script src="js/utils.js"></script>
    <script src="js/index.js"></script>
</body>
</html>



