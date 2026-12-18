<?php
require_once 'includes/auth.php';


requireLogin();

$roleName = isLibrarian() ? 'Librarian' : 'Member';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Central Municipal Library</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header class="navbar">
        <a href="index.php" class="navbar-brand">Central Municipal Library</a>
        <nav class="navbar-links">
            <a href="index.php">Home</a>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php" class="btn-nav-highlight">Logout</a>
        </nav>
    </header>

    <main class="container">
        <div class="dashboard-grid">
          
            <aside class="sidebar">
                <p class="sidebar-title"><?php echo htmlspecialchars($roleName); ?> Menu</p>
                <ul class="sidebar-menu">
                    <li><a href="dashboard.php" class="active">Dashboard Overview</a></li>

                    <?php if (isMember()): ?>
                        <li><a href="member_catalog.php">Browse Books &amp; Reserve</a></li>
                        <li><a href="member_loans.php">My Loans &amp; Reservations</a></li>
                    <?php endif; ?>

                    <?php if (isLibrarian()): ?>
                        <li><a href="librarian_books.php">Manage Book Inventory</a></li>
                        <li><a href="librarian_loans.php">Manage Loans &amp; Returns</a></li>
                    <?php endif; ?>
                </ul>
            </aside>

           
            <section class="card">
                <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
                <p style="margin: 0.8rem 0;">
                    Role: <span class="badge"><?php echo htmlspecialchars($roleName); ?></span>
                </p>
                <p style="color: var(--text-muted); margin-bottom: 1rem;">
                    You are logged into the Central Municipal Library System.
                    Select an option from the left navigation menu to access your role-specific modules.
                </p>

                <?php if (isMember()): ?>
                    <div class="alert alert-success">
                        <strong>Member Access Active:</strong> You can browse available book copies and track your personal reservations and loans.
                    </div>
                <?php elseif (isLibrarian()): ?>
                    <div class="alert alert-success">
                        <strong>Librarian Access Active:</strong> You have administrative privileges to manage physical book copies, approve reservations, and record book loans/returns.
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </main>

    <footer>
        <p>&copy; 2026 Central Municipal Library System</p>
    </footer>

</body>
</html>