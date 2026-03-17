<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!-- Bootstrap 5 CSS (ensure it's included once in your main page if needed) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">Student ERP</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">

        <!-- Staff -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle <?= ($current_page == 'registration.php' || $current_page == 'display_staff.php') ? 'active' : '' ?>" href="#" role="button" data-bs-toggle="dropdown">
            Staff
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item <?= ($current_page == 'registration.php') ? 'active bg-light text-dark' : '' ?>" href="registration.php">Register Staff</a></li>
            <li><a class="dropdown-item <?= ($current_page == 'display_staff.php') ? 'active bg-light text-dark' : '' ?>" href="display_staff.php">Display Staff</a></li>
          </ul>
        </li>

        <!-- Student -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle <?= ($current_page == 'student.php' || $current_page == 'display_student.php') ? 'active' : '' ?>" href="#" role="button" data-bs-toggle="dropdown">
            Student
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item <?= ($current_page == 'student.php') ? 'active bg-light text-dark' : '' ?>" href="student.php">Register Student</a></li>
            <li><a class="dropdown-item <?= ($current_page == 'display_student.php') ? 'active bg-light text-dark' : '' ?>" href="display_student.php">Display Student</a></li>
          </ul>
        </li>

        <!-- Class -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle <?= ($current_page == 'class.php' || $current_page == 'view_classes.php' || $current_page == 'take_attendance.php') ? 'active' : '' ?>" href="#" role="button" data-bs-toggle="dropdown">
            Class
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item <?= ($current_page == 'class.php') ? 'active bg-light text-dark' : '' ?>" href="class.php">Add Class</a></li>
            <li><a class="dropdown-item <?= ($current_page == 'view_classes.php') ? 'active bg-light text-dark' : '' ?>" href="view_classes.php">View Classes</a></li>
            <li><a class="dropdown-item <?= ($current_page == 'take_attendance.php') ? 'active bg-light text-dark' : '' ?>" href="take_attendance.php">Take Attendance</a></li>
          </ul>
        </li>

      </ul>

      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link text-white" href="logout.php">Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Scripts (include only once at end of body in your layout/main pages) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
