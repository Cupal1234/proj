<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post a Pet - Pet Adoption Platform</title>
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
                <a href="profile.html" class="nav-link">Profile</a>
                <a href="#" class="nav-link" id="logoutBtn">Logout</a>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <div class="form-container">
            <h1>Post a Pet for Adoption</h1>
            <form id="postPetForm" class="pet-form">
                <div class="form-section">
                    <h2>Basic Information</h2>
                    <div class="form-group">
                        <label for="petName">Pet Name *</label>
                        <input type="text" id="petName" name="petName" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="petType">Type *</label>
                            <select id="petType" name="petType" required>
                                <option value="">Select Type</option>
                                <option value="Dog">Dog</option>
                                <option value="Cat">Cat</option>
                                <option value="Bird">Bird</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="petBreed">Breed *</label>
                            <input type="text" id="petBreed" name="petBreed" required>
                        </div>
                        <div class="form-group">
                            <label for="petAge">Age *</label>
                            <input type="text" id="petAge" name="petAge" placeholder="e.g., 2 years" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="petLocation">Location *</label>
                        <input type="text" id="petLocation" name="petLocation" required>
                    </div>
                    <div class="form-group">
                        <label for="petDescription">Description/Story *</label>
                        <textarea id="petDescription" name="petDescription" rows="5" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="petCondition">Condition</label>
                        <select id="petCondition" name="petCondition">
                            <option value="Rescued">Rescued</option>
                            <option value="Purebred">Purebred</option>
                            <option value="Mixed">Mixed</option>
                            <option value="Healthy">Healthy</option>
                        </select>
                    </div>
                </div>

                <div class="form-section">
                    <h2>Photos</h2>
                    <div class="form-group">
                        <label for="petPhotos">Upload Photos (Multiple) *</label>
                        <input type="file" id="petPhotos" name="petPhotos" multiple accept="image/*" required>
                        <div id="photoPreview" class="photo-preview"></div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Submit for Review</button>
            </form>
        </div>
    </main>

    <script src="js/auth.js"></script>
    <script src="js/utils.js"></script>
    <script src="js/post-pet.js"></script>
</body>
</html>



