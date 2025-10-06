<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: adminlogin.php");
    exit();
}

include("../db.php");
include("side-bar.php");

// Get service ID from URL
if (!isset($_GET['id'])) {
    header("Location: /orgini.com/admin/services.php");
    exit();
}

$service_id = intval($_GET['id']);

// Fetch current service data
$query = "SELECT * FROM services WHERE id=$service_id";
$result = mysqli_query($conn, $query);
if (mysqli_num_rows($result) == 0) {
    header("Location: /orgini.com/admin/services.php");
    exit();
}

$service = mysqli_fetch_assoc($result);
$errors = [];

// Handle form submission
if (isset($_POST['update_service'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    // Handle image upload if a new image is provided
    $image = $service['image']; // default current image
    if (!empty($_FILES['image']['name'])) {
        $img_name = $_FILES['image']['name'];
        $tmp_name = $_FILES['image']['tmp_name'];
        $ext = pathinfo($img_name, PATHINFO_EXTENSION);
        $new_name = "service_".time().".".$ext;
        $upload_dir = "images/";

        if (move_uploaded_file($tmp_name, $upload_dir.$new_name)) {
            // Delete old image
            if (file_exists($upload_dir.$service['image'])) {
                unlink($upload_dir.$service['image']);
            }
            $image = $new_name;
        } else {
            $errors[] = "Failed to upload new image.";
        }
    }

    // Update DB
    if (empty($errors)) {
        $update_query = "UPDATE services SET title='$title', description='$description', image='$image' WHERE id=$service_id";
        mysqli_query($conn, $update_query);
        header("Location: services.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Service</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-4">Edit Service</h2>

    <?php if (!empty($errors)) { ?>
        <div class="alert alert-danger">
            <?php foreach($errors as $err) { echo $err."<br>"; } ?>
        </div>
    <?php } ?>

    <form action="" method="POST" enctype="multipart/form-data" class="bg-white p-4 shadow-sm rounded">
        <div class="mb-3">
            <label for="title" class="form-label">Service Title</label>
            <input type="text" name="title" id="title" class="form-control" required value="<?= htmlspecialchars($service['title']) ?>">
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-control" rows="4" required><?= htmlspecialchars($service['description']) ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Current Image</label><br>
            <img src="images/<?= $service['image'] ?>" width="120" height="120" style="object-fit:cover;" class="rounded mb-2">
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Change Image (optional)</label>
            <input type="file" name="image" id="image" class="form-control">
        </div>

        <button type="submit" name="update_service" class="btn btn-success">Update Service</button>
        <a href="services.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
