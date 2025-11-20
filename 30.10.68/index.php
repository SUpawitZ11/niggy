<?php
session_start();

// Ensure the session variable 'full_name' is set for testing purposes
if (!isset($_SESSION['full_name'])) {
	$_SESSION['full_name'] = "Guest"; // Default value if not set
}

echo "Welcome, " . $_SESSION['full_name'] . "|";
?>