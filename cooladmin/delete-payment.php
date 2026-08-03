<?php
session_start();

// Ensure admin is logged in (matching your specific session parameter key)
if (!isset($_SESSION['admin_user'])) {
    header("Location: index.php");
    exit;
}

include('connection/connect.php');

// Verify the incoming asset target exists inside the query string parameters
if (isset($_GET['id'])) {

    // Grab the direct un-encoded integer passed from your HTML view link 
    $id = intval($_GET['id']);

    if ($id > 0) {

        // 1. COMPILE DELETION TRANSACTION STATEMENT FROM SYSTEM PAYMENTS
        $deleteStmt = $db->prepare("DELETE FROM system_payments WHERE id = ?");

        if ($deleteStmt) {
            $deleteStmt->bind_param("i", $id);

            if ($deleteStmt->execute()) {
                // Success redirect routing matching your systems layout parameter structures
                $msg = urlencode("System transaction record successfully Deleted.");
                header("Location: system_payments.php?success=" . $msg);
                exit;
            } else {
                $error = urlencode("Execution Exception: Unable to drop the payment record.");
                header("Location: system_payments.php?error=" . $error);
                exit;
            }
            $deleteStmt->close();
        } else {
            $error = urlencode("Statement Compilation Fault: Error building core ledger dropping metrics parameters.");
            header("Location: system_payments.php?error=" . $error);
            exit;
        }
    } else {
        $error = urlencode("Security Intercept: Corrupted or invalid structural ledger identifier payload detected.");
        header("Location: system_payments.php?error=" . $error);
        exit;
    }
} else {
    // Intercept illegal manual URL mutations without arguments
    header("Location: system_payments.php");
    exit;
}
