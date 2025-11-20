<?php
include 'db_connect.php'; // Use centralized DB connection

$studentid = $_GET['studentid'] ?? '';
$student = null;
$marks = [];

if($studentid){
    // Fetch student info
    $stmt = $conn->prepare("SELECT * FROM students WHERE studentid=?");
    $stmt->bind_param("s", $studentid);
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();
    $stmt->close();

    // Fetch marks
    if($student){
        $stmt = $conn->prepare("SELECT * FROM marks WHERE studentid=? ORDER BY year, semester");
        $stmt->bind_param("s", $studentid);
        $stmt->execute();
        $marks = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Student Result</title>
<link rel="stylesheet" href="result.css">
</head>
<body>
<header>
    <div class="container">
        <div class="logo">University Results</div>
        <nav>
            <ul>
                <li><a href="index.html">Home</a></li>
                <li><a href="result.php">Search Again</a></li>
            </ul>
        </nav>
    </div>
</header>

<section class="section">
    <div class="container">
        <h2>Student Result</h2>
        <?php if(!$student): ?>
            <p class="error">No student found with ID "<?php echo htmlspecialchars($studentid); ?>"</p>
            <a href="result.php" class="btn">Search Again</a>
        <?php else: ?>
            <p><strong>Name:</strong> <?php echo htmlspecialchars($student['name']); ?></p>
            <p><strong>Student ID:</strong> <?php echo htmlspecialchars($student['studentid']); ?></p>

            <table>
                <thead>
                    <tr>
                        <th>Year & Semester</th>
                        <th>Subject Code</th>
                        <th>Subject</th>
                        <th>Marks</th>
                        <th>Grade</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($marks as $row): ?>
                    <tr>
                        <td><?php echo $row['semester']; ?></td>
                        <td><?php echo htmlspecialchars($row['subjectcode']); ?></td>
                        <td><?php echo htmlspecialchars($row['subject']); ?></td>
                        <td><?php echo $row['marks']; ?></td>
                        <td><?php echo $row['grade']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <a href="result.php" class="btn">Search Again</a>
        <?php endif; ?>
    </div>
</section>
</body>
</html>
