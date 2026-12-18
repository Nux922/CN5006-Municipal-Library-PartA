<?php
session_start();
require_once 'includes/db.php';


if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$errors = [];
$successMessage = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $roleId   = (int)($_POST['role_id'] ?? 0);
    $regCode  = trim($_POST['reg_code'] ?? '');

   
    if (strlen($username) < 3) {
        $errors[] = "Username must be at least 3 characters long.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please provide a valid email address.";
    }
    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters long.";
    }
    if ($roleId !== 1 && $roleId !== 2) {
        $errors[] = "Invalid role selected.";
    }

    
    if ($roleId === 1 && $regCode !== 'MEMB2026') {
        $errors[] = "Invalid Member registration code.";
    } elseif ($roleId === 2 && $regCode !== 'LIBR2026') {
        $errors[] = "Invalid Librarian registration code.";
    }

  
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE username = :username OR email = :email");
        $stmt->execute(['username' => $username, 'email' => $email]);
        if ($stmt->fetch()) {
            $errors[] = "Username or Email is already registered.";
        }
    }

   
    if (empty($errors)) {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $insertStmt = $pdo->prepare(
            "INSERT INTO users (username, email, password_hash, role_id) 
             VALUES (:username, :email, :password_hash, :role_id)"
        );
        $insertStmt->execute([
            'username'      => $username,
            'email'         => $email,
            'password_hash' => $passwordHash,
            'role_id'       => $roleId
        ]);

        $successMessage = "Registration successful! You can now log in.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Municipal Library</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header class="navbar">
        <a href="index.php" class="navbar-brand">Central Municipal Library</a>
        <nav class="navbar-links">
            <a href="index.php">Home</a>
            <a href="login.php">Login</a>
            <a href="register.php" class="btn-nav-highlight">Register</a>
        </nav>
    </header>

    <main class="container">
        <div class="card form-wrapper">
            <h2>Create an Account</h2>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <?php foreach ($errors as $error): ?>
                        <p><?php echo htmlspecialchars($error); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($successMessage): ?>
                <div class="alert alert-success">
                    <p><?php echo htmlspecialchars($successMessage); ?> <a href="login.php"><strong>Click here to Login</strong></a>.</p>
                </div>
            <?php endif; ?>

            <form id="registerForm" method="POST" action="register.php" novalidate>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" required>
                    <span class="error-text" id="usernameError"></span>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                    <span class="error-text" id="emailError"></span>
                </div>

                <div class="form-group">
                    <label for="password">Password (min 6 characters)</label>
                    <input type="password" id="password" name="password" required>
                    <span class="error-text" id="passwordError"></span>
                </div>

                <div class="form-group">
                    <label for="role_id">Account Role</label>
                    <select id="role_id" name="role_id">
                        <option value="1" <?php echo (($_POST['role_id'] ?? '') == '1') ? 'selected' : ''; ?>>Member</option>
                        <option value="2" <?php echo (($_POST['role_id'] ?? '') == '2') ? 'selected' : ''; ?>>Librarian</option>
                    </select>
                    <span class="error-text" id="roleError"></span>
                </div>

                <div class="form-group">
                    <label for="reg_code">Library Registration Code</label>
                    <input type="text" id="reg_code" name="reg_code" placeholder="Provided by Library Administration" required>
                    <span class="error-text" id="codeError"></span>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">Register</button>
            </form>
        </div>
    </main>

    <footer>
        <p>&copy; 2026 Central Municipal Library System &mdash;</p>
    </footer>

    <script src="js/validation.js"></script>
</body>
</html>