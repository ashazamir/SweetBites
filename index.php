<?php
// Entry point: logged-in users go to their account, everyone else sees the login page first.
session_start();
header("Location: " . (isset($_SESSION["user_id"]) ? "dashboard.php" : "login.php"));
exit();
