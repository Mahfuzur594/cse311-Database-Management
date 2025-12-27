<?php
session_start();
require 'db.php';

$student_id = $pdo->query("
SELECT student_id FROM Students WHERE user_id = ".$_SESSION['user_id']
)->fetchColumn();

$sql = "INSERT INTO Appointments
(appointment_date, start_time, end_time, status, reason, student_id, counselor_id)
VALUES (?, ?, ?, 'Pending', ?, ?, ?)";

$stmt = $pdo->prepare($sql);
$stmt->execute([
$_POST['date'],
$_POST['start'],
$_POST['end'],
$_POST['reason'],
$student_id,
$_POST['counselor_id']
]);

header("Location: student.php");
