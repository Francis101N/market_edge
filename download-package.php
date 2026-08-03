<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Structural Security Layer: Kill illegal direct access vectors
if (!isset($_SESSION['download_auth']) || $_SESSION['download_auth'] !== true || empty($_SESSION['authorized_file'])) {
    header("HTTP/1.1 403 Forbidden");
    die("Access Denied: Unverified or missing download token signatures.");
}

// 2. Locate the file in your system directories
$fileName = basename($_SESSION['authorized_file']); // Guard against directory traversal exploits
$filePath = "./cooladmin/uploads/zip_files/" . $fileName;

if (file_exists($filePath) && !empty($fileName)) {

    // 3. Volatile Token Burn: Wipe credentials immediately before stream transmission 
    // This stops link sharing, double-clicking hacks, or browser history refreshes
    unset($_SESSION['download_auth']);
    unset($_SESSION['authorized_file']);
    unset($_SESSION['system_title']);
    unset($_SESSION['verified_order_id']);

    // 4. Inject explicit streaming HTTP distribution binary headers
    // This forces the browser to treat this file as a download instead of reading it out as text
    header('Content-Description: File Transfer');
    header('Content-Type: application/zip');
    header('Content-Disposition: attachment; filename="' . $fileName . '"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header('Pragma: public');
    header('Content-Length: ' . filesize($filePath));

    // Clear standard system buffers to optimize streaming execution stability
    ob_clean();
    flush();

    // 5. Open binary execution pipeline and pump file payload out to browser terminal
    readfile($filePath);
    exit();
} else {
    // Graceful failure matrix update if file was deleted off the file structure
    header("HTTP/1.1 404 Not Found");
    die("Deployment Error: Target distribution asset package could not be resolved on the storage node path matrix.");
}
