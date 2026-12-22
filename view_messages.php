<?php
session_start();
require_once "db.php";
function h($t) { return htmlspecialchars((string)$t, ENT_QUOTES, "UTF-8"); }

if (!isset($_SESSION["user_id"])) { header("Location: login.php"); exit(); }

// Only an admin account may read customer messages.
$check = $conn->prepare("SELECT role FROM users WHERE id = ?");
$check->bind_param("i", $_SESSION["user_id"]);
$check->execute();
$account = $check->get_result()->fetch_assoc();
$check->close();
if (($account["role"] ?? "") !== "admin") {
    http_response_code(403);
    die("Access denied: admin account required. <a href='dashboard.php'>Back</a>");
}

$result = $conn->query("SELECT id, name, email, message, created_at FROM contact_messages ORDER BY created_at DESC, id DESC");
$rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Messages | SweetBites</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<a class="skip-link" href="#main">Skip to main content</a>
<header class="site-header"><div class="container header-content">
    <a class="logo" href="home.html" aria-label="SweetBites home"><span class="logo-icon" aria-hidden="true">&#9825;</span><span>Sweet<span class="logo-accent">Bites</span></span></a>
    <nav class="main-nav" aria-label="Main navigation"><a href="home.html">Home</a><a href="menu.php">Menu</a><a href="about.html">About Us</a><a href="contact.php">Contact</a><a href="dashboard.php">My Account</a><a class="nav-register" href="logout.php">Logout</a></nav>
</div></header>
<main id="main" class="container admin">
    <h1>Contact Messages</h1>
    <p><?php echo count($rows); ?> message(s) received.</p>
    <div style="overflow-x:auto"><table>
        <tr><th>ID</th><th>Date</th><th>Name</th><th>Email</th><th>Message</th></tr>
        <?php foreach ($rows as $r): ?>
        <tr><td><?php echo h($r["id"]); ?></td><td><?php echo h($r["created_at"]); ?></td><td><?php echo h($r["name"]); ?></td><td><?php echo h($r["email"]); ?></td><td><?php echo h($r["message"]); ?></td></tr>
        <?php endforeach; ?>
        <?php if (!$rows): ?><tr><td colspan="5">No messages yet.</td></tr><?php endif; ?>
    </table></div>
    <p><a href="dashboard.php">Back to Dashboard</a></p>
</main>
<footer class="site-footer"><div class="container footer-content"><a class="logo footer-logo" href="home.html">&#9825; Sweet<span class="logo-accent">Bites</span></a><p>Made for students, shared with sweetness.</p><p class="copyright">&copy; 2026 SweetBites. Student web programming project.</p></div></footer>
</body>
</html>
