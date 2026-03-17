<?php
session_start();
include('config.php');
if (!isset($_SESSION['staff_email'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Display Staff</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
</head>
<body>
<?php include('navbar.php'); ?>
<div class="container mt-5">
  <h4 class="mb-3">Staff List</h4>
  <table id="staffTable" class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>#</th>
        <th>Photo</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Department</th>
        <th>Designation</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $i = 1;
      $res = mysqli_query($conn, "SELECT * FROM staff");
      while ($row = mysqli_fetch_assoc($res)) {
        echo "<tr>
          <td>{$i}</td>
          <td><img src='{$row['photo_path']}' width='60' height='60' class='rounded-circle'></td>
          <td>{$row['full_name']}</td>
          <td>{$row['email_id']}</td>
          <td>{$row['phone_number']}</td>
          <td>{$row['department']}</td>
          <td>{$row['designation']}</td>
        </tr>";
        $i++;
      }
      ?>
    </tbody>
  </table>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<!-- Bootstrap JS & Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- jQuery (optional but safe) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Bootstrap 5 JS bundle includes Popper.js -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  $(document).ready(function () {
    $('#staffTable').DataTable();
  });
</script>
</body>
</html>
