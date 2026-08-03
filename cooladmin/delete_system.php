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

        // 1. FETCH TARGET RECORDS FOR PHYSICAL STORAGE CLEANUP
        $fetchStmt = $db->prepare("SELECT img, zip_file FROM systems WHERE id = ?");

        if ($fetchStmt) {
            $fetchStmt->bind_param("i", $id);
            $fetchStmt->execute();
            $result = $fetchStmt->get_result();

            if ($result && $result->num_rows > 0) {
                $system = $result->fetch_assoc();

                $imageFilename = $system['img'];
                $zipFilename   = $system['zip_file'];

                // Construct absolute platform routes matching your operational directories
                $imageDir = __DIR__ . '/uploads/';
                $zipDir   = __DIR__ . '/uploads/zip_files/';

                $fullImagePath = $imageDir . $imageFilename;
                $fullZipPath   = $zipDir . $zipFilename;

                // 2. COMPILE DELETION TRANSACTION STATEMENT
                $deleteStmt = $db->prepare("DELETE FROM systems WHERE id = ?");

                if ($deleteStmt) {
                    $deleteStmt->bind_param("i", $id);

                    if ($deleteStmt->execute()) {

                        // 3. STORAGE DISK UNLINK PROTOCOLS
                        if (!empty($imageFilename) && file_exists($fullImagePath)) {
                            @unlink($fullImagePath);
                        }

                        if (!empty($zipFilename) && file_exists($fullZipPath)) {
                            @unlink($fullZipPath);
                        }

                        // Success redirect routing matching your layout array parameters
                        $msg = urlencode("System Successfully Deleted!");
                        header("Location: systems.php?success=" . $msg);
                        exit;
                    } else {
                        $error = urlencode("Execution Exception: Unable to delete the system record.");
                        header("Location: systems.php?error=" . $error);
                        exit;
                    }
                    $deleteStmt->close();
                } else {
                    $error = urlencode("Statement Compilation Fault: Error building core deletion parameters.");
                    header("Location: systems.php?error=" . $error);
                    exit;
                }
            } else {
                $error = urlencode("Target Index Error: System node requested does not match any active parameters.");
                header("Location: systems.php?error=" . $error);
                exit;
            }
            $fetchStmt->close();
        } else {
            $error = urlencode("Database Infrastructure Error: Prepared statement initialization failure.");
            header("Location: systems.php?error=" . $error);
            exit;
        }
    } else {
        $error = urlencode("Security Intercept: Corrupted or invalid routing parameter payload detected.");
        header("Location: systems.php?error=" . $error);
        exit;
    }
} else {
    // Intercept illegal manual URL mutations without arguments
    header("Location: systems.php");
    exit;
}
