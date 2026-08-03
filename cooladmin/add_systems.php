<?php
session_start();
if (!isset($_SESSION['admin_user'])) {
    header("Location: index.php");
    exit;
}

// FIX: Pull the messages directly out of the URL parameters safely
$error = $_GET['error'] ?? '';
$success = $_GET['success'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white shadow-xl rounded-2xl w-full max-w-3xl p-8 m-6">

        <h2 class="text-2xl font-bold text-gray-800 mb-6">
            Add New System
        </h2>

        <?php if (!empty($error)): ?>
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 border border-red-200">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4 border border-green-200">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <form action="proc-add-system.php" method="POST" enctype="multipart/form-data" class="space-y-6">

            <div>
                <label class="block text-gray-700 font-semibold mb-2">System Title</label>
                <input type="text" name="name" required
                    class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#137fcb]"
                    placeholder="e.g., Ultimate Analytics Framework Dashboard">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">System Configuration Description</label>
                <textarea name="description" rows="5" required
                    class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#137fcb]"
                    placeholder="Provide a comprehensive manifest description of the software features..."></textarea>
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">Price ($ USD)</label>
                <input type="number" name="price" min="0" step="any" required
                    class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#137fcb]"
                    placeholder="0.00">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">System Cover Image</label>
                    <input type="file" name="system_image" required accept="image/*"
                        class="block w-full text-sm text-gray-600 border border-gray-300 rounded-lg p-2
                        file:mr-4 file:py-1.5 file:px-4
                        file:rounded-md file:border-0
                        file:text-xs file:font-bold file:uppercase
                        file:bg-[#137fcb] file:text-white
                        hover:file:bg-black file:transition">
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">System Distribution Archive (.zip)</label>
                    <input type="file" name="system_zip" required accept=".zip"
                        class="block w-full text-sm text-gray-600 border border-gray-300 rounded-lg p-2
                        file:mr-4 file:py-1.5 file:px-4
                        file:rounded-md file:border-0
                        file:text-xs file:font-bold file:uppercase
                        file:bg-emerald-600 file:text-white
                        hover:file:bg-black file:transition">
                </div>

            </div>

            <div class="flex items-center justify-between pt-6 border-t border-gray-100">

                <a href="systems.php"
                    class="inline-flex items-center text-[#137fcb] font-semibold hover:text-black transition">
                    ← Cancel & Return
                </a>

                <button type="submit"
                    class="bg-[#137fcb] text-white font-semibold py-3 px-8 rounded-lg hover:bg-black transition shadow-md">
                    Add System
                </button>

            </div>
        </form>
    </div>

</body>

</html>