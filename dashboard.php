<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Staff List</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include('navbar.php'); ?>

<div class="container mt-5">
  <h2 class="mb-4">Staff List</h2>
  

  <?php
  include('config.php');
  $query = "SELECT * FROM `staff`";
  $result = mysqli_query($conn, $query);
  ?>

  <table class="table table-bordered">
    <thead class="table-dark">
      <tr>
        <th>Name</th>
        <th>Emp Code</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Department</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><?= $row['full_name']; ?></td>
          <td><?= $row['emp_code']; ?></td>
          <td><?= $row['email_id']; ?></td>
          <td><?= $row['phone_number']; ?></td>
          <td><?= $row['department']; ?></td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</div>

</body>
</html>
