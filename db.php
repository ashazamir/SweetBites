<?php
// SweetBites database connection (local XAMPP settings).
$host = "localhost";
$dbUser = "root";
$dbPassword = "";
$dbName = "sweetbites_db";

// Return false on errors instead of throwing exceptions, so our friendly messages are shown.
mysqli_report(MYSQLI_REPORT_OFF);

$conn = @new mysqli($host, $dbUser, $dbPassword, $dbName);
if ($conn->connect_error && defined("DB_OPTIONAL")) {
    // The contact form can still work without the database (it uses a backup file).
    error_log("SweetBites DB error: " . $conn->connect_error);
    $conn = null;
} elseif ($conn->connect_error) {
    error_log("SweetBites DB error: " . $conn->connect_error);
    http_response_code(503);
    die("<!DOCTYPE html><html lang='en'><head><meta charset='UTF-8'><title>Temporarily unavailable</title></head><body style='font-family:sans-serif;text-align:center;padding:60px'><h1>SweetBites is temporarily unavailable</h1><p>We could not reach the database. Please try again in a few minutes.</p><p><a href='home.html'>Back to home</a> &middot; <a href='contact.php'>Contact us</a></p></body></html>");
}
if ($conn) { $conn->set_charset("utf8mb4"); }
