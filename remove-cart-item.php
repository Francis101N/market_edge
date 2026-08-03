<?php
session_start();
include('connection/connect.php');

// Ensure session cart exists
if (!isset($_SESSION['cart_id'])) {
    $_SESSION['cart_id'] = session_id();
}

$session_id = $_SESSION['cart_id'];

/* Validate encoded ID */
if (!isset($_GET['id'])) {
    $error = "Invalid cart item.";
    include('cart.php');
    exit;
}

/* Decode ID */
$cart_id = base64_decode($_GET['id']);

/* Ensure it's valid after decode */
if (!is_numeric($cart_id)) {
    $error = "Invalid cart item.";
    include('cart.php');
    exit;
}

$cart_id = intval($cart_id);

/* Delete item safely */
$stmt = $db->prepare("
    DELETE FROM cart 
    WHERE id = ? AND session_id = ?
");

$stmt->bind_param("is", $cart_id, $session_id);

if ($stmt->execute()) {

    if ($stmt->affected_rows > 0) {
        $success = "Item removed from cart successfully.";
    } else {
        $error = "Item not found or already removed.";
    }
} else {
    $error = "Failed to remove item.";
}

$stmt->close();

/* Return to cart page with message */
include('cart.php');
exit;
