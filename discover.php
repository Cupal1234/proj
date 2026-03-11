<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Discover Pets - Pet Adoption Platform</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <h2>🐾 PetAdopt</h2>
            </div>
            <div class="nav-menu" id="navMenu">
                <a href="index.html" class="nav-link">Home</a>
                <a href="discover.html" class="nav-link active">Discover Pets</a>
                <a href="messages.html" class="nav-link">Messages <span class="badge" id="messageBadge">0</span></a>
                <a href="profile.html" class="nav-link">Profile</a>
                <a href="notifications.html" class="nav-link">Notifications <span class="badge" id="notificationBadge">0</span></a>
                <a href="#" class="nav-link" id="logoutBtn">Logout</a>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <div class="discover-header">
            <h1>Discover Pets</h1>
            <div class="search-filters">
                <div class="search-bar">
                    <input type="text" id="searchInput" placeholder="Search pets...">
                    <button class="btn btn-primary" id="searchBtn">Search</button>
                </div>
                <div class="filters">
                    <select id="filterType">
                        <option value="">All Types</option>
                        <option value="Dog">Dog</option>
                        <option value="Cat">Cat</option>
                        <option value="Bird">Bird</option>
                        <option value="Other">Other</option>
                    </select>
                    <select id="filterBreed">
                        <option value="">All Breeds</option>
                    </select>
                    <select id="filterLocation">
                        <option value="">All Locations</option>
                    </select>
                    <select id="filterStatus">
                        <option value="">All Status</option>
                        <option value="Available">Available</option>
                        <option value="Pending Adoption">Pending Adoption</option>
                        <option value="Adopted">Adopted</option>
                    </select>
                    <button class="btn btn-secondary" id="clearFilters">Clear Filters</button>
                </div>
            </div>
        </div>

        <div id="petsContainer" class="pets-grid">
            <!-- Pets will be loaded here -->
        </div>
    </main>

    <script src="js/auth.js"></script>
    <script src="js/utils.js"></script>
    <script src="js/discover.js"></script>
</body>
</html>



