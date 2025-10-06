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
    
    // First, delete image file if exists
    $imgQuery = mysqli_query($conn, "SELECT image FROM services WHERE id=$delete_id");
    $imgRow = mysqli_fetch_assoc($imgQuery);
    if ($imgRow && file_exists("images/".$imgRow['image'])) {
        unlink("images/".$imgRow['image']);
    }

    // Delete service from DB
    mysqli_query($conn, "DELETE FROM services WHERE id=$delete_id");
    header("Location: services.php");
    exit();
}

// Fetch services
$query = "SELECT * FROM services ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Services</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold">Services</h2>
    <a href="add-service.php" class="btn btn-primary">+ Add Service</a>
  </div>

  <div class="card shadow-sm">
    <div class="card-body">
      <table id="servicesTable" class="table table-bordered table-hover">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Title</th>
            <th>Description</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
              <td><?= $row['id'] ?></td>
              <td><img src="images/<?= $row['image'] ?>" width="60" height="60" style="object-fit:cover;" class="rounded"></td>
              <td><?= htmlspecialchars($row['title']) ?></td>
              <td><?= htmlspecialchars($row['description']) ?></td>
              <td>
                <a href="edit-service.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning me-1">
                  <i class="fa fa-edit"></i>
                </a>
                <a href="services.php?delete_id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this service?');">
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
    $('#servicesTable').DataTable({
      "pageLength": 5,
      "lengthMenu": [5, 10, 20, 50],
      "ordering": true
    });
  });
</script>

</body>
</html>
