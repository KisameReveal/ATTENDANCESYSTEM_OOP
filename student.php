<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'student') {
    header('Location: index.php'); exit;
}
require_once 'database.php';
$conn = (new Database())->connect();
$user = $_SESSION['user'];

$message = '';

if (isset($_POST['file_attendance'])) {
    $stmt = $conn->prepare("INSERT INTO attendance (user_id, course_id, year_level, time_in) VALUES (?, ?, ?, NOW())");
    $stmt->execute([$user['id'], $user['course_id'], $user['year_level']]);
    $message = "Attendance filed successfully!";
}

$history = $conn->prepare("SELECT * FROM attendance WHERE user_id = ?");
$history->execute([$user['id']]);
$records = $history->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2>Welcome, <?= htmlspecialchars($user['name']) ?></h2>
    <?php if ($message): ?><div class="alert alert-success"><?= $message ?></div><?php endif; ?>

    <div class="card p-3 mb-4">
        <h4>File Attendance</h4>
        <form method="POST">
            <button name="file_attendance" class="btn btn-primary">File Attendance Now</button>
        </form>
    </div>

    <h4>Attendance History</h4>
    <table class="table table-bordered">
        <tr><th>Date</th><th>Time In</th><th>Time Out</th></tr>
        <?php foreach ($records as $r): ?>
            <tr>
                <td><?= $r['date'] ?></td>
                <td><?= $r['time_in'] ?></td>
                <td><?= $r['time_out'] ?: '—' ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>
