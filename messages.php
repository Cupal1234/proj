<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - Pet Adoption Platform</title>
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
                <a href="messages.html" class="nav-link active">Messages <span class="badge" id="messageBadge">0</span></a>
                <a href="profile.html" class="nav-link">Profile</a>
                <a href="#" class="nav-link" id="logoutBtn">Logout</a>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <div class="messages-container">
            <div class="messages-sidebar">
                <h2>Conversations</h2>
                <div id="conversationsList" class="conversations-list">
                    <!-- Conversations will be loaded here -->
                </div>
            </div>
            <div class="messages-main">
                <div id="noConversation" class="no-conversation">
                    <p>Select a conversation to start messaging</p>
                </div>
                <div id="conversationView" class="conversation-view" style="display: none;">
                    <div class="conversation-header">
                        <h3 id="conversationUserName"></h3>
                    </div>
                    <div id="messagesList" class="messages-list">
                        <!-- Messages will be loaded here -->
                    </div>
                    <form id="messageForm" class="message-form">
                        <input type="text" id="messageInput" placeholder="Type a message..." required>
                        <button type="submit" class="btn btn-primary">Send</button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <script src="js/auth.js"></script>
    <script src="js/utils.js"></script>
    <script src="js/messages.js"></script>
</body>
</html>



