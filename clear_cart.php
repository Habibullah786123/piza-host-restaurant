<?php
require_once 'user/includes/config.php';
require_once 'user/includes/auth.php';

$pageTitle = "Cart Cleared - We Feast";

// Clear the cart
unset($_SESSION['cart']);

// Redirect to cart page with a success message
header("Location: cart.php?cleared=1");
exit();
?>