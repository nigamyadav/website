<?php
session_start();
include("../db.php");

// check login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: adminlogin.php");
    exit();
}

// then include sidebar AFTER login check
include("side-bar.php");


// Message to show success/failure
$msg = "";

// Handle product insert
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name']);
    $price       = floatval($_POST['price']);
    $description = trim($_POST['description']);
    $status      = $_POST['status']; // ✅ added status
    $imageName   = "";

    // If image is selected
    if (!empty($_FILES['image']['name'])) {
        $imageName  = basename($_FILES['image']['name']); 
        $targetDir  = "../images/";   // folder where files go
        $targetFile = $targetDir . $imageName;

        // Try to move file from tmp to /images/
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            // success
        } else {
            $msg = "❌ Failed to upload image into /images/ folder.";
        }
    }

    // Insert into DB (only filename stored)
    if ($imageName !== "") {
        $stmt = $conn->prepare("INSERT INTO products (name, price, image, description, status, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("sdsss", $name, $price, $imageName, $description, $status);

        if ($stmt->execute()) {
            $msg = "✅ Product added successfully!";
        } else {
            $msg = "❌ Database error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <script>
    // Live preview of chosen file
    function previewFile(input) {
        const file = input.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById("previewImg").src = e.target.result;
                document.getElementById("previewBox").style.display = "block";
            }
            reader.readAsDataURL(file);
        }
    }
    </script>
</head>
<body class="bg-light">
    <div class="container">
        <div class="card shadow-lg p-4">
            <h2 class="mb-4">➕ Add New Product</h2>

            <?php if ($msg): ?>
                <div class="alert <?= strpos($msg, '✅') !== false ? 'alert-success' : 'alert-danger'; ?>">
                    <?= $msg; ?>
                </div>
            <?php endif; ?>

            <form action="" method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Price</label>
                    <input type="number" name="price" step="0.01" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Choose Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*" onchange="previewFile(this)" required>
                </div>

                <!-- ✅ New Status Dropdown -->
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="available">Available</option>
                        <option value="upcoming">Upcoming</option>
                    </select>
                </div>

                <!-- Preview Box -->
                <div id="previewBox" style="display:none;" class="mb-3">
                    <p>Preview:</p>
                    <img id="previewImg" src="" alt="Preview" class="img-thumbnail" style="max-width:200px;">
                </div>

                <button type="submit" class="btn btn-primary">Add Product</button>
            </form>
        </div>
    </div>
</body>
</html>
