<?php
session_start();

// Force override system environment constraints at the runtime execution level
ini_set('max_execution_time', '0');
ini_set('max_input_time', '-1');
ini_set('memory_limit', '1024M');

include('connection/connect.php');

if (!isset($_SESSION['admin_user'])) {
    header("Location: index.php");
    exit;
}

$formPage = "add_systems.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (empty($_POST) && isset($_SERVER['CONTENT_LENGTH']) && $_SERVER['CONTENT_LENGTH'] > 0) {
        $msg = urlencode("The uploaded file size exceeds your server's hardware processing limits. Please optimize the file size or increase post_max_size in your php.ini configuration.");
        header("Location: $formPage?error=$msg");
        exit;
    }

    $title        = trim($_POST['name'] ?? '');
    $description  = trim($_POST['description'] ?? '');
    $price        = floatval($_POST['price'] ?? 0);

    if (empty($title) || empty($description) || $price <= 0) {
        $msg = urlencode("Please fill in all text inputs correctly. Title/Description cannot be blank, and Price must be greater than 0.");
        header("Location: $formPage?error=$msg");
        exit;
    }

    $imgUploadDir = __DIR__ . '/uploads/';
    $zipUploadDir = __DIR__ . '/uploads/zip_files/';

    if (!is_dir($zipUploadDir)) {
        mkdir($zipUploadDir, 0755, true);
    }

    $imageName = false;
    if (isset($_FILES['system_image']) && $_FILES['system_image']['error'] === UPLOAD_ERR_OK) {
        $imgTmpPath   = $_FILES['system_image']['tmp_name'];
        $imgOriginal  = $_FILES['system_image']['name'];
        $imgExtension = strtolower(pathinfo($imgOriginal, PATHINFO_EXTENSION));

        $allowedImgExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (in_array($imgExtension, $allowedImgExtensions)) {
            $newImgName = uniqid('system_core_', true) . '.' . $imgExtension;
            if (move_uploaded_file($imgTmpPath, $imgUploadDir . $newImgName)) {
                $imageName = $newImgName;
            }
        }
    }

    if (!$imageName) {
        $msg = urlencode("System cover image is required and must be in JPG, JPEG, PNG, GIF, or WEBP format.");
        header("Location: $formPage?error=$msg");
        exit;
    }

    $zipName = false;
    if (isset($_FILES['system_zip'])) {

        if ($_FILES['system_zip']['error'] === UPLOAD_ERR_INI_SIZE || $_FILES['system_zip']['error'] === UPLOAD_ERR_FORM_SIZE) {
            if (file_exists($imgUploadDir . $imageName)) {
                unlink($imgUploadDir . $imageName);
            }
            $msg = urlencode("The uploaded ZIP package size is too massive for the baseline server system configuration limits.");
            header("Location: $formPage?error=$msg");
            exit;
        }

        if ($_FILES['system_zip']['error'] === UPLOAD_ERR_OK) {
            $zipTmpPath   = $_FILES['system_zip']['tmp_name'];
            $zipOriginal  = $_FILES['system_zip']['name'];
            $zipExtension = strtolower(pathinfo($zipOriginal, PATHINFO_EXTENSION));

            if ($zipExtension === 'zip') {

                $newZipName = uniqid('system_', true) . '.zip';
                if (move_uploaded_file($zipTmpPath, $zipUploadDir . $newZipName)) {
                    $zipName = $newZipName;
                }
            }
        }
    }

    // if (!$zipName) {
    //     if (file_exists($imgUploadDir . $imageName)) {
    //         unlink($imgUploadDir . $imageName);
    //     }
    //     $msg = urlencode("System deployment archive file is required and must be a valid, uncorrupted .zip package.");
    //     header("Location: $formPage?error=$msg");
    //     exit;
    // }

    $stmt = $db->prepare("
        INSERT INTO systems (title, description, price, img, zip_file)
        VALUES (?, ?, ?, ?, ?)
    ");

    if (!$stmt) {
        if (file_exists($imgUploadDir . $imageName)) {
            unlink($imgUploadDir . $imageName);
        }
        if (file_exists($zipUploadDir . $zipName)) {
            unlink($zipUploadDir . $zipName);
        }

        $msg = urlencode("Database statement architecture compilation error. Please check your system schema.");
        header("Location: $formPage?error=$msg");
        exit;
    }

    $stmt->bind_param(
        "ssdss",
        $title,
        $description,
        $price,
        $imageName,
        $zipName
    );

    if ($stmt->execute()) {
        $msg = urlencode("New system successfully added!");
        $stmt->close();
        $db->close();
        header("Location: $formPage?success=$msg");
        exit;
    } else {

        if (file_exists($imgUploadDir . $imageName)) {
            unlink($imgUploadDir . $imageName);
        }
        if (file_exists($zipUploadDir . $zipName)) {
            unlink($zipUploadDir . $zipName);
        }

        $msg = urlencode("Error saving system to database: " . $stmt->error);
        $stmt->close();
        $db->close();
        header("Location: $formPage?error=$msg");
        exit;
    }
} else {
    header("Location: $formPage");
    exit;
}
