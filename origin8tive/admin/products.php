<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: adminlogin.php");
    exit();
}

include("../db.php");
include("side-bar.php");

// Handle delete action
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);

    // Delete image file if exists
    $imgQuery = mysqli_query($conn, "SELECT image FROM products WHERE id=$delete_id");
    $imgRow = mysqli_fetch_assoc($imgQuery);
    if ($imgRow && file_exists("images/".$imgRow['image'])) {
        unlink("images/".$imgRow['image']);
    }

    // Delete product from DB
    mysqli_query($conn, "DELETE FROM products WHERE id=$delete_id");
    header("Location: products.php");
    exit();
}

// Fetch products
$query = "SELECT * FROM products ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold">Products</h2>
        <a href="add-product.php" class="btn btn-primary">+ Add Product</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table id="productsTable" class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Price (₹)</th>
                        <th>Description</th>
                        <th>Status</th> <!-- ✅ Added -->
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><img src="images/<?= $row['image'] ?>" width="60" height="60" style="object-fit:cover;" class="rounded"></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= number_format($row['price'], 2) ?></td>
                            <td><?= htmlspecialchars($row['description']) ?></td>
                            <td>
                                <?php if($row['status'] === 'upcoming') { ?>
                                    <span class="badge bg-warning text-dark">Upcoming</span>
                                <?php } else { ?>
                                    <span class="badge bg-success">Available</span>
                                <?php } ?>
                            </td>
                            <td>
                                <a href="edit-product.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning me-1">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <a href="products.php?delete_id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this product?');">
                                    <i class="fa fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    $(document).ready(function () {
        $('#productsTable').DataTable({
            "pageLength": 5,
            "lengthMenu": [5, 10, 20, 50],
            "ordering": true
        });
    });
</script>

</body>
</html>
