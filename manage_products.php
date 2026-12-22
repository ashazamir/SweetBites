<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

function h($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, "UTF-8");
}

// Only an admin account may change the menu.
$check = $conn->prepare("SELECT role FROM users WHERE id = ?");
$check->bind_param("i", $_SESSION["user_id"]);
$check->execute();
$account = $check->get_result()->fetch_assoc();
$check->close();
if (($account["role"] ?? "") !== "admin") {
    http_response_code(403);
    die("Access denied: admin account required. <a href='dashboard.php'>Back</a>");
}
if (empty($_SESSION["csrf"])) { $_SESSION["csrf"] = bin2hex(random_bytes(32)); }

// Images that already exist in the images folder.
$images = array_map("basename", glob(__DIR__ . "/images/*.{jpg,jpeg,png}", GLOB_BRACE));

$message = "";
$editProduct = null;

// Add, Edit or Delete product
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $action = $_POST["action"] ?? "";

    if (!hash_equals($_SESSION["csrf"], $_POST["csrf"] ?? "")) {
        http_response_code(400);
        die("Invalid request. Please reload the page.");
    }
    if ($action !== "delete" && (trim($_POST["name"] ?? "") === ""
            || !is_numeric($_POST["price"] ?? "") || $_POST["price"] < 0
            || !in_array($_POST["category"] ?? "", ["Cakes", "Desserts", "Drinks"], true)
            || !in_array($_POST["image"] ?? "", $images, true))) {
        $message = "Please enter a name, a valid price, a category and an image.";
        $action = "";
    }

    // Add product
    if ($action === "add") {
        $name = trim($_POST["name"]);
        $description = trim($_POST["description"]);
        $price = $_POST["price"];
        $category = trim($_POST["category"]);
        $image = trim($_POST["image"]);

        if ($name !== "" && $price !== "" && $category !== "") {
            $stmt = $conn->prepare(
                "INSERT INTO products (name, description, price, category, image)
                 VALUES (?, ?, ?, ?, ?)"
            );

            $stmt->bind_param("ssdss",
                $name, $description, $price, $category, $image
            );

            if ($stmt->execute()) {
                header("Location: manage_products.php?added=1");
                exit();
            }

            $message = "Could not add product.";
            $stmt->close();
        } else {
            $message = "Please complete the required fields.";
        }
    }

    // Update product
    if ($action === "update") {
        $id = (int) $_POST["id"];
        $name = trim($_POST["name"]);
        $description = trim($_POST["description"]);
        $price = $_POST["price"];
        $category = trim($_POST["category"]);
        $image = trim($_POST["image"]);

        $stmt = $conn->prepare(
            "UPDATE products
             SET name = ?, description = ?, price = ?, category = ?, image = ?
             WHERE id = ?"
        );

        $stmt->bind_param("ssdssi",
            $name, $description, $price, $category, $image, $id
        );

        if ($stmt->execute()) {
            header("Location: manage_products.php?updated=1");
            exit();
        }

        $message = "Could not update product.";
        $stmt->close();
    }

    // Delete product
    if ($action === "delete") {
        $id = (int) $_POST["id"];

        $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            header("Location: manage_products.php?deleted=1");
            exit();
        }

        $message = "Could not delete product.";
        $stmt->close();
    }
}

// Edit product: get existing information
if (isset($_GET["edit"])) {
    $id = (int) $_GET["edit"];

    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $editProduct = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Get all products
$result = $conn->query("SELECT * FROM products ORDER BY id DESC");

if (isset($_GET["added"])) {
    $message = "Product added successfully!";
} elseif (isset($_GET["updated"])) {
    $message = "Product updated successfully!";
} elseif (isset($_GET["deleted"])) {
    $message = "Product deleted successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products | SweetBites</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
<a class="skip-link" href="#main">Skip to main content</a>
<header class="site-header"><div class="container header-content">
    <a class="logo" href="home.html" aria-label="SweetBites home"><span class="logo-icon" aria-hidden="true">&#9825;</span><span>Sweet<span class="logo-accent">Bites</span></span></a>
    <nav class="main-nav" aria-label="Main navigation"><a href="home.html">Home</a><a href="menu.php">Menu</a><a href="about.html">About Us</a><a href="contact.php">Contact</a><a href="dashboard.php">My Account</a><a class="nav-register" href="logout.php">Logout</a></nav>
</div></header>
<main id="main" class="container admin">

    <h1>Manage Products</h1>

    <?php if ($message !== ""): ?>
        <p><?php echo h($message); ?></p>
    <?php endif; ?>

    <section>
        <h2>
            <?php echo $editProduct ? "Edit Product" : "Add New Product"; ?>
        </h2>

        <form method="POST" action="manage_products.php">

            <input type="hidden" name="csrf" value="<?php echo h($_SESSION["csrf"]); ?>">
            <input type="hidden" name="action"
                value="<?php echo $editProduct ? "update" : "add"; ?>">

            <?php if ($editProduct): ?>
                <input type="hidden" name="id"
                    value="<?php echo h($editProduct["id"]); ?>">
            <?php endif; ?>

            <p>
                <label>Product Name</label><br>
                <input type="text" name="name"
                    value="<?php echo h($editProduct["name"] ?? ""); ?>"
                    required>
            </p>

            <p>
                <label>Description</label><br>
                <textarea name="description"><?php
                    echo h($editProduct["description"] ?? "");
                ?></textarea>
            </p>

            <p>
                <label>Price (RM)</label><br>
                <input type="number" name="price" step="0.01" min="0"
                    value="<?php echo h($editProduct["price"] ?? ""); ?>"
                    required>
            </p>

            <p>
                <label>Category</label><br>
                <select name="category" required>
                    <option value="">Select Category</option>

                    <?php
                    $categories = ["Cakes", "Desserts", "Drinks"];

                    foreach ($categories as $category):
                        $selected = (
                            ($editProduct["category"] ?? "") === $category
                        ) ? "selected" : "";
                    ?>
                        <option value="<?php echo h($category); ?>"
                            <?php echo $selected; ?>>
                            <?php echo h($category); ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </p>

            <p>
                <label>Image</label><br>
                <select name="image" required>
                    <?php foreach ($images as $file): ?>
                        <option <?php echo ($editProduct["image"] ?? "") === $file ? "selected" : ""; ?>><?php echo h($file); ?></option>
                    <?php endforeach; ?>
                </select>
            </p>

            <button type="submit">
                <?php echo $editProduct ? "Update Product" : "Add Product"; ?>
            </button>

            <?php if ($editProduct): ?>
                <a href="manage_products.php">Cancel</a>
            <?php endif; ?>

        </form>
    </section>

    <hr>

    <h2>Product List</h2>

    <div style="overflow-x:auto"><table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>Category</th>
            <th>Actions</th>
        </tr>

        <?php while ($product = $result->fetch_assoc()): ?>

        <tr>
            <td><?php echo h($product["id"]); ?></td>
            <td><?php echo h($product["name"]); ?></td>
            <td>RM <?php echo h($product["price"]); ?></td>
            <td><?php echo h($product["category"]); ?></td>

            <td>
                <a href="manage_products.php?edit=<?php
                    echo h($product["id"]);
                ?>">Edit</a>

                <form method="POST" action="manage_products.php"
                    style="display:inline;"
                    onsubmit="return confirm('Are you sure you want to delete this product?');">

                    <input type="hidden" name="csrf" value="<?php echo h($_SESSION["csrf"]); ?>">
            <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id"
                        value="<?php echo h($product["id"]); ?>">

                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>

        <?php endwhile; ?>

    </table></div>

    <p><a href="dashboard.php">Back to Dashboard</a></p>

</main>

<footer class="site-footer"><div class="container footer-content"><a class="logo footer-logo" href="home.html">&#9825; Sweet<span class="logo-accent">Bites</span></a><p>Made for students, shared with sweetness.</p><p class="copyright">&copy; 2026 SweetBites. Student web programming project.</p></div></footer>
</body>
</html>