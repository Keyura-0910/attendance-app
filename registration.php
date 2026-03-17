<?php
session_start();
if (!isset($_SESSION['staff_email'])) {
    header("Location: login.php");
    exit();
}
include('config.php');

if (isset($_POST['submit_staff'])) {
    $empName = $_POST['emp_name'];
    $empCode = $_POST['emp_code'];
    $doj = $_POST['doj'];
    $dob = $_POST['dob'];
    $email = $_POST['emp_email'];
    $phone = $_POST['phone_number'];
    $dept = $_POST['dept'];
    $desig = $_POST['desig'];
    $pass = password_hash($_POST['pas'], PASSWORD_DEFAULT);

    // Upload photo
    $photoPath = '';
    if ($_FILES['photo']['name']) {
        $photoName = time() . '_' . $_FILES['photo']['name'];
        $photoTmp = $_FILES['photo']['tmp_name'];
        $photoPath = 'uploads/photos/' . $photoName;
        move_uploaded_file($photoTmp, $photoPath);
    }

    $sql = "INSERT INTO staff (full_name, emp_code, date_of_joining, date_of_birth, email_id, phone_number, department, designation, password, photo_path) 
            VALUES ('$empName', '$empCode', '$doj', '$dob', '$email', '$phone', '$dept', '$desig', '$pass', '$photoPath')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Staff registered successfully');</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Staff Registration</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropify/0.2.2/css/dropify.min.css" />
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
</head>
<body class="bg-light">
<?php include('navbar.php'); ?>
<div class="container mt-5">
  <div class="card shadow-lg">
    <div class="card-header bg-primary text-white">
      <h4 class="text-center">Register New Staff</h4>
    </div>
    <div class="card-body">
      <form method="POST" enctype="multipart/form-data">
        <input type="text" name="emp_name" class="form-control mb-2" placeholder="Full Name" required>
        <input type="text" name="emp_code" class="form-control mb-2" placeholder="Employee Code" required>
        <input type="date" name="doj" class="form-control mb-2" placeholder="Date of Joining" required>
        <input type="date" name="dob" class="form-control mb-2" placeholder="Date of Birth" required>
        <input type="email" name="emp_email" class="form-control mb-2" placeholder="Email" required>
        <input type="tel" name="phone_number" class="form-control mb-2" placeholder="Phone Number" required>

        <select name="dept" class="form-control mb-2 select2" required>
          <option value="">Select Department</option>
          <option value="Computer Science">Computer Science</option>
          <option value="Mathematics">Mathematics</option>
          <option value="Physics">Physics</option>
        </select>

        <select name="desig" class="form-control mb-2 select2" required>
          <option value="">Select Designation</option>
          <option value="Lecturer">Lecturer</option>
          <option value="Assistant Professor">Assistant Professor</option>
          <option value="Professor">Professor</option>
        </select>

        <input type="file" name="photo" class="dropify mb-3" data-allowed-file-extensions="jpg png jpeg" required />

        <input type="password" name="pas" class="form-control mb-3" placeholder="Password" required>
        <button type="submit" name="submit_staff" class="btn btn-success w-100">Register Staff</button>
      </form>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropify/0.2.2/js/dropify.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
  $(document).ready(function() {
    $('.dropify').dropify();
    $('.select2').select2({ placeholder: "Select an option" });
  });
</script>
</body>
</html>
