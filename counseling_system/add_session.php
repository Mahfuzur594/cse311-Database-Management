<?php
session_start();
require 'db.php';

$counselor_id = $pdo->query("
SELECT counselor_id FROM Counselors WHERE user_id=".$_SESSION['user_id']
)->fetchColumn();

$stmt = $pdo->prepare("
INSERT INTO Sessions
(counselor_id, appointment_id, session_date, duration_minutes, summary, recommendations)
VALUES (?, ?, ?, ?, ?, ?)
");

$stmt->execute([
$counselor_id,
$_POST['appointment_id'],
$_POST['date'],
$_POST['duration'],
$_POST['summary'],
$_POST['recommendation']
]);

header("Location: counselor.php");
