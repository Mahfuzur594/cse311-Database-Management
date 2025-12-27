<?php
require 'db.php';
require 'partials/header.php';
require 'partials/navbar.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-success text-white text-center">
                    <h4>Register</h4>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input class="form-control mb-2" name="first_name" placeholder="First Name" required>
                        <input class="form-control mb-2" name="last_name" placeholder="Last Name" required>
                        <input class="form-control mb-2" name="email" placeholder="Email" type="email" required>
                        <input class="form-control mb-2" name="password" type="password" placeholder="Password" required>
                        <input class="form-control mb-2" name="dob" type="date">

                        <select class="form-control mb-3" name="role" id="roleSelect" required>
                            <option value="student">Student</option>
                            <option value="counselor">Counselor</option>
                        </select>

                        <!-- Additional fields for Student -->
                        <div id="studentFields">
                            <input class="form-control mb-2" name="program" placeholder="Program">
                            <input class="form-control mb-2" name="year" type="number" placeholder="Year">
                        </div>

                        <button class="btn btn-success w-100">Register</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Show/hide student fields based on role
document.getElementById('roleSelect').addEventListener('change', function() {
    let studentFields = document.getElementById('studentFields');
    if (this.value === 'student') {
        studentFields.style.display = 'block';
    } else {
        studentFields.style.display = 'none';
    }
});
// Initially show student fields
document.getElementById('roleSelect').dispatchEvent(new Event('change'));
</script>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = $_POST['first_name'];
    $last_name  = $_POST['last_name'];
    $email      = $_POST['email'];
    $password   = $_POST['password'];
    $dob        = $_POST['dob'];
    $role       = $_POST['role'];

    // 1️⃣ Insert into Users
    $sql = "INSERT INTO Users (email, password_hash, first_name, last_name, dob, role)
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email, md5($password), $first_name, $last_name, $dob, $role]);

    $user_id = $pdo->lastInsertId(); // Get the new user_id

    // 2️⃣ Insert into Students or Counselors based on role
    if ($role === 'student') {
        $program = $_POST['program'];
        $year    = $_POST['year'];

        $sql2 = "INSERT INTO Students (program, year, user_id) VALUES (?, ?, ?)";
        $stmt2 = $pdo->prepare($sql2);
        $stmt2->execute([$program, $year, $user_id]);
    } elseif ($role === 'counselor') {
        $sql2 = "INSERT INTO Counselors (bio, office, user_id) VALUES (?, ?, ?)";
        $stmt2 = $pdo->prepare($sql2);
        // For now, we can leave bio and office empty
        $stmt2->execute(['', '', $user_id]);
    }

    echo "<script>alert('Registered successfully'); window.location='login.php';</script>";
}
require 'partials/footer.php';
?>
