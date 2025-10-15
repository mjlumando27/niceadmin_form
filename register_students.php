<?php
include 'connection.php';

$success = "";
$error = "";

// Fetch students and courses
$students = $conn->query("SELECT student_id, name FROM students");
$courses = $conn->query("SELECT course_id, course_name FROM courses");

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $student_id = $_POST['student_id'];
  $course_id = $_POST['course_id'];

  if (!empty($student_id) && !empty($course_id)) {
    // Check for duplicate registration
    $check = $conn->prepare("SELECT * FROM registrations WHERE student_id = ? AND course_id = ?");
    $check->bind_param("ii", $student_id, $course_id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
      $error = "Student is already registered for this course.";
    } else {
      $stmt = $conn->prepare("INSERT INTO registrations (student_id, course_id) VALUES (?, ?)");
      $stmt->bind_param("ii", $student_id, $course_id);

      if ($stmt->execute()) {
        $success = "Student registered successfully!";
      } else {
        $error = "Error: " . $stmt->error;
      }
      $stmt->close();
    }
    $check->close();
  } else {
    $error = "Please select both student and course.";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Register Students - NiceAdmin</title>
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>

<body>

<!-- Header -->
<header id="header" class="header fixed-top d-flex align-items-center">
  <div class="d-flex align-items-center justify-content-between">
    <a href="index.php" class="logo d-flex align-items-center">
      <img src="assets/img/logo.png" alt="">
      <span class="d-none d-lg-block">NiceAdmin</span>
    </a>
    <i class="bi bi-list toggle-sidebar-btn"></i>
  </div>
</header>

<!-- Sidebar -->
<aside id="sidebar" class="sidebar">
  <ul class="sidebar-nav" id="sidebar-nav">
    <li class="nav-item">
      <a class="nav-link collapsed" href="index.php">
        <i class="bi bi-grid"></i>
        <span>Dashboard</span>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" data-bs-target="#forms-nav" data-bs-toggle="collapse" href="#">
        <i class="bi bi-journal-text"></i><span>Forms</span><i class="bi bi-chevron-down ms-auto"></i>
      </a>
      <ul id="forms-nav" class="nav-content collapse show" data-bs-parent="#sidebar-nav">
        <li><a href="add_courses.php"><i class="bi bi-circle"></i><span>Add Courses</span></a></li>
        <li><a href="add_students.php"><i class="bi bi-circle"></i><span>Add Students</span></a></li>
        <li><a href="register_students.php" class="active"><i class="bi bi-circle"></i><span>Register Students</span></a></li>
      </ul>
    </li>
    <li class="nav-item">
      <a class="nav-link collapsed" data-bs-target="#tables-nav" data-bs-toggle="collapse" href="#">
        <i class="bi bi-layout-text-window-reverse"></i><span>Tables</span><i class="bi bi-chevron-down ms-auto"></i>
      </a>
      <ul id="tables-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
        <li><a href="view_students.php"><i class="bi bi-circle"></i><span>View Students</span></a></li>
        <li><a href="view_registered_students.php"><i class="bi bi-circle"></i><span>View Registered Students</span></a></li>
      </ul>
    </li>
  </ul>
</aside>

<!-- Main -->
<main id="main" class="main">
  <div class="pagetitle">
    <h1>Register Student to Course</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
        <li class="breadcrumb-item">Forms</li>
        <li class="breadcrumb-item active">Register Students</li>
      </ol>
    </nav>
  </div>

  <section class="section">
    <div class="row">
      <div class="col-lg-6">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Registration Form</h5>

            <?php if ($success): ?>
              <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= $success ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            <?php elseif ($error): ?>
              <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= $error ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            <?php endif; ?>

            <form method="post" action="register_students.php">
              <div class="mb-3">
                <label for="student_id" class="form-label">Select Student</label>
                <select name="student_id" id="student_id" class="form-select" required>
                  <option value="">-- Choose Student --</option>
                  <?php while ($row = $students->fetch_assoc()): ?>
                    <option value="<?= $row['student_id'] ?>"><?= htmlspecialchars($row['name']) ?></option>
                  <?php endwhile; ?>
                </select>
              </div>

              <div class="mb-3">
                <label for="course_id" class="form-label">Select Course</label>
                <select name="course_id" id="course_id" class="form-select" required>
                  <option value="">-- Choose Course --</option>
                  <?php while ($row = $courses->fetch_assoc()): ?>
                    <option value="<?= $row['course_id'] ?>"><?= htmlspecialchars($row['course_name']) ?></option>
                  <?php endwhile; ?>
                </select>
              </div>

              <button type="submit" class="btn btn-primary">Register Student</button>
            </form>

          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<!-- Footer -->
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
<script src="assets/js/main.js"></script>
</body>
</html>
