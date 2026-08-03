<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('connection/connect.php');

// 1. Parameter Validation Gatekeeper
if (!isset($_GET['sys_id']) || empty($_GET['sys_id'])) {
    header("Location: home");
    exit();
}

$system_id = base64_decode($_GET['sys_id']);
$user_email = isset($_SESSION['user_email']) ? $_SESSION['user_email'] : '';

// 2. Strict Purchase Verification
// Verifies that the item has a cleared payment ledger match against the customer's email
$checkHistory = $db->prepare("
    SELECT id FROM system_payments 
    WHERE system_id = ? AND payer_email = ? AND payment_status = 'COMPLETED' 
    LIMIT 1
");
$checkHistory->bind_param("is", $system_id, $user_email);
$checkHistory->execute();
$historyResult = $checkHistory->get_result();

if ($historyResult->num_rows === 0) {
    // Kick back if no matching completed purchase records exist
    header("Location: home");
    exit();
}
$checkHistory->close();

// 3. Retrieve Target File Allocation Metadata
$stmt = $db->prepare("SELECT title, zip_file FROM systems WHERE id = ?");
$stmt->bind_param("i", $system_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $system = $result->fetch_assoc();
} else {
    header("Location: home");
    exit();
}
$stmt->close();

if (empty($system['zip_file'])) {
    die("Asset allocation exception: Target binary archive file path not found on server index.");
}

// 4. Build Path & Execute Secure File Stream
$file_path = "./cooladmin/uploads/zip_files/" . $system['zip_file'];

if (file_exists($file_path)) {
    // Clear any active execution layout buffers to guarantee zip integrity
    if (ob_get_level()) {
        ob_end_clean();
    }

    // Inject headers to force download routing configuration
    header('Content-Description: File Transfer');
    header('Content-Type: application/zip');
    header('Content-Disposition: attachment; filename="' . basename($file_path) . '"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($file_path));

    flush();
    readfile($file_path);
    exit();
} else {
    die("System Node Error: The target archive file is missing from physical storage allocations.");
}
