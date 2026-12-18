<?php
require_once 'includes/auth.php';
requireRole(2); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Inventory - Librarian</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="navbar">
        <a href="index.php" class="navbar-brand">Central Municipal Library</a>
        <nav class="navbar-links">
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php" class="btn-nav-highlight">Logout</a>
        </nav>
    </header>
    <main class="container">
        <div class="card">
            <h2>Manage Book Inventory (Librarian Module)</h2>
            <p style="margin: 1rem 0; color: var(--text-muted);">
            </p>
            <a href="dashboard.php" class="btn btn-outline">&larr; Back to Dashboard</a>
        </div>
    </main>
    <footer>
        <p>&copy; 2026 Central Municipal Library System</p>
    </footer>
</body>
</html>