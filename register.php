<?php
session_start();
require_once "db.php";

// Already logged in? No need to register again.
if (isset($_SESSION["user_id"])) { header("Location: dashboard.php"); exit(); }

function h($text) { return htmlspecialchars($text, ENT_QUOTES, "UTF-8"); }
if (empty($_SESSION["csrf"])) { $_SESSION["csrf"] = bin2hex(random_bytes(32)); }

$message = "";
$name = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    if (!hash_equals($_SESSION["csrf"], $_POST["csrf"] ?? "")) {
        $message = "Your session expired. Please try again.";
    } elseif ($name === "" || $email === "" || $password === "" || $confirmPassword === "") {
        $message = "Please complete all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
    } elseif (strlen($password) < 8) {
        $message = "Your password must contain at least 8 characters.";
    } elseif ($password !== $confirmPassword) {
        $message = "The passwords do not match.";
    } else {
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $existing = $check->get_result();
        $check->close();

        if ($existing->num_rows > 0) {
            $message = "This email is already registered. Please log in instead.";
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $name, $email, $passwordHash);
            if ($stmt->execute()) {
                $stmt->close();
                // Account created: send the user to the login page.
                header("Location: login.php?registered=1");
                exit();
            }
            $stmt->close();
            $message = "Registration could not be completed. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | SweetBites</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<a class="skip-link" href="#main">Skip to main content</a>
<header class="site-header"><div class="container header-content">
    <a class="logo" href="home.html" aria-label="SweetBites home"><span class="logo-icon" aria-hidden="true">&#9825;</span><span>Sweet<span class="logo-accent">Bites</span></span></a>
    <nav class="main-nav" aria-label="Main navigation"><a href="home.html">Home</a><a href="menu.php">Menu</a><a href="about.html">About Us</a><a href="contact.php">Contact</a><a href="login.php">Login</a><a class="nav-register active" href="register.php">Register</a></nav>
</div></header>
<main id="main" class="auth-section"><div class="container"><section class="auth-card">
    <p class="eyebrow" style="text-align:center">JOIN THE SWEETBITES FAMILY</p>
    <h1>Create an Account</h1>
    <p class="auth-intro">Register to enjoy your SweetBites experience.</p>
    <?php if ($message !== ""): ?><p class="alert" role="alert"><?php echo h($message); ?></p><?php endif; ?>
    <form class="auth-form" method="POST" action="register.php">
        <input type="hidden" name="csrf" value="<?php echo h($_SESSION["csrf"]); ?>">
        <div class="form-field"><label for="full_name">Full Name</label><input id="full_name" name="full_name" type="text" maxlength="100" value="<?php echo h($name); ?>" autocomplete="name" required></div>
        <div class="form-field"><label for="email">Email Address</label><input id="email" name="email" type="email" maxlength="100" value="<?php echo h($email); ?>" autocomplete="email" required></div>
        <div class="form-field"><label for="password">Password</label><input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required></div>
        <div class="form-field"><label for="confirm_password">Confirm Password</label><input id="confirm_password" name="confirm_password" type="password" minlength="8" autocomplete="new-password" required></div>
        <button class="button button-primary auth-submit" type="submit">Create Account <span aria-hidden="true">&hearts;</span></button>
    </form>
    <p class="auth-switch">Already have an account? <a href="login.php">Login here</a></p>
</section></div></main>
<footer class="site-footer"><div class="container footer-content"><a class="logo footer-logo" href="home.html">&#9825; Sweet<span class="logo-accent">Bites</span></a><p>Made for students, shared with sweetness.</p><p class="copyright">&copy; 2026 SweetBites. Student web programming project.</p></div></footer>
</body>
</html>
