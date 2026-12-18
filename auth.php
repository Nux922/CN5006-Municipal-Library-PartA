<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireLogin(): void
{
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
}

function requireRole(int $requiredRoleId): void
{
    requireLogin(); 

    if (!isset($_SESSION['role_id']) || (int)$_SESSION['role_id'] !== $requiredRoleId) {
        http_response_code(403);
        echo "<h1>Forbidden Action</h1>";
        echo "<p>You do not have permission to access this page.</p>";
        echo '<a href="dashboard.php">Return to Dashboard</a>';
        exit();
    }
}

function isLibrarian(): bool
{
    return isset($_SESSION['role_id']) && (int)$_SESSION['role_id'] === 2;
}

function isMember(): bool
{
    return isset($_SESSION['role_id']) && (int)$_SESSION['role_id'] === 1;
}