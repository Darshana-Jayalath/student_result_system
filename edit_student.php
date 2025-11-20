<?php
include 'db_connect.php'; // Use centralized DB connection

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: teacher_dashboard.php#students");
    exit();
}

// Fetch student info
$stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$stmt->close();

// Update student
$message = "";
if (isset($_POST['update_student'])) {
    $name = $_POST['name'];
    $studentid = $_POST['studentid'];
    $gmail = $_POST['gmail'];

    $stmt = $conn->prepare("UPDATE students SET name=?, studentid=?, gmail=? WHERE id=?");
    $stmt->bind_param("sssi", $name, $studentid, $gmail, $id);
    if ($stmt->execute()) {
        $message = "Student updated successfully!";
    } else {
        $message = "Error updating student.";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Student</title>
<link rel="stylesheet" href="teacher_dashboard.css">
</head>
<body>
<div class="container">
    <h2>Edit Student</h2>
    <?php if($message) echo "<p class='success'>$message</p>"; ?>
    <form method="post" class="form-inline">
        <input type="text" name="name" value="<?php echo htmlspecialchars($student['name']); ?>" required>
        <input type="text" name="studentid" value="<?php echo htmlspecialchars($student['studentid']); ?>" required>
        <input type="email" name="gmail" value="<?php echo htmlspecialchars($student['gmail']); ?>" required>
        <button type="submit" name="update_student">Update Student</button>
    </form>
    <a href="teacher_dashboard.php#students" class="btn">Back to Dashboard</a>
</div>
</body>
</html>
