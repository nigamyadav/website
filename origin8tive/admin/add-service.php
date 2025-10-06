<?php 
include ("side-bar.php");
include("../db.php");
session_start();
// check login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: adminlogin.php");
    exit();
}


// Message to show success/failure
$msg = "";

// Handle service insert
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title']);
    $description = trim($_POST['description']);
    $imageName   = "";

    // If image is selected
    if (!empty($_FILES['image']['name'])) {
        $imageName  = basename($_FILES['image']['name']); 
        $targetDir  = "../images/";   // folder where files go
        $targetFile = $targetDir . $imageName;

        // Try to move file from tmp to /images/
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $msg = "❌ Failed to upload image into /images/ folder.";
        }
    }

    // Insert into DB (only filename stored)
    if ($imageName !== "") {
        $stmt = $conn->prepare("INSERT INTO services (title, description, image) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $title, $description, $imageName);

        if ($stmt->execute()) {
            $msg = "✅ Service added successfully!";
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
    <title>Add Service</title>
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
            <h2 class="mb-4">➕ Add New Service</h2>

            <?php if ($msg): ?>
                <div class="alert <?= strpos($msg, '✅') !== false ? 'alert-success' : 'alert-danger'; ?>">
                    <?= $msg; ?>
                </div>
            <?php endif; ?>

            <form action="" method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Service Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Choose Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*" onchange="previewFile(this)" required>
                </div>

                <!-- Preview Box -->
                <div id="previewBox" style="display:none;" class="mb-3">
                    <p>Preview:</p>
                    <img id="previewImg" src="" alt="Preview" class="img-thumbnail" style="max-width:200px;">
                </div>

                <button type="submit" class="btn btn-primary">Add Service</button>
            </form>
        </div>
    </div>
</body>
</html>
