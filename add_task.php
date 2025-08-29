<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student_study_planner";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $subject = $_POST['subject'];
    $task = $_POST['task'];
    $due_date = $_POST['due_date'];

    $stmt = $conn->prepare("INSERT INTO tasks (subject, task, due_date) VALUES (?, ?, ?)");
    if (!$stmt) {
        die("SQL Error: " . $conn->error); // 👈 shows exact error instead of crashing
    }

    $stmt->bind_param("sss", $subject, $task, $due_date);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error executing: " . $stmt->error;
    }
    $stmt->close();
}
$conn->close();
?>