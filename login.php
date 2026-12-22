<?php
session_start();
require_once "db.php";

// Already logged in? Go straight to the dashboard.
if (isset($_SESSION["user_id"])) { header("Location: dashboard.php"); exit(); }

function h($text) { return htmlspecialchars($text, ENT_QUOTES, "UTF-8"); }
if (empty($_SESSION["csrf"])) { $_SESSION["csrf"] = bin2hex(random_bytes(32)); }

$message = "";
$notice = isset($_GET["registered"]) ? "Your account has been created. Please log in." : "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    if (!hash_equals($_SESSION["csrf"], $_POST["csrf"] ?? "")) {
        $message = "Your session expired. Please try again.";
    } elseif (($_SESSION["lock_until"] ?? 0) > time()) {
        $message = "Too many failed attempts. Please wait a minute and try again.";
    } elseif ($email === "" || $password === "") {
        $message = "Please enter your email and password.";
    } else {
        $stmt = $conn->prepare("SELECT id, full_name, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if ($user && password_verify($password, $user["password"])) {
            session_regenerate_id(true);
            unset($_SESSION["fails"], $_SESSION["lock_until"]);
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["full_name"] = $user["full_name"];
            header("Location: dashboard.php");
            exit();
        }
        $_SESSION["fails"] = ($_SESSION["fails"] ?? 0) + 1;
        if ($_SESSION["fails"] >= 5) { $_SESSION["lock_until"] = time() + 60; $_SESSION["fails"] = 0; }
        $message = "Incorrect email or password. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SweetBites</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<a class="skip-link" href="#main">Skip to main content</a>
<header class="site-header"><div class="container header-content">
    <a class="logo" href="home.html" aria-label="SweetBites home"><span class="logo-icon" aria-hidden="true">&#9825;</span><span>Sweet<span class="logo-accent">Bites</span></span></a>
    <nav class="main-nav" aria-label="Main navigation"><a href="home.html">Home</a><a href="menu.php">Menu</a><a href="about.html">About Us</a><a href="contact.php">Contact</a><a class="active" href="login.php">Login</a><a class="nav-register" href="register.php">Register</a></nav>
</div></header>
<main id="main" class="auth-section"><div class="container"><section class="auth-card">
    <p class="eyebrow" style="text-align:center">WELCOME BACK</p>
    <h1>Login to SweetBites</h1>
    <p class="auth-intro">Sign in to continue to your account.</p>
    <?php if ($notice !== ""): ?><p class="alert success" role="status"><?php echo h($notice); ?></p><?php endif; ?>
    <?php if ($message !== ""): ?><p class="alert" role="alert"><?php echo h($message); ?></p><?php endif; ?>
    <form class="auth-form" method="POST" action="login.php">
        <input type="hidden" name="csrf" value="<?php echo h($_SESSION["csrf"]); ?>">
        <div class="form-field"><label for="email">Email Address</label><input id="email" name="email" type="email" value="<?php echo h($email); ?>" autocomplete="email" required></div>
        <div class="form-field"><label for="password">Password</label><input id="password" name="password" type="password" autocomplete="current-password" required></div>
        <button class="button button-primary auth-submit" type="submit">Login <span aria-hidden="true">&rarr;</span></button>
    </form>
    <p class="auth-switch">New to SweetBites? <a href="register.php">Create an account</a></p>
</section></div></main>
<footer class="site-footer"><div class="container footer-content"><a class="logo footer-logo" href="home.html">&#9825; Sweet<span class="logo-accent">Bites</span></a><p>Made for students, shared with sweetness.</p><p class="copyright">&copy; 2026 SweetBites. Student web programming project.</p></div></footer>
</body>
</html>
