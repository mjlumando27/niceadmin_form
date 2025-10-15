<?php
include 'connection.php';

$sql = "SELECT r.registration_id, s.name AS student_name, s.email, c.course_name, r.registration_date
        FROM registrations r
        JOIN students s ON r.student_id = s.student_id
        JOIN courses c ON r.course_id = c.course_id
        ORDER BY r.registration_date DESC
        LIMIT 25";

$results = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <title>View Registered Students - NiceAdmin</title>
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet" />
  <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet" />
  <link href="assets/css/style.css" rel="stylesheet" />
</head>

<body>

<!-- ======= Header ======= -->
<header id="header" class="header fixed-top d-flex align-items-center">
  <div class="d-flex align-items-center justify-content-between">
    <a href="index.php" class="logo d-flex align-items-center">
      <img src="assets/img/logo.png" alt=""/>
      <span class="d-none d-lg-block">NiceAdmin</span>
    </a>
    <i class="bi bi-list toggle-sidebar-btn"></i>
  </div>
</header>

<!-- ======= Sidebar ======= -->
<aside id="sidebar" class="sidebar">
  <ul class="sidebar-nav" id="sidebar-nav">

    <li class="nav-item">
      <a class="nav-link collapsed" href="index.php">
        <i class="bi bi-grid"></i>
        <span>Dashboard</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link" data-bs-toggle="collapse" data-bs-target="#forms-nav" href="#">
        <i class="bi bi-journal-text"></i><span>Forms</span><i class="bi bi-chevron-down ms-auto"></i>
      </a>
      <ul id="forms-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
        <li><a href="add_courses.php"><i class="bi bi-circle"></i><span>Add Courses</span></a></li>
        <li><a href="add_students.php"><i class="bi bi-circle"></i><span>Add Students</span></a></li>
        <li><a href="register_students.php"><i class="bi bi-circle"></i><span>Register Students</span></a></li>
      </ul>
    </li>

    <li class="nav-item">
      <a class="nav-link" data-bs-toggle="collapse" data-bs-target="#tables-nav" href="#">
        <i class="bi bi-layout-text-window-reverse"></i><span>Tables</span><i class="bi bi-chevron-down ms-auto"></i>
      </a>
      <ul id="tables-nav" class="nav-content collapse show" data-bs-parent="#sidebar-nav">
        <li><a href="view_students.php"><i class="bi bi-circle"></i><span>View Students</span></a></li>
        <li><a href="view_registered_students.php" class="active"><i class="bi bi-circle"></i><span>View Registered Students</span></a></li>
      </ul>
    </li>

  </ul>
</aside>

<!-- ======= Main ======= -->
<main id="main" class="main">

  <div class="pagetitle">
    <h1>View Registered Students</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
        <li class="breadcrumb-item">Tables</li>
        <li class="breadcrumb-item active">View Registered Students</li>
      </ol>
    </nav>
  </div>

  <section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="card">
          <div class="card-body pt-4">

            <h5 class="card-title">All Registered Students</h5>

            <table class="table datatable">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Student Name</th>
                  <th>Email</th>
                  <th>Course</th>
                  <th>Registration Date</th>
                </tr>
              </thead>
              <tbody>
                <?php if ($results && $results->num_rows > 0): ?>
                  <?php while ($row = $results->fetch_assoc()): ?>
                    <tr>
                      <td><?= htmlspecialchars($row['registration_id']) ?></td>
                      <td><?= htmlspecialchars($row['student_name']) ?></td>
                      <td><?= htmlspecialchars($row['email']) ?></td>
                      <td><?= htmlspecialchars($row['course_name']) ?></td>
                      <td><?= htmlspecialchars($row['registration_date']) ?></td>
                    </tr>
                  <?php endwhile; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="5" class="text-center">No registrations found.</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>

          </div>
        </div>

      </div>
    </div>
  </section>

</main>

<!-- ======= Footer ======= -->
<footer id="footer" class="footer">
  <div class="copyright">
    &copy; Copyright <strong><span>NiceAdmin</span></strong>. All Rights Reserved
  </div>
  <div class="credits">
    Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
  </div>
</footer>

<a href="#" class="back-to-top d-flex align-items-center justify-content-center">
  <i class="bi bi-arrow-up-short"></i>
</a>

<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/simple-datatables/simple-datatables.js"></script>
<script src="assets/js/main.js"></script>

</body>
</html>
