<?php
session_start();
require_once "db.php";

// Only logged-in users may see this page.
if (!isset($_SESSION["user_id"])) { header("Location: login.php"); exit(); }

function h($text) { return htmlspecialchars($text, ENT_QUOTES, "UTF-8"); }

// Load the account details from the database.
$userId = (int) $_SESSION["user_id"];
$stmt = $conn->prepare("SELECT full_name, email, created_at, role FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// The account no longer exists: end the session.
if (!$user) { header("Location: logout.php"); exit(); }

$name = $user["full_name"];
$initial = mb_strtoupper(mb_substr($name, 0, 1, "UTF-8"), "UTF-8");
$memberSince = date("j F Y", strtotime($user["created_at"]));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account | SweetBites</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<a class="skip-link" href="#main">Skip to main content</a>
<header class="site-header"><div class="container header-content">
    <a class="logo" href="home.html" aria-label="SweetBites home"><span class="logo-icon" aria-hidden="true">&#9825;</span><span>Sweet<span class="logo-accent">Bites</span></span></a>
    <nav class="main-nav" aria-label="Main navigation"><a href="home.html">Home</a><a href="menu.php">Menu</a><a href="about.html">About Us</a><a href="contact.php">Contact</a><a class="active" href="dashboard.php">My Account</a><a class="nav-register" href="logout.php">Logout</a></nav>
</div></header>
<main id="main" class="account-section"><div class="container">
    <div class="account-header">
        <p class="eyebrow">YOUR SWEETBITES ACCOUNT</p>
        <h1>Hello, <?php echo h($name); ?>!</h1>
        <p>Manage your account and jump back to your favourite treats.</p>
    </div>

    <div class="account-grid">
        <section class="account-card" aria-labelledby="profile-title">
            <div class="avatar" aria-hidden="true"><?php echo h($initial); ?></div>
            <h2 id="profile-title">My Profile</h2>
            <dl class="profile-list">
                <div><dt>Full name</dt><dd><?php echo h($name); ?></dd></div>
                <div><dt>Email address</dt><dd><?php echo h($user["email"]); ?></dd></div>
                <div><dt>Member since</dt><dd><?php echo h($memberSince); ?></dd></div>
            </dl>
            <a class="button button-outline" href="logout.php">Logout</a>
        </section>

        <section class="account-card" aria-labelledby="links-title">
            <h2 id="links-title">Quick Links</h2>
            <div class="quick-links">
                <?php if ($user["role"] === "admin"): ?>
                <a class="quick-link" href="manage_products.php"><strong>Manage Products</strong><span>Add, edit or delete menu items.</span></a>
                <a class="quick-link" href="view_messages.php"><strong>Contact Messages</strong><span>Read messages from customers.</span></a>
                <?php endif; ?>
                <a class="quick-link" href="menu.php"><strong>Browse the Menu</strong><span>Cakes, desserts and drinks.</span></a>
                <a class="quick-link" href="menu.php#cart"><strong>My Cart</strong><span>Review your items and total.</span></a>
                <a class="quick-link" href="contact.php"><strong>Contact Us</strong><span>Questions or suggestions.</span></a>
                <a class="quick-link" href="about.html"><strong>About SweetBites</strong><span>Our story and our shop.</span></a>
            </div>
        </section>
    </div>
</div></main>
<footer class="site-footer"><div class="container footer-content"><a class="logo footer-logo" href="home.html">&#9825; Sweet<span class="logo-accent">Bites</span></a><p>Made for students, shared with sweetness.</p><p class="copyright">&copy; 2026 SweetBites. Student web programming project.</p></div></footer>
</body>
</html>
