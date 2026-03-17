<?php
session_start();
include('config.php');
if (!isset($_SESSION['staff_email'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['submit_student'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $class = $_POST['class'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Upload photo
    $photoPath = '';
    if ($_FILES['photo']['name']) {
        $photoName = time() . '_' . $_FILES['photo']['name'];
        $photoTmp = $_FILES['photo']['tmp_name'];
        $photoPath = 'uploads/photos/' . $photoName;
        move_uploaded_file($photoTmp, $photoPath);
    }

    $sql = "INSERT INTO students (name, email, phone, class_id, password, photo_path) 
            VALUES ('$name', '$email', '$phone', '$class', '$pass', '$photoPath')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Student registered successfully');</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Register Student</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropify/0.2.2/css/dropify.min.css" />
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
</head>
<body class="bg-light">
<?php include('navbar.php'); ?>
<div class="container mt-5">
  <div class="card shadow-lg">
    <div class="card-header bg-primary text-white">
      <h4 class="text-center">Register New Student</h4>
    </div>
    <div class="card-body">
      <form method="POST" enctype="multipart/form-data">
        <input type="text" name="name" class="form-control mb-2" placeholder="Full Name" required>
        <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
        <input type="tel" name="phone" class="form-control mb-2" placeholder="Phone Number" required>

        <select name="class" class="form-control mb-2 select2" required>
          <option value="">Select Class</option>
          <?php
          $res = mysqli_query($conn, "SELECT * FROM classes");
          while ($row = mysqli_fetch_assoc($res)) {
              echo "<option value='{$row['id']}'>{$row['class_name']}</option>";
          }
          ?>
        </select>

        <input type="file" name="photo" class="dropify mb-3" data-allowed-file-extensions="jpg png jpeg" required />

        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
        <button type="submit" name="submit_student" class="btn btn-success w-100">Register Student</button>
      </form>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropify/0.2.2/js/dropify.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
  $(document).ready(function () {
    $('.dropify').dropify();
    $('.select2').select2({ placeholder: "Select Class" });
  });
</script>
</body>
</html>
