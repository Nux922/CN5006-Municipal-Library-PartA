<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Central Municipal Library - Home</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
</head>
<body>
    <header class="navbar">
        <a href="index.php" class="navbar-brand">Central Municipal Library</a>
        <nav class="navbar-links">
            <a href="index.php">Home</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php">Dashboard (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a>
                <a href="logout.php" class="btn-nav-highlight">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php" class="btn-nav-highlight">Register</a>
            <?php endif; ?>
        </nav>
    </header>

    
    <main class="container">
       
        <section class="hero-grid">
            <div class="hero-text">
                <h1>Welcome to the Central Municipal Library</h1>
                <p>
                    Explore thousands of physical books, academic journals, and quiet reading spaces
                    right in the heart of our community. Create a member account to reserve copies
                    online and track your active loans effortlessly.
                </p>
                <div class="hero-actions">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="dashboard.php" class="btn btn-primary">Go to My Dashboard</a>
                    <?php else: ?>
                        <a href="register.php" class="btn btn-primary">Become a Member</a>
                        <a href="login.php" class="btn btn-outline">Member / Staff Login</a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="hero-image">
                <img src="pictures/library.jpg" alt="Interior view of the Central Municipal Library">
            </div>
        </section>

        
        <section class="info-map-grid">
            <article class="card">
                <h2>Library Information & Hours</h2>
                <ul class="info-list">
                    <li><strong>Address:</strong> 42 Akadimias Avenue, Athens 106 72</li>
                    <li><strong>Opening Hours:</strong> Monday – Friday: 08:00 – 20:00 | Saturday: 09:00 – 15:00</li>
                    <li><strong>Membership:</strong> Free for all municipal residents. Registration requires a valid library access code.</li>
                    <li><strong>Contact:</strong> info@municipallibrary.gr | +30 210 555 0192</li>
                </ul>
            </article>

            <article class="card">
                <h2>Find Us on the Map</h2>
                <div id="library-map"></div>
            </article>
        </section>
    </main>

    
    <footer>
        <p>&copy; 2026 Central Municipal Library System 
    </footer>

    
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
   
    <script src="js/map.js"></script>
</body>
</html>