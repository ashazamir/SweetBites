<?php
require_once "db.php";

function h($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, "UTF-8");
}

$result = $conn->query("SELECT * FROM products ORDER BY id DESC");

if (!$result) {
    die("Unable to load products. Please check the database.");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Browse the SweetBites menu of cakes, desserts and drinks.">

    <title>SweetBites | Our Menu</title>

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
            <a class="active" href="menu.php">Menu</a>
            <a href="about.html">About Us</a>
            <a href="contact.php">Contact</a>

            <a class="nav-cart" href="menu.php#cart">
                &#128722; Cart
                <span class="cart-count">0</span>
            </a>

            <a class="nav-register" href="dashboard.php">My Account</a>
        </nav>

    </div>
</header>

<main id="main">

    <section class="page-hero">
        <div class="container">

            <p class="eyebrow">MADE WITH LOVE &#9825;</p>

            <h1>Our <span>Delicious</span> Menu</h1>

            <p>
                Discover your favourite cakes, desserts and drinks.
                A little sweetness makes every moment special.
            </p>

        </div>
    </section>


    <section class="section-padding">
        <div class="container">

            <!-- Search and Category Filters -->

            <div class="toolbar">

                <div class="filters" role="group" aria-label="Filter menu by category">

                    <button class="filter-btn active" type="button" data-filter="all">
                        All
                    </button>

                    <button class="filter-btn" type="button" data-filter="cakes">
                        Cakes
                    </button>

                    <button class="filter-btn" type="button" data-filter="desserts">
                        Desserts
                    </button>

                    <button class="filter-btn" type="button" data-filter="drinks">
                        Drinks
                    </button>

                </div>

                <input
                    class="search-box"
                    id="menu-search"
                    type="search"
                    placeholder="Search the menu..."
                    aria-label="Search the menu">

            </div>


            <!-- Products Loaded from Database -->

            <div class="product-grid menu-grid">

                <?php while ($product = $result->fetch_assoc()): ?>

                    <article
                        class="product-card"
                        data-category="<?php echo strtolower(h($product['category'])); ?>">

                        <img
                            src="images/<?php echo h($product['image']); ?>"
                            alt="<?php echo h($product['name']); ?>"
                            loading="lazy">

                        <div class="product-info">

                            <span class="product-tag">
                                <?php echo h($product['category']); ?>
                            </span>

                            <h3>
                                <?php echo h($product['name']); ?>
                            </h3>

                            <p>
                                <?php echo h($product['description']); ?>
                            </p>

                            <div class="product-bottom">

                                <span class="price">
                                    RM <?php echo number_format((float)$product['price'], 2); ?>
                                </span>

                                <button
                                    class="btn-add"
                                    type="button"
                                    data-name="<?php echo h($product['name']); ?>"
                                    data-price="<?php echo h($product['price']); ?>">

                                    Add to Cart +

                                </button>

                            </div>

                        </div>

                    </article>

                <?php endwhile; ?>

            </div>


            <p class="no-results" id="no-results">
                Sorry, no treats match your search.
            </p>


            <!-- Shopping Cart -->

            <section class="cart-box" id="cart" aria-label="Shopping cart">

                <h2>Your Shopping Cart</h2>

                <ul class="cart-list" id="cart-items"></ul>

                <p class="cart-total">
                    <span>Total</span>
                    <span id="cart-total">RM 0.00</span>
                </p>

                <div class="cart-actions">

                    <button class="button button-primary" id="checkout" type="button">
                        Place Order
                    </button>

                    <button class="button button-outline" id="clear-cart" type="button">
                        Clear Cart
                    </button>

                </div>

                <p
                    class="cart-message"
                    id="cart-message"
                    role="status"
                    aria-live="polite">
                </p>

            </section>

        </div>
    </section>

</main>


<footer class="site-footer">

    <div class="container footer-content">

        <a class="logo footer-logo" href="home.html">
            &#9825; Sweet<span class="logo-accent">Bites</span>
        </a>

        <p>Made for students, shared with sweetness.</p>

        <p class="copyright">
            &copy; 2026 SweetBites. Student web programming project.
        </p>

    </div>

</footer>


<script src="js/script.js"></script>

</body>
</html>