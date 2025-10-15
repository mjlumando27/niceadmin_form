<?php
include 'connection.php';

// 1. Total Students Count
$result = $conn->query("SELECT COUNT(*) as count FROM students");
$total_students = $result ? $result->fetch_assoc()['count'] : 0;

// 2. Total Courses Count
$result = $conn->query("SELECT COUNT(*) as count FROM courses");
$total_courses = $result ? $result->fetch_assoc()['count'] : 0;

// 3. Total Registrations Count
$result = $conn->query("SELECT COUNT(*) as count FROM registrations");
$total_registrations = $result ? $result->fetch_assoc()['count'] : 0;

// 4. Students per Course (bar chart data)
$students_per_course = [];
$sql = "
    SELECT c.course_name, COUNT(r.registration_id) AS count
    FROM courses c
    LEFT JOIN registrations r ON c.course_id = r.course_id
    GROUP BY c.course_id
    ORDER BY count DESC
";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $students_per_course[] = $row;
}

// 5. Registrations per Month (last 6 months) (line chart data)
$registrations_per_month = [];
// Prepare array of last 6 months YYYY-MM
$months = [];
for ($i = 5; $i >= 0; $i--) {
    $months[] = date('Y-m', strtotime("-$i month"));
}
$sql = "
    SELECT DATE_FORMAT(registration_date, '%Y-%m') AS month, COUNT(*) AS count
    FROM registrations
    WHERE registration_date >= DATE_FORMAT(CURDATE() - INTERVAL 5 MONTH, '%Y-%m-01')
    GROUP BY month
    ORDER BY month ASC
";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $registrations_per_month[$row['month']] = (int)$row['count'];
}
// Fill missing months with 0
foreach ($months as $month) {
    if (!isset($registrations_per_month[$month])) {
        $registrations_per_month[$month] = 0;
    }
}
ksort($registrations_per_month);

// 6. Course Distribution (pie chart)
$course_distribution = [];
$sql = "
    SELECT c.course_name, COUNT(r.registration_id) AS count
    FROM courses c
    LEFT JOIN registrations r ON c.course_id = r.course_id
    GROUP BY c.course_id
";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $course_distribution[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <title>Dashboard - NiceAdmin</title>
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet" />
  <link href="assets/css/style.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <!-- Header -->
  <header id="header" class="header fixed-top d-flex align-items-center">
    <div class="d-flex align-items-center justify-content-between">
      <a href="index.php" class="logo d-flex align-items-center">
        <img src="assets/img/logo.png" alt="" />
        <span class="d-none d-lg-block">NiceAdmin</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div>
  </header>

  <!-- Sidebar -->
  <aside id="sidebar" class="sidebar">
    <ul class="sidebar-nav" id="sidebar-nav">
      <li class="nav-item">
        <a class="nav-link active" href="index.php">
          <i class="bi bi-grid"></i><span>Dashboard</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#forms-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-journal-text"></i><span>Forms</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="forms-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
          <li><a href="add_courses.php"><i class="bi bi-circle"></i>Add Courses</a></li>
          <li><a href="add_students.php"><i class="bi bi-circle"></i>Add Students</a></li>
          <li><a href="register_students.php"><i class="bi bi-circle"></i>Register Students</a></li>
        </ul>
      </li>
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#tables-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-layout-text-window-reverse"></i><span>Tables</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="tables-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
          <li><a href="view_students.php"><i class="bi bi-circle"></i>View Students</a></li>
          <li><a href="view_registered_students.php"><i class="bi bi-circle"></i>View Registered Students</a></li>
        </ul>
      </li>
    </ul>
  </aside>

  <!-- Main -->
  <main id="main" class="main">
    <div class="pagetitle">
      <h1>Dashboard</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item active">Dashboard</li>
        </ol>
      </nav>
    </div>

    <section class="section dashboard">
      <div class="row">

        <!-- Cards -->
        <div class="col-lg-4 col-md-6">
          <div class="card info-card sales-card">
            <div class="card-body">
              <h5 class="card-title">Total Students</h5>
              <div class="d-flex align-items-center">
                <div class="ps-3">
                  <h6><?= $total_students ?></h6>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-6">
          <div class="card info-card revenue-card">
            <div class="card-body">
              <h5 class="card-title">Total Courses</h5>
              <div class="d-flex align-items-center">
                <div class="ps-3">
                  <h6><?= $total_courses ?></h6>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-md-6">
          <div class="card info-card customers-card">
            <div class="card-body">
              <h5 class="card-title">Total Registrations</h5>
              <div class="d-flex align-items-center">
                <div class="ps-3">
                  <h6><?= $total_registrations ?></h6>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Charts -->
        <div class="col-lg-6">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Students per Course</h5>
              <canvas id="studentsPerCourseChart"></canvas>
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Registrations per Month (Last 6 Months)</h5>
              <canvas id="registrationsPerMonthChart"></canvas>
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Course Distribution</h5>
              <canvas id="courseDistributionChart"></canvas>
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
    <div class="credits">Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a></div>
  </footer>

  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <script>
    // Chart 1: Students per Course (Bar)
    const ctx1 = document.getElementById('studentsPerCourseChart').getContext('2d');
    const studentsPerCourseChart = new Chart(ctx1, {
      type: 'bar',
      data: {
        labels: <?= json_encode(array_column($students_per_course, 'course_name')) ?>,
        datasets: [{
          label: 'Number of Students',
          data: <?= json_encode(array_column($students_per_course, 'count')) ?>,
          backgroundColor: 'rgba(54, 162, 235, 0.7)',
          borderColor: 'rgba(54, 162, 235, 1)',
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        scales: { y: { beginAtZero: true, precision: 0 } }
      }
    });

    // Chart 2: Registrations per Month (Line)
    const ctx2 = document.getElementById('registrationsPerMonthChart').getContext('2d');
    const registrationsPerMonthChart = new Chart(ctx2, {
      type: 'line',
      data: {
        labels: <?= json_encode(array_keys($registrations_per_month)) ?>,
        datasets: [{
          label: 'Registrations',
          data: <?= json_encode(array_values($registrations_per_month)) ?>,
          fill: true,
          borderColor: 'rgba(75, 192, 192, 1)',
          backgroundColor: 'rgba(75, 192, 192, 0.2)',
          tension: 0.3,
          pointRadius: 5,
          pointHoverRadius: 7
        }]
      },
      options: { responsive: true }
    });

    // Chart 3: Course Distribution (Pie)
    const ctx3 = document.getElementById('courseDistributionChart').getContext('2d');
    const courseDistributionChart = new Chart(ctx3, {
      type: 'pie',
      data: {
        labels: <?= json_encode(array_column($course_distribution, 'course_name')) ?>,
        datasets: [{
          label: 'Registrations',
          data: <?= json_encode(array_column($course_distribution, 'count')) ?>,
          backgroundColor: [
            'rgba(255, 99, 132, 0.7)',
            'rgba(54, 162, 235, 0.7)',
            'rgba(255, 206, 86, 0.7)',
            'rgba(75, 192, 192, 0.7)',
            'rgba(153, 102, 255, 0.7)',
            'rgba(255, 159, 64, 0.7)'
          ],
          borderColor: 'rgba(255, 255, 255, 1)',
          borderWidth: 2
        }]
      },
      options: { responsive: true }
    });
  </script>
</body>
</html>
