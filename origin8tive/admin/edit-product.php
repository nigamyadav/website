<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: adminlogin.php");
    exit();
}

include("../db.php");
include("side-bar.php");

// Get product ID from URL
if (!isset($_GET['id'])) {
    header("Location: /orgini.com/admin/products.php");
    exit();
}

$product_id = intval($_GET['id']);

// Fetch current product data
$query = "SELECT * FROM products WHERE id=$product_id";
$result = mysqli_query($conn, $query);
if (mysqli_num_rows($result) == 0) {
    header("Location: products.php");
    exit();
}

$product = mysqli_fetch_assoc($result);
$errors = [];

// Handle form submission
if (isset($_POST['update_product'])) {
    $name        = mysqli_real_escape_string($conn, $_POST['name']);
    $price       = floatval($_POST['price']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $status      = mysqli_real_escape_string($conn, $_POST['status']); // ✅ new field

    // Handle image upload if a new image is provided
    $image = $product['image']; // default current image
    if (!empty($_FILES['image']['name'])) {
        $img_name = $_FILES['image']['name'];
        $tmp_name = $_FILES['image']['tmp_name'];
        $ext = pathinfo($img_name, PATHINFO_EXTENSION);
        $new_name = "product_".time().".".$ext;
        $upload_dir = "images/";

        if (move_uploaded_file($tmp_name, $upload_dir.$new_name)) {
            if (file_exists($upload_dir.$product['image'])) {
                unlink($upload_dir.$product['image']);
            }
            $image = $new_name;
        } else {
            $errors[] = "Failed to upload new image.";
        }
    }

    // Update DB ✅ now includes status
    if (empty($errors)) {
        $update_query = "
            UPDATE products 
            SET name='$name', price='$price', description='$description', image='$image', status='$status' 
            WHERE id=$product_id";
        mysqli_query($conn, $update_query);
        header("Location: products.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-4">Edit Product</h2>

    <?php if (!empty($errors)) { ?>
        <div class="alert alert-danger">
            <?php foreach($errors as $err) { echo $err."<br>"; } ?>
        </div>
    <?php } ?>

    <form action="" method="POST" enctype="multipart/form-data" class="bg-white p-4 shadow-sm rounded">
        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($product['name']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Price (₹)</label>
            <input type="number" step="0.01" name="price" class="form-control" required value="<?= htmlspecialchars($product['price']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4" required><?= htmlspecialchars($product['description']) ?></textarea>
        </div>

        <!-- ✅ New Status Dropdown -->
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select" required>
                <option value="available" <?= $product['status']=="available" ? "selected" : "" ?>>Available</option>
                <option value="upcoming" <?= $product['status']=="upcoming" ? "selected" : "" ?>>Upcoming</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Current Image</label><br>
            <img src="images/<?= $product['image'] ?>" width="120" height="120" style="object-fit:cover;" class="rounded mb-2">
        </div>

        <div class="mb-3">
            <label class="form-label">Change Image (optional)</label>
            <input type="file" name="image" class="form-control">
        </div>

        <button type="submit" name="update_product" class="btn btn-success">Update Product</button>
        <a href="products.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>
