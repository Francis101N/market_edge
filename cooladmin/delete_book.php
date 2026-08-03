<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('connection/connect.php');

// Ensure admin authorization clearance is valid before parsing deletions
if (!isset($_SESSION['admin_user'])) {
    header("Location: index.php");
    exit;
}

// Evaluate identity request parameters cleanly
if (isset($_GET['id']) && is_numeric($_GET['id'])) {

    $id = intval($_GET['id']);

    // 1. LOOK UP IMAGE AND PDF FILE NAME STRINGS BEFORE DESTROYING THE SQL ROW
    $getAsset = $db->prepare("SELECT image, file_pdf FROM books WHERE id = ?");
    $getAsset->bind_param("i", $id);
    $getAsset->execute();
    $result = $getAsset->get_result();

    // Verification protection check
    if ($result->num_rows == 0) {
        header("Location: books.php?error=" . urlencode("Target book profile asset not localized in system index."));
        exit();
    }

    $book = $result->fetch_assoc();
    $image_file = $book['image'];
    $pdf_file   = $book['file_pdf'];

    // 2. EXECUTE THE STRUCTURAL DATA ROW REMOVAL DELETION TARGETING THE BOOKS SCHEMA
    $stmt = $db->prepare("DELETE FROM books WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {

        // 3. SECURE FILE SYSTEM WIPEOUT - ERASE DISK STORAGE BINARIES
        // Scrub the display cover image cleanly out of admin uploads directory
        if (!empty($image_file) && file_exists("./cooladmin/uploads/" . $image_file)) {
            unlink("./cooladmin/uploads/" . $image_file);
        }

        // Scrub the core digital PDF attachment safely out of pdfs directory
        if (!empty($pdf_file) && file_exists("./cooladmin/uploads/pdfs/" . $pdf_file)) {
            unlink("./cooladmin/uploads/pdfs/" . $pdf_file);
        }

        header("Location: books.php?success=" . urlencode("Book asset successfully deleted."));
        exit();
    } else {
        header("Location: books.php?error=" . urlencode("Execution exception encountered during structural database removal procedure."));
        exit();
    }

    $stmt->close();
    $getAsset->close();
} else {
    header("Location: books.php?error=" . urlencode("Invalid transmission token sequence parameter."));
    exit();
}

$db->close();
