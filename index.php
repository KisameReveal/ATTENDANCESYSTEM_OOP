<?php
session_start();
require_once 'database.php';
$conn = (new Database())->connect();

$message = '';

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    $year_level = $_POST['year_level'] ?: NULL;
    $course_id = $_POST['course_id'] ?: NULL;

    $stmt = $conn->prepare("INSERT INTO users (name, email, password, role, year_level, course_id) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $email, $password, $role, $year_level, $course_id]);
    $message = "Registration successful!";
}

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user;
        if ($user['role'] == 'admin') header('Location: admin.php');
        else header('Location: student.php');
        exit;
    } else {
        $message = "Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Attendance System</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="text-center mb-4">Attendance System</h2>
    <?php if($message): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <div class="card p-4 mb-4">
        <h4>Register</h4>
        <form method="POST">
            <input name="name" class="form-control mb-2" placeholder="Name" required>
            <input name="email" class="form-control mb-2" placeholder="Email" required>
            <input name="password" type="password" class="form-control mb-2" placeholder="Password" required>
            <select name="role" class="form-control mb-2">
                <option value="student">Student</option>
                <option value="admin">Admin</option>
            </select>
            <input name="course_id" class="form-control mb-2" placeholder="Course ID (optional)">
            <input name="year_level" class="form-control mb-2" placeholder="Year Level (optional)">
            <button name="register" class="btn btn-primary btn-block">Register</button>
        </form>
    </div>

    <div class="card p-4">
        <h4>Login</h4>
        <form method="POST">
            <input name="email" class="form-control mb-2" placeholder="Email" required>
            <input name="password" type="password" class="form-control mb-2" placeholder="Password" required>
            <button name="login" class="btn btn-success btn-block">Login</button>
        </form>
    </div>
</div>
</body>
</html>
