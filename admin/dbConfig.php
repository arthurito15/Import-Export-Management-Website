<?php
// Database configuration
$dbHost     = "sql109.epizy.com";
$dbUsername = "epiz_33671842";
$dbPassword = "YzmwspyNHF7F";
$dbName     = "epiz_33671842_isinternational";

// Create database connection
$db = new mysqli($dbHost, $dbUsername, $dbPassword, $dbName);

// Check connection
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}
?>
