<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header('Location: index.php'); exit;
}
require_once 'database.php';
$conn = (new Database())->connect();

$message = '';

if (isset($_POST['add_course'])) {
    $name = $_POST['course_name'];
    $conn->prepare("INSERT INTO courses (course_name) VALUES (?)")->execute([$name]);
    $message = "Course added!";
}

$courses = $conn->query("SELECT * FROM courses")->fetchAll(PDO::FETCH_ASSOC);
$attendances = $conn->query("
    SELECT a.*, u.name, c.course_name 
    FROM attendance a 
    JOIN users u ON a.user_id = u.id
    LEFT JOIN courses c ON a.course_id = c.id
    ORDER BY a.date DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2>Welcome, Admin</h2>
    <?php if ($message): ?><div class="alert alert-info"><?= $message ?></div><?php endif; ?>

    <div class="card p-3 mb-4">
        <h4>Add Course/Program</h4>
        <form method="POST">
            <input name="course_name" class="form-control mb-2" placeholder="Course Name" required>
            <button name="add_course" class="btn btn-primary">Add</button>
        </form>
    </div>

    <h4>Existing Courses</h4>
    <ul class="list-group mb-4">
        <?php foreach ($courses as $c): ?>
            <li class="list-group-item"><?= $c['course_name'] ?></li>
        <?php endforeach; ?>
    </ul>

    <h4>Attendance Records</h4>
    <table class="table table-bordered">
        <tr><th>Name</th><th>Course</th><th>Year</th><th>Date</th><th>Time In</th><th>Time Out</th></tr>
        <?php foreach ($attendances as $a): ?>
            <tr>
                <td><?= $a['name'] ?></td>
                <td><?= $a['course_name'] ?></td>
                <td><?= $a['year_level'] ?></td>
                <td><?= $a['date'] ?></td>
                <td><?= $a['time_in'] ?></td>
                <td><?= $a['time_out'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>
