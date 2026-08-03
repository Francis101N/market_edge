<?php
session_start();

include('connection/connect.php');

// Ensure admin is logged in
if (!isset($_SESSION['admin_user'])) {
    header("Location: index.php");
    exit;
}

// Check if dynamic route identifier exists via GET string parameters
if (isset($_GET['id']) && is_numeric($_GET['id'])) {

    $id = intval($_GET['id']);

    // Verify system module exists and grab historical file states
    $checkSystem = $db->prepare("SELECT img, zip_file FROM systems WHERE id = ?");
    $checkSystem->bind_param("i", $id);
    $checkSystem->execute();
    $result = $checkSystem->get_result();

    if ($result->num_rows == 0) {
        header("Location: systems.php?error=System profile not found.");
        exit();
    }

    $currentSystem = $result->fetch_assoc();
    $existingImage = $currentSystem['img'];
    $existingZip   = $currentSystem['zip_file'];

    // Collect and scrub form parameter mutations from POST array
    $title       = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price       = floatval($_POST['price'] ?? 0);

    // Basic integrity field validation (Removed link condition)
    if (empty($title) || empty($description) || $price <= 0) {
        header("Location: systems.php?error=Please fill in all fields correctly.");
        exit();
    }

    // Default existing file references 
    $finalImageName = $existingImage;
    $finalZipName   = $existingZip;

    // ==========================================
    // LAYER A: IMAGE ASSET UPLOAD PROCESSING
    // ==========================================
    if (isset($_FILES['system_image']) && $_FILES['system_image']['error'] === UPLOAD_ERR_OK) {

        $imgTmpPath   = $_FILES['system_image']['tmp_name'];
        $imgName      = $_FILES['system_image']['name'];
        $imgExtension = strtolower(pathinfo($imgName, PATHINFO_EXTENSION));

        $allowedImgExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $imgUploadDir = 'uploads/';

        if (in_array($imgExtension, $allowedImgExtensions)) {
            // Build dynamic timestamp hash for unique updated image footprint
            $newImgName = uniqid('img_update_', true) . '.' . $imgExtension;
            $imgDestination = $imgUploadDir . $newImgName;

            if (move_uploaded_file($imgTmpPath, $imgDestination)) {
                $finalImageName = $newImgName;

                // Scrub old image file if a replacement variant is written to disk
                if (!empty($existingImage) && file_exists($imgUploadDir . $existingImage)) {
                    unlink($imgUploadDir . $existingImage);
                }
            } else {
                header("Location: systems.php?error=Error moving uploaded image to storage folder.");
                exit();
            }
        } else {
            header("Location: systems.php?error=Invalid image format. Accepted: JPG, JPEG, PNG, GIF, WEBP.");
            exit();
        }
    }

    // ==========================================
    // LAYER B: ZIP FILE ASSET UPLOAD PROCESSING
    // ==========================================
    if (isset($_FILES['system_zip']) && $_FILES['system_zip']['error'] === UPLOAD_ERR_OK) {

        $zipTmpPath   = $_FILES['system_zip']['tmp_name'];
        $zipName      = $_FILES['system_zip']['name'];
        $zipExtension = strtolower(pathinfo($zipName, PATHINFO_EXTENSION));

        $zipUploadDir = 'uploads/zip_files/';

        // Ensure the secure nested folder path exists on server before writing streams
        if (!is_dir($zipUploadDir)) {
            mkdir($zipUploadDir, 0755, true);
        }

        if ($zipExtension === 'zip') {
            // Build unique token name for the core distribution bundle archive
            $newZipName = uniqid('system_', true) . '.zip';
            $zipDestination = $zipUploadDir . $newZipName;

            if (move_uploaded_file($zipTmpPath, $zipDestination)) {
                $finalZipName = $newZipName;

                // Scrub old physical ZIP asset out of path matrix to save disk cluster arrays
                if (!empty($existingZip) && file_exists($zipUploadDir . $existingZip)) {
                    unlink($zipUploadDir . $existingZip);
                }
            } else {
                // If ZIP move fails, clean up the newly saved image from layer A first to prevent ghost file bloat
                if ($finalImageName !== $existingImage && file_exists('uploads/' . $finalImageName)) {
                    unlink('uploads/' . $finalImageName);
                }
                header("Location: systems.php?error=Error moving uploaded archive file to secure node distribution area.");
                exit();
            }
        } else {
            if ($finalImageName !== $existingImage && file_exists('uploads/' . $finalImageName)) {
                unlink('uploads/' . $finalImageName);
            }
            header("Location: systems.php?error=Invalid resource format extension. Only premium system tracking .zip files are accepted.");
            exit();
        }
    }

    // Prepare update parameters pipeline target paths (Removed link, appended zip_file)
    $stmt = $db->prepare("
        UPDATE systems 
        SET 
            title = ?, 
            description = ?, 
            price = ?, 
            img = ?,
            zip_file = ? 
        WHERE id = ?
    ");

    if (!$stmt) {
        // Rollback and perform structural cleanup loop on error
        if ($finalImageName !== $existingImage && file_exists('uploads/' . $finalImageName)) {
            unlink('uploads/' . $finalImageName);
        }
        if ($finalZipName !== $existingZip && file_exists('uploads/zip_files/' . $finalZipName)) {
            unlink('uploads/zip_files/' . $finalZipName);
        }
        header("Location: systems.php?error=Database error compiling system parameters updating statement.");
        exit();
    }

    // Bind matching parameters data structures securely ("ssds_ss_i")
    $stmt->bind_param(
        "ssdssi",
        $title,
        $description,
        $price,
        $finalImageName,
        $finalZipName,
        $id
    );

    if ($stmt->execute()) {
        header("Location: systems.php?success=System Updated Successfully.");
        exit();
    } else {
        // Fallback cleanup loop
        if ($finalImageName !== $existingImage && file_exists('uploads/' . $finalImageName)) {
            unlink('uploads/' . $finalImageName);
        }
        if ($finalZipName !== $existingZip && file_exists('uploads/zip_files/' . $finalZipName)) {
            unlink('uploads/zip_files/' . $finalZipName);
        }
        header("Location: systems.php?error=Error modifying system parameters: " . $stmt->error);
        exit();
    }

    $stmt->close();
    $checkSystem->close();
} else {
    header("Location: systems.php?error=Invalid session index request handler parameter.");
    exit();
}

$db->close();
