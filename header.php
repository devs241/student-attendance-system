<?php
require_once 'Auth.php';
$auth = new Auth();

if (!$auth->isLoggedIn()) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Attendance System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <span class="nav-brand">Student Attendance</span>
            
            <ul class="nav-links">
                <li>
                    <a href="index.php" class="nav-link <?php echo (isset($page) && $page == 'attendance') ? 'active' : ''; ?>">
                        Mark Attendance
                    </a>
                </li>
                <li>
                    <a href="students.php" class="nav-link <?php echo (isset($page) && $page == 'students') ? 'active' : ''; ?>">
                        Manage Students
                    </a>
                </li>
            </ul>
            
            <a href="logout.php" class="btn btn-logout">Logout</a>
        </div>
    </nav>

    <div class="main-container">