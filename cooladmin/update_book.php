<?php
session_start();

// Ensure admin is logged in
if (!isset($_SESSION['admin_user'])) {
    header("Location: index.php");
    exit;
}

include('connection/connect.php');

// Check if ID exists
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: books.php?error=Invalid book ID.");
    exit;
}

$id = intval($_GET['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Collect form data
    $name                = trim($_POST['name']);
    $description         = trim($_POST['description']);
    $price               = floatval($_POST['price']);
    $availability_status = trim($_POST['availability_status']);

    // Validate fields
    if (
        empty($name) ||
        empty($description) ||
        $price < 0 ||
        empty($availability_status)
    ) {
        header("Location: books.php?error=Please fill all required fields correctly.");
        exit;
    }

    // Get current book image
    $getBook = mysqli_query($db, "SELECT image FROM books WHERE id='$id'");
    $bookRow = mysqli_fetch_assoc($getBook);

    $currentImage = $bookRow['image'];

    // Default image remains old image
    $newImage = $currentImage;

    // Upload settings
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
    $uploadDir = 'uploads/';

    // Check if new image uploaded
    if (isset($_FILES['book_image1']) && $_FILES['book_image1']['error'] === UPLOAD_ERR_OK) {

        $fileTmpPath   = $_FILES['book_image1']['tmp_name'];
        $fileName      = $_FILES['book_image1']['name'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        // Validate extension
        if (!in_array($fileExtension, $allowedExtensions)) {
            header("Location: books.php?error=Invalid image format. Only JPG, JPEG, PNG & GIF allowed.");
            exit;
        }

        // Generate unique file name
        $newFileName = uniqid('book_', true) . '.' . $fileExtension;
        $destPath = $uploadDir . $newFileName;

        // Upload image
        if (move_uploaded_file($fileTmpPath, $destPath)) {

            // Delete old image
            if (!empty($currentImage) && file_exists($uploadDir . $currentImage)) {
                unlink($uploadDir . $currentImage);
            }

            $newImage = $newFileName;
        } else {
            header("Location: books.php?error=Failed to upload image.");
            exit;
        }
    }

    // Update query
    $stmt = $db->prepare("
        UPDATE books 
        SET 
            name = ?, 
            description = ?, 
            price = ?, 
            image = ?, 
            availability_status = ?
        WHERE id = ?
    ");

    $stmt->bind_param(
        "ssdssi",
        $name,
        $description,
        $price,
        $newImage,
        $availability_status,
        $id
    );

    // Execute update
    if ($stmt->execute()) {

        header("Location: books.php?success=Book updated successfully!");
        exit;
    } else {

        header("Location: books.php?error=Failed to update book.");
        exit;
    }

    $stmt->close();
    $db->close();
} else {

    header("Location: books.php");
    exit;
}
