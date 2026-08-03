<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('connection/connect.php');

$token = $_GET['token'] ?? null;
if (!$token) {
    die("Access denied: Invalid transmission parameters.");
}

// Decode product identity parameters safely
$book_id = intval(base64_decode($token));
$session_id = $_SESSION['cart_id'] ?? session_id();
$user_email = $_SESSION['user_email'] ?? ''; // Added secure fallback mapping option

if ($book_id <= 0) {
    die("Access denied: Invalid identity mapping signature.");
}

/* 1. UPGRADED HYBRID GATEKEEPER: VERIFY TRANSACTION VIA SESSION OR EMAIL LEDGER PATHWAYS */
$accessStmt = $db->prepare("
    SELECT o.id 
    FROM orders o
    WHERE (o.session_id = ? OR (o.email = ? AND ? != ''))
      AND o.payment_status = 'success'
      AND FIND_IN_SET(?, o.book_id) > 0
");
// Checking against both active browser session identity string AND absolute email ownership profile
$accessStmt->bind_param("sssi", $session_id, $user_email, $user_email, $book_id);
$accessStmt->execute();
$hasAccess = $accessStmt->get_result()->num_rows > 0;

if (!$hasAccess) {
    die("Access denied: No verified ledger clearing token matched for this asset.");
}

/* 2. FETCH FILE PATH PARAMETERS FROM THE DICTIONARY INDEX */
$stmt = $db->prepare("SELECT * FROM books WHERE id = ?");
$stmt->bind_param("i", $book_id);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();

if (!$book || empty($book['file_pdf'])) {
    die("Asset allocation exception: Target binary file not found on server index.");
}

// Define absolute path pointing straight inside your secure admin directories
$file_path = "./cooladmin/uploads/pdfs/" . $book['file_pdf'];

if (file_exists($file_path)) {
    // Inject browser stream instructions to force an instant file download attachment download routine
    header('Content-Description: File Transfer');
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . basename($book['name'] . '.pdf') . '"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($file_path));

    // Clear output buffer spaces cleanly to prevent payload fragmentation corruption risks
    if (ob_get_level()) {
        ob_end_clean();
    }
    flush();
    readfile($file_path);
    exit;
} else {
    die("System Node Error: The target server binary file is missing from physical storage allocations.");
}
