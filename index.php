<?php
$servername = "localhost";
$username = "root";   // default for XAMPP
$password = "";       // default no password
$dbname = "student_study_planner";

// Connect to DB
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// Fetch all tasks
$result = $conn->query("SELECT * FROM tasks ORDER BY due_date ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Study Planner</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Student Study Planner</h1>

    <form action="add_task.php" method="POST">
        <label>Subject</label>
        <input type="text" name="subject" placeholder="e.g. Mathematics" required>

        <label>Task</label>
        <textarea name="task" placeholder="Describe the study task..." required></textarea>

        <label>Due Date</label>
        <input type="date" name="due_date" required>

        <button type="submit">Add To Planner</button>
    </form>

    <h2>My Tasks</h2>
    <ul>
        <?php while ($row = $result->fetch_assoc()): ?>
            <li>
                <strong><?php echo htmlspecialchars($row['subject']); ?></strong> - 
                <?php echo htmlspecialchars($row['task']); ?> 
                (Due: <?php echo $row['due_date']; ?>)
            </li>
        <?php endwhile; ?>
    </ul>
</body>
</html>
<?php $conn->close(); ?>