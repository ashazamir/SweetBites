<?php
session_start();
define("DB_OPTIONAL", true);
require_once "db.php";
if (empty($_SESSION["csrf"])) { $_SESSION["csrf"] = bin2hex(random_bytes(32)); }
function h($t) { return htmlspecialchars($t, ENT_QUOTES, "UTF-8"); }

$name = $email = $message = $feedback = "";
$sent = isset($_GET["sent"]);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // One line per field (also keeps the backup file tidy).
    $name = trim(preg_replace('/\s+/', ' ', $_POST["name"] ?? ""));
    $email = trim($_POST["email"] ?? "");
    $message = trim(preg_replace('/\s+/', ' ', $_POST["message"] ?? ""));

    if (!hash_equals($_SESSION["csrf"], $_POST["csrf"] ?? "")) {
        $feedback = "Your session expired. Please send the form again.";
    } elseif (strlen($name) < 2 || strlen($name) > 100) {
        $feedback = "Please enter your full name.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $feedback = "Please enter a valid email address.";
    } elseif (strlen($message) < 10 || strlen($message) > 1000) {
        $feedback = "Your message should be 10 to 1000 characters.";
    } else {
        $saved = false;
        if ($conn) {
            $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $name, $email, $message);
            $saved = $stmt->execute();
            $stmt->close();
        }
        if (!$saved) {
            // Database unavailable: keep the message in a backup file so it is not lost.
            $entry = "Date: " . date("Y-m-d H:i") . "\nName: $name\nEmail: $email\nMessage: $message\n\n";
            $saved = file_put_contents(__DIR__ . "/data/messages.txt", $entry, FILE_APPEND | LOCK_EX) !== false;
        }
        if ($saved) {
            header("Location: contact.php?sent=1");
            exit();
        }
        $feedback = "Sorry, your message could not be saved.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Contact SweetBites with your questions or suggestions.">
    <title>Contact Us | SweetBites</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<a class="skip-link" href="#main">Skip to main content</a>
    <header class="site-header">
        <div class="container header-content">
            <a class="logo" href="home.html" aria-label="SweetBites home">
                <span class="logo-icon" aria-hidden="true">&#9825;</span>
                <span>Sweet<span class="logo-accent">Bites</span></span>
            </a>
            <nav class="main-nav" aria-label="Main navigation">
                <a href="home.html">Home</a>
                <a href="menu.php">Menu</a>
                <a href="about.html">About Us</a>
                <a class="active" href="contact.php">Contact</a>
                <a class="nav-cart" href="menu.php#cart">&#128722; Cart<span class="cart-count">0</span></a>
                <a class="nav-register" href="dashboard.php">My Account</a>
            </nav>
        </div>
    </header>

    <main id="main">
        <section class="page-hero">
            <div class="container">
                <p class="eyebrow">GET IN TOUCH</p>
                <h1>Contact <span>Us</span></h1>
                <p>Have a question or suggestion? We would love to hear from you!</p>
            </div>
        </section>

        <section class="section-padding">
            <div class="container contact-grid">
                <form class="form" id="contactForm" method="POST" action="contact.php" novalidate>
                    <input type="hidden" name="csrf" value="<?php echo h($_SESSION["csrf"]); ?>">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" placeholder="Enter your name" autocomplete="name" value="<?php echo h($name); ?>">
                    <span class="field-error" id="name-error"></span>

                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" autocomplete="email" value="<?php echo h($email); ?>">
                    <span class="field-error" id="email-error"></span>

                    <label for="message">Your Message</label>
                    <textarea id="message" name="message" rows="5" placeholder="Write your message"><?php echo h($message); ?></textarea>
                    <span class="field-error" id="message-error"></span>

                    <button class="button button-primary" type="submit">Send Message</button>
                    <p class="form-feedback" id="formFeedback" role="status" aria-live="polite"><?php echo $sent ? "Thank you! Your message has been sent." : h($feedback); ?></p>
                </form>

                <aside class="contact-info">
                    <p class="eyebrow">VISIT OR CALL</p>
                    <h2 style="margin-top:0">We&rsquo;d love to see you</h2>
                    <h3>Opening hours</h3>
                    <p>Monday &ndash; Saturday: 10:00 am &ndash; 9:00 pm</p>
                    <p>Sunday: 12:00 pm &ndash; 6:00 pm</p>
                    <h3>Email</h3>
                    <p>hello@sweetbites.example</p>
                    <h3>Phone</h3>
                    <p>+60 12-345 6789</p>
                    <p style="margin-top:18px;font-size:.8rem">Sample contact details for this student project.</p>
                </aside>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-content">
            <a class="logo footer-logo" href="home.html">&#9825; Sweet<span class="logo-accent">Bites</span></a>
            <p>Made for students, shared with sweetness.</p>
            <p class="copyright">&copy; 2026 SweetBites. Student web programming project.</p>
        </div>
    </footer>
    <script src="js/script.js"></script>
</body>
</html>
