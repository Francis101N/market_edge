<?php
session_start();
if (!isset($_SESSION['admin_user'])) {
    header("Location: index.php");
    exit;
}

$error = $error ?? '';
$success = $success ?? '';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Book</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white shadow-xl rounded-2xl w-full max-w-3xl p-8 m-6">

        <h2 class="text-2xl font-bold text-gray-800 mb-6">
            Add New Book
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

        <form action="proc-add-book.php" method="POST" enctype="multipart/form-data" class="space-y-6">

            <!-- Book Image -->
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Book Cover Image</label>
                <input type="file" name="book_image" required
                    class="block w-full text-sm text-gray-600
                    file:mr-4 file:py-2 file:px-4
                    file:rounded-full file:border-0
                    file:text-sm file:font-semibold
                    file:bg-[#137fcb] file:text-white
                    hover:file:bg-black">
            </div>

            <!-- Book Name -->
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Book Title</label>
                <input type="text" name="name" required
                    class="w-full p-3 border border-gray-300 rounded-lg
                    focus:outline-none focus:ring-2 focus:ring-[#137fcb]"
                    placeholder="Enter book title">
            </div>

            <!-- Description -->
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Description</label>
                <textarea name="description" rows="6" required
                    class="w-full p-3 border border-gray-300 rounded-lg
                    focus:outline-none focus:ring-2 focus:ring-[#137fcb]"
                    placeholder="Write book description..."></textarea>
            </div>

            <!-- Pdf -->
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider">Core Protected PDF Asset</label> <br>
                <input type="file" name="file_pdf" accept="application/pdf" required
                    class="block w-full text-xs text-gray-500
                        file:mr-4 file:py-2 file:px-4
                        file:rounded-lg file:border-0
                        file:text-xs file:font-bold
                        file:bg-emerald-600/10 file:text-emerald-400
                        file:cursor-pointer hover:file:bg-emerald-600/20 file:transition-all">
                <span class="text-[10px] text-gray-500 block mt-1">Strict format mapping constraint: PDF Document payload binaries only.</span>
            </div>

            <!-- Price -->
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Price (₦)</label>
                <input type="number" name="price" min="0" step="any" required
                    class="w-full p-3 border border-gray-300 rounded-lg
                    focus:outline-none focus:ring-2 focus:ring-[#137fcb]"
                    placeholder="Enter book price">
            </div>

            <!-- Availability Status -->
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Book Status</label>
                <select name="availability_status" required
                    class="w-full p-3 border border-gray-300 rounded-lg
                    focus:outline-none focus:ring-2 focus:ring-[#137fcb]">

                    <option value="">Select Status</option>
                    <option value="available">Available</option>
                    <option value="out_of_stock">Out of Stock</option>
                    <option value="best_seller">Best Seller</option>
                    <option value="featured">Featured</option>
                    <option value="coming_soon">Coming Soon</option>

                </select>
            </div>
            <!-- Buttons -->
            <div class="flex items-center justify-between pt-4">

                <!-- Back Button -->
                <a href="books.php"
                    class="inline-flex items-center text-[#137fcb] font-semibold hover:text-black transition">

                    ← Back to Books

                </a>

                <!-- Submit Button -->
                <button type="submit"
                    class="bg-[#137fcb] text-white font-semibold py-3 px-6 rounded-lg hover:bg-black transition">

                    Add Book

                </button>

            </div>
        </form>
    </div>

</body>

</html>