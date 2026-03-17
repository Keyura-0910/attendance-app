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
  <title>View Classes</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include('navbar.php'); ?>
<div class="container mt-5">
  <h4>Class List</h4>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>#</th>
        <th>Class Name</th>
        <th>Assigned Staff</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $i = 1;
      $res = mysqli_query($conn, "SELECT class.class_name, staff.full_name FROM class LEFT JOIN staff ON class.id = staff.id");
      while ($row = mysqli_fetch_assoc($res)) {
        echo "<tr>
                <td>{$i}</td>
                <td>{$row['class_name']}</td>
                <td>{$row['full_name']}</td>
              </tr>";
        $i++;
      }
      ?>
    </tbody>
  </table>
  
</div>
</body>
</html>
