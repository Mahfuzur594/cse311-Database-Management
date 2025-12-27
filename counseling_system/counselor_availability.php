<?php
session_start();
require 'db.php';
require 'partials/header.php';
require 'partials/navbar.php';

$counselor_id = $pdo->query("
SELECT counselor_id FROM Counselors WHERE user_id=".$_SESSION['user_id']
)->fetchColumn();

if ($_POST) {
$stmt = $pdo->prepare("
INSERT INTO Availability_slots (weekday, start_time, end_time, counselor_id)
VALUES (?, ?, ?, ?)
");
$stmt->execute([$_POST['day'], $_POST['start'], $_POST['end'], $counselor_id]);
}
?>

<div class="container mt-5">
<h3>Add Availability</h3>
<form method="POST">
<input name="day" class="form-control mb-2" placeholder="Weekday">
<input type="time" name="start" class="form-control mb-2">
<input type="time" name="end" class="form-control mb-2">
<button class="btn btn-primary">Add</button>
</form>
</div>

<?php require 'partials/footer.php'; ?>
