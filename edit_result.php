<?php
include 'db_connect.php'; // Use centralized DB connection

function calculate_grade($marks) {
    if ($marks >= 85) return "A+";
    if ($marks >= 70) return "A";
    if ($marks >= 65) return "A-";
    if ($marks >= 60) return "B+";
    if ($marks >= 55) return "B";
    if ($marks >= 45) return "B-";
    if ($marks >= 35) return "C+";
    if ($marks >= 30) return "C";
    if ($marks >= 25) return "C-";
    if ($marks >= 20) return "D+";
    if ($marks >= 15) return "D";
    return "E";
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: teacher_dashboard.php#results");
    exit();
}

// Fetch result info
$stmt = $conn->prepare("SELECT * FROM marks WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$mark = $result->fetch_assoc();
$stmt->close();

// Update result
$message = "";
if (isset($_POST['update_result'])) {
    $studentid = $_POST['studentid'];
    $subjectcode = $_POST['subjectcode'];
    $subject = $_POST['subject'];
    $marks = (int)$_POST['marks'];
    $year = $_POST['year'];
    $semester = $_POST['semester'];
    $grade = calculate_grade($marks);

    $stmt = $conn->prepare("UPDATE marks SET studentid=?, subjectcode=?, subject=?, marks=?, grade=?, year=?, semester=? WHERE id=?");
    $stmt->bind_param("sssisis", $studentid, $subjectcode, $subject, $marks, $grade, $year, $semester, $id);
    if ($stmt->execute()) {
        $message = "Result updated successfully!";
    } else {
        $message = "Error updating result.";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Result</title>
<link rel="stylesheet" href="teacher_dashboard.css">
</head>
<body>
<div class="container">
    <h2>Edit Result</h2>
    <?php if($message) echo "<p class='success'>$message</p>"; ?>
    <form method="post" class="form-inline">
        <input type="text" name="studentid" value="<?php echo htmlspecialchars($mark['studentid']); ?>" required>
        <input type="text" name="subjectcode" value="<?php echo htmlspecialchars($mark['subjectcode']); ?>" required>
        <input type="text" name="subject" value="<?php echo htmlspecialchars($mark['subject']); ?>" required>
        <input type="number" name="marks" value="<?php echo $mark['marks']; ?>" min="0" max="100" required>
        <select name="year" required>
            <option value="1" <?php if($mark['year']==1) echo "selected"; ?>>1 Year</option>
            <option value="2" <?php if($mark['year']==2) echo "selected"; ?>>2 Year</option>
            <option value="3" <?php if($mark['year']==3) echo "selected"; ?>>3 Year</option>
            <option value="4" <?php if($mark['year']==4) echo "selected"; ?>>4 Year</option>
        </select>
        <select name="semester" required>
            <?php
            $semesters = ["1 Year 1 Semester","1 Year 2 Semester","2 Year 1 Semester","2 Year 2 Semester",
                          "3 Year 1 Semester","3 Year 2 Semester","4 Year 1 Semester","4 Year 2 Semester"];
            foreach($semesters as $sem){
                $selected = ($mark['semester']==$sem) ? "selected" : "";
                echo "<option value='$sem' $selected>$sem</option>";
            }
            ?>
        </select>
        <button type="submit" name="update_result">Update Result</button>
    </form>
    <a href="teacher_dashboard.php#results" class="btn">Back to Dashboard</a>
</div>
</body>
</html>
