<?php
session_start();

// Ensure admin is logged in
if (!isset($_SESSION['admin_user'])) {
    header("Location: index.php");
    exit;
}

include('connection/connect.php');

// Default messages
$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Collect form data
    $name                = trim($_POST['name'] ?? '');
    $description         = trim($_POST['description'] ?? '');
    $price               = floatval($_POST['price'] ?? 0);
    $availability_status = trim($_POST['availability_status'] ?? '');

    // Basic structural validation
    if (
        empty($name) ||
        empty($description) ||
        empty($availability_status) ||
        $price <= 0
    ) {
        $error = "Please fill in all required fields correctly.";
        include('add_books.php');
        exit;
    }

    // Configured Directories
    $uploadDir = 'uploads/';
    // It's a great practice to store the premium assets inside a distinct subfolder
    $pdfDir    = 'uploads/pdfs/';

    // Create directories instantly if they do not exist on the host server environment
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
    if (!is_dir($pdfDir)) mkdir($pdfDir, 0755, true);

    // ==========================================================
    // 1. FILE UPLOAD MODULE: BOOK COVER THUMBNAIL IMAGE
    // ==========================================================
    $imageUploadedName = false;
    if (isset($_FILES['book_image']) && $_FILES['book_image']['error'] === UPLOAD_ERR_OK) {
        $imgTmpPath   = $_FILES['book_image']['tmp_name'];
        $imgOrigName  = $_FILES['book_image']['name'];
        $imgExtension = strtolower(pathinfo($imgOrigName, PATHINFO_EXTENSION));
        $allowedImgExt = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($imgExtension, $allowedImgExt)) {
            // Check real file headers using mime content type for security
            $mimeType = mime_content_type($imgTmpPath);
            if (strpos($mimeType, 'image/') === 0) {
                $newImgName = 'cover_' . uniqid('', true) . '.' . $imgExtension;
                if (move_uploaded_file($imgTmpPath, $uploadDir . $newImgName)) {
                    $imageUploadedName = $newImgName;
                }
            }
        }
    }

    if (!$imageUploadedName) {
        $error = "Valid book cover image is required (JPG, JPEG, PNG, or WEBP).";
        include('add_books.php');
        exit;
    }

    // ==========================================================
    // 2. FILE UPLOAD MODULE: PROTECTED CORE BINARY PDF ASSET
    // ==========================================================
    $pdfUploadedName = false;
    if (isset($_FILES['file_pdf']) && $_FILES['file_pdf']['error'] === UPLOAD_ERR_OK) {
        $pdfTmpPath   = $_FILES['file_pdf']['tmp_name'];
        $pdfOrigName  = $_FILES['file_pdf']['name'];
        $pdfExtension = strtolower(pathinfo($pdfOrigName, PATHINFO_EXTENSION));

        if ($pdfExtension === 'pdf') {
            // Verify that the file content is structurally a real PDF application payload
            $pdfMime = mime_content_type($pdfTmpPath);
            if ($pdfMime === 'application/pdf') {
                $newPdfName = 'asset_' . uniqid('', true) . '.pdf';
                if (move_uploaded_file($pdfTmpPath, $pdfDir . $newPdfName)) {
                    $pdfUploadedName = $newPdfName;
                }
            }
        }
    }

    // Handle structural fallback if the core document stream fails upload validation requirements
    if (!$pdfUploadedName) {
        // Clean up the newly uploaded image thumbnail right away to prevent junk accumulation
        if (file_exists($uploadDir . $imageUploadedName)) {
            unlink($uploadDir . $imageUploadedName);
        }
        $error = "A valid PDF asset file document is required.";
        include('add_books.php');
        exit;
    }

    // ==========================================================
    // 3. SECURE PREPARED DATABASE INJECTION
    // ==========================================================
    $stmt = $db->prepare("
        INSERT INTO books (name, description, price, image, file_pdf, availability_status) 
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    if (!$stmt) {
        // Double cleanup fallback trigger
        if (file_exists($uploadDir . $imageUploadedName)) unlink($uploadDir . $imageUploadedName);
        if (file_exists($pdfDir . $pdfUploadedName)) unlink($pdfDir . $pdfUploadedName);

        $error = "Database system framework error. Please try again.";
        include('add_books.php');
        exit;
    }

    // Bind clean parameters matching updated inventory table columns schema model parameters
    $stmt->bind_param(
        "ssdsss",
        $name,
        $description,
        $price,
        $imageUploadedName,
        $pdfUploadedName,
        $availability_status
    );

    // Execute statement block
    if ($stmt->execute()) {
        $success = "Book added successfully!";
        include('add_books.php');
        exit;
    } else {
        // Fail-safe roll back execution routines: remove files instantly if query record generation drops
        if (file_exists($uploadDir . $imageUploadedName)) unlink($uploadDir . $imageUploadedName);
        if (file_exists($pdfDir . $pdfUploadedName)) unlink($pdfDir . $pdfUploadedName);

        $error = "Error saving book information: " . $stmt->error;
        include('add_books.php');
        exit;
    }

    $stmt->close();
    $db->close();
} else {
    header("Location: add_books.php");
    exit;
}
