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
  <title>Display Students</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
</head>
<body>
<?php include('navbar.php'); ?>
<div class="container mt-5">
  <h4 class="mb-3">Student List</h4>
  <table id="studentTable" class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>#</th>
        <th>Photo</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Class</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $i = 1;
      $res = mysqli_query($conn, "SELECT students.*, classes.class_name FROM students LEFT JOIN classes ON students.class_id = classes.id");
      while ($row = mysqli_fetch_assoc($res)) {
        echo "<tr>
          <td>{$i}</td>
          <td><img src='{$row['photo_path']}' width='60' height='60' class='rounded-circle'></td>
          <td>{$row['name']}</td>
          <td>{$row['email']}</td>
          <td>{$row['phone']}</td>
          <td>{$row['class_name']}</td>
        </tr>";
        $i++;
      }
      ?>
    </tbody>
  </table>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
  $(document).ready(function () {
    $('#studentTable').DataTable();
  });
</script>
</body>
</html>
