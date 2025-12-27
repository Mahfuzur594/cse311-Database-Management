<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
  <div class="container">
    
    <!-- Brand -->
    <a class="navbar-brand fw-bold" href="#">
        Counseling System
    </a>

    <!-- Toggle Button (Mobile) -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Navbar Links -->
    <div class="collapse navbar-collapse" id="mainNavbar">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">

        <!-- Not Logged In -->
        <?php if (!isset($_SESSION['role'])): ?>
          <li class="nav-item">
            <a class="nav-link" href="index.php">Login</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="register.php">Register</a>
          </li>
        <?php endif; ?>

        <!-- Logged In -->
        <?php if (isset($_SESSION['role'])): ?>

          <!-- Dashboard (Common) -->
          <li class="nav-item">
            <a class="nav-link" href="dashboard.php">Dashboard</a>
          </li>

          <!-- STUDENT -->
          <?php if ($_SESSION['role'] == 'student'): ?>
            <li class="nav-item">
              <a class="nav-link" href="student_appointments.php">Appointments</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="student_resources.php">Resources</a>
            </li>
          <?php endif; ?>

          <!-- COUNSELOR -->
          <?php if ($_SESSION['role'] == 'counselor'): ?>
            <li class="nav-item">
              <a class="nav-link" href="counselor_availability.php">Availability</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="counselor_appointments.php">Appointments</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="counselor_resources.php">My Resources</a>
            </li>
          <?php endif; ?>

          <!-- ADMIN -->
          <?php if ($_SESSION['role'] == 'admin'): ?>
            <li class="nav-item">
              <a class="nav-link" href="admin_users.php">Users</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="admin_counselors.php">Counselors</a>
            </li>
          <?php endif; ?>

          <!-- Logout -->
          <li class="nav-item">
            <a class="nav-link text-warning fw-semibold" href="logout.php">
              Logout (<?= htmlspecialchars($_SESSION['name'] ?? '') ?>)
            </a>
          </li>

        <?php endif; ?>

      </ul>
    </div>
  </div>
</nav>
