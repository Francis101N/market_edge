<?php
session_start();
include('connection/connect.php');

// Helper function to fetch live conversion and format USD string
function get_usd_display($amount_naira)
{
    $api_key = 'f7564bb116b53be00b447ea0';
    $url = "https://v6.exchangerate-api.com/v6/{$api_key}/pair/NGN/USD";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 3);
    $response = curl_exec($ch);
    curl_close($ch);

    if ($response) {
        $data = json_decode($response, true);
        if (isset($data['result']) && $data['result'] === 'success') {
            $rate = $data['conversion_rate'];
            $total_usd = $amount_naira * $rate;
            return " / $" . number_format($total_usd, 2) . " USD";
        }
    }
    return "";
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Create cart session if not exists
    if (!isset($_SESSION['cart_id'])) {
        $_SESSION['cart_id'] = session_id();
    }

    $session_id = $_SESSION['cart_id'];

    // Collect form data
    $book_id  = isset($_POST['book_id']) ? intval($_POST['book_id']) : 0;
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

    // Validate quantity
    if ($quantity < 1) {
        $error = "Quantity must be at least 1";
        include('book-details.php');
        exit;
    }

    // Fetch book
    $stmt = $db->prepare("SELECT * FROM books WHERE id = ?");
    $stmt->bind_param("i", $book_id);
    $stmt->execute();

    $result = $stmt->get_result();
    $book = $result->fetch_assoc();

    // Validate book
    if (!$book) {
        $error = "Book not found";
        include('book-details.php');
        exit;
    }

    $price = $book['price'];
    $total = $price * $quantity;

    // Check if book already exists in cart
    $check = $db->prepare("
        SELECT * FROM cart
        WHERE session_id = ? AND book_id = ?
    ");

    $check->bind_param("si", $session_id, $book_id);
    $check->execute();

    $cartResult = $check->get_result();

    // UPDATE EXISTING CART ITEM
    if ($cartResult->num_rows > 0) {

        $cartItem = $cartResult->fetch_assoc();

        $new_quantity = $cartItem['quantity'] + $quantity;
        $new_total = $price * $new_quantity;

        $update = $db->prepare("
            UPDATE cart
            SET quantity = ?, total = ?
            WHERE session_id = ? AND book_id = ?
        ");

        $update->bind_param(
            "idsi",
            $new_quantity,
            $new_total,
            $session_id,
            $book_id
        );

        if ($update->execute()) {
            $usd_display = get_usd_display($new_total);
            $success = "Book quantity updated successfully. Total: ₦" . number_format($new_total) . $usd_display;
            include('cart.php');
            exit;
        } else {
            $error = "Unable to update cart";
            include('book-details.php');
            exit;
        }
    } else {

        // INSERT NEW CART ITEM
        $insert = $db->prepare("
            INSERT INTO cart
            (session_id, book_id, quantity, price, total)
            VALUES (?, ?, ?, ?, ?)
        ");

        $insert->bind_param(
            "siidd",
            $session_id,
            $book_id,
            $quantity,
            $price,
            $total
        );

        if ($insert->execute()) {
            $usd_display = get_usd_display($total);
            $success = "Book added to cart successfully. Total: ₦" . number_format($total) . $usd_display;
            include('cart.php');
            exit;
        } else {
            $error = "Unable to add to cart";
            include('book-details.php');
            exit;
        }
    }
} else {
    header("Location: index.php");
    exit;
}
