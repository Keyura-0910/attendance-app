<?php
// add_class.php
session_start();
include('config.php');
if (!isset($_SESSION['staff_email'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['add_class'])) {
    $className = $_POST['class_name'];
    $staffId = $_POST['staff_id'];

    $sql = "INSERT INTO class (class_name, staff_id) VALUES ('$className', '$staffId')";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Class added successfully');</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Add Class</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
</head>
<body>
<?php include('navbar.php'); ?>
<div class="container mt-5">
  <div class="card">
    <div class="card-header bg-info text-white">
      <h4 class="text-center">Add Class</h4>
    </div>
    <div class="card-body">
      <form method="POST">
        <input type="text" name="class_name" class="form-control mb-2" placeholder="Class Name" required>
        <select name="staff_id" class="form-control mb-3 select2" required>
          <option value="">Select Staff</option>
          <?php
          $res = mysqli_query($conn, "SELECT id, full_name FROM staff");
          while ($row = mysqli_fetch_assoc($res)) {
              echo "<option value='{$row['id']}'>{$row['full_name']}</option>";
          }
          ?>
        </select>
        <button type="submit" name="add_class" class="btn btn-primary w-100">Add Class</button>
      </form>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
  $(document).ready(function () {
    $('.select2').select2({ placeholder: 'Select Staff' });
  });
</script>
</body>
</html>

<!-- view_classes.php -->
<?php
// Similar session include checks
?>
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

<!-- take_attendance.php -->
<?php
// attendance page with class selection and student listing
?>
<div class="container mt-5">
  <h4 class="mb-3">Take Attendance</h4>
  <form method="POST">
    <div class="mb-3">
      <select name="class_id" class="form-control select2" required onchange="this.form.submit()">
        <option value="">Select Class</option>
        <?php
        $res = mysqli_query($conn, "SELECT * FROM classes");
        while ($row = mysqli_fetch_assoc($res)) {
            echo "<option value='{$row['id']}'>{$row['class_name']}</option>";
        }
        ?>
      </select>
    </div>
  </form>
  <?php
  if (isset($_POST['class_id'])) {
    $cid = $_POST['class_id'];
    $students = mysqli_query($conn, "SELECT * FROM students WHERE class_id='$cid'");
    echo "<form method='POST' action='save_attendance.php'>";
    echo "<input type='hidden' name='class_id' value='$cid'>";
    echo "<table class='table'>
            <thead><tr><th>Student</th><th>Present?</th></tr></thead>
            <tbody>";
    while ($row = mysqli_fetch_assoc($students)) {
        echo "<tr>
                <td>{$row['name']}</td>
                <td><input type='checkbox' name='present[]' value='{$row['id']}'></td>
              </tr>";
    }
    echo "</tbody></table>
          <button type='submit' name='save_attendance' class='btn btn-success'>Save Attendance</button>
          </form>";
          
  }
  ?>
  
<!-- Bootstrap JS & Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- jQuery (optional but safe) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Bootstrap 5 JS bundle includes Popper.js -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</div>
