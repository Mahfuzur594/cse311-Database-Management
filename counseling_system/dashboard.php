<?php
session_start();
if (!isset($_SESSION['role'])) {
    header("Location: index.php");
}

if ($_SESSION['role'] == 'admin') {
    header("Location: admin.php");
} elseif ($_SESSION['role'] == 'student') {
    header("Location: student.php");
} else {
    header("Location: counselor.php");
}
