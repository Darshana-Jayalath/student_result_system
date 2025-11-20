<?php
include 'db_connect.php'; // Use centralized DB connection

// Check login
if (!isset($_SESSION['teacher_gmail'])) {
    header("Location: teacher_login.html");
    exit();
}

// Helper function for grade
function calculate_grade($marks) {
    if($marks >= 85) return "A+";
    if($marks >= 70) return "A";
    if($marks >= 65) return "A-";
    if($marks >= 60) return "B+";
    if($marks >= 55) return "B";
    if($marks >= 45) return "B-";
    if($marks >= 35) return "C+";
    if($marks >= 30) return "C";
    if($marks >= 25) return "C-";
    if($marks >= 20) return "D+";
    if($marks >= 15) return "D";
    return "E";
}

// Add Student
if(isset($_POST['add_student'])){
    $name = $_POST['name'];
    $studentid = $_POST['studentid'];
    $gmail = $_POST['gmail'];
    $stmt = $conn->prepare("INSERT INTO students (name, studentid, gmail) VALUES (?, ?, ?)");
    $stmt->bind_param("sss",$name,$studentid,$gmail);
    $stmt->execute();
    $stmt->close();
}

// Edit Student
if(isset($_POST['edit_student'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $studentid = $_POST['studentid'];
    $gmail = $_POST['gmail'];
    $stmt = $conn->prepare("UPDATE students SET name=?, studentid=?, gmail=? WHERE id=?");
    $stmt->bind_param("sssi",$name,$studentid,$gmail,$id);
    $stmt->execute();
    $stmt->close();
}

// Delete Student
if(isset($_GET['delete_student'])){
    $id = $_GET['delete_student'];
    $stmt = $conn->prepare("DELETE FROM students WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $stmt->close();
}

// Add Result
if(isset($_POST['add_result'])){
    $studentid = $_POST['studentid'];
    $subjectcode = $_POST['subjectcode'];
    $subject = $_POST['subject'];
    $marks = (int)$_POST['marks'];
    $year = (int)$_POST['year'];
    $semester = $_POST['semester'];
    $grade = calculate_grade($marks);
    $stmt = $conn->prepare("INSERT INTO marks (studentid, subjectcode, subject, marks, grade, year, semester) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssisiss",$studentid,$subjectcode,$subject,$marks,$grade,$year,$semester);
    $stmt->execute();
    $stmt->close();
}

// Edit Result
if(isset($_POST['edit_result'])){
    $id = $_POST['id'];
    $marks = (int)$_POST['marks'];
    $grade = calculate_grade($marks);
    $stmt = $conn->prepare("UPDATE marks SET subjectcode=?, subject=?, marks=?, grade=?, year=?, semester=? WHERE id=?");
    $stmt->bind_param("ssisisi", $_POST['subjectcode'], $_POST['subject'], $marks, $grade, $_POST['year'], $_POST['semester'], $id);
    $stmt->execute();
    $stmt->close();
}

// Delete Result
if(isset($_GET['delete_result'])){
    $id = $_GET['delete_result'];
    $stmt = $conn->prepare("DELETE FROM marks WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $stmt->close();
}

// Fetch students and results
$students = $conn->query("SELECT * FROM students ORDER BY id DESC");
$results = $conn->query("SELECT * FROM marks ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Teacher Dashboard</title>
<link rel="stylesheet" href="teacher_dashboard.css">
<script>
function confirmDeleteStudent(id){
    if(confirm("Are you sure you want to delete this student?")){
        window.location.href = "teacher_dashboard.php?delete_student=" + id;
    }
}
function confirmDeleteResult(id){
    if(confirm("Are you sure you want to delete this result?")){
        window.location.href = "teacher_dashboard.php?delete_result=" + id;
    }
}
</script>
</head>
<body>

<header>
    <div class="container">
        <div class="logo">University Results - Dashboard</div>
        <nav>
            <ul>
                <li><a href="#students">Students</a></li>
                <li><a href="#results">Results</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </div>
</header>

<section id="students" class="section">
    <div class="container">
        <h2>Manage Students</h2>
        <form method="post" class="form-inline">
            <input type="text" name="name" placeholder="Student Name" required>
            <input type="text" name="studentid" placeholder="Student ID" required>
            <input type="email" name="gmail" placeholder="Gmail" required>
            <button type="submit" name="add_student">Add Student</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th><th>Name</th><th>Student ID</th><th>Gmail</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $students->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['studentid']); ?></td>
                    <td><?php echo htmlspecialchars($row['gmail']); ?></td>
                    <td>
                        <a href="edit_student.php?id=<?php echo $row['id']; ?>" class="btn">Edit</a>
                        <button onclick="confirmDeleteStudent(<?php echo $row['id']; ?>)" class="btn delete">Delete</button>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</section>

<section id="results" class="section">
    <div class="container">
        <h2>Manage Results</h2>
        <form method="post" class="form-inline">
            <input type="text" name="studentid" placeholder="Student ID" required>
            <input type="text" name="subjectcode" placeholder="Subject Code" required>
            <input type="text" name="subject" placeholder="Subject Name" required>
            <input type="number" name="marks" placeholder="Marks" min="0" max="100" required>
            <select name="year" required>
                <option value="">Select Year</option>
                <option value="1">1 Year</option>
                <option value="2">2 Year</option>
                <option value="3">3 Year</option>
                <option value="4">4 Year</option>
            </select>
            <select name="semester" required>
                <option value="">Select Semester</option>
                <option value="1 Year 1 Semester">1 Year 1 Semester</option>
                <option value="1 Year 2 Semester">1 Year 2 Semester</option>
                <option value="2 Year 1 Semester">2 Year 1 Semester</option>
                <option value="2 Year 2 Semester">2 Year 2 Semester</option>
                <option value="3 Year 1 Semester">3 Year 1 Semester</option>
                <option value="3 Year 2 Semester">3 Year 2 Semester</option>
                <option value="4 Year 1 Semester">4 Year 1 Semester</option>
                <option value="4 Year 2 Semester">4 Year 2 Semester</option>
            </select>
            <button type="submit" name="add_result">Add Result</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th><th>Student ID</th><th>Subject Code</th><th>Subject</th><th>Marks</th><th>Grade</th><th>Year</th><th>Semester</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $results->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['studentid']); ?></td>
                    <td><?php echo htmlspecialchars($row['subjectcode']); ?></td>
                    <td><?php echo htmlspecialchars($row['subject']); ?></td>
                    <td><?php echo $row['marks']; ?></td>
                    <td><?php echo $row['grade']; ?></td>
                    <td><?php echo $row['year']; ?></td>
                    <td><?php echo $row['semester']; ?></td>
                    <td>
                        <a href="edit_result.php?id=<?php echo $row['id']; ?>" class="btn">Edit</a>
                        <button onclick="confirmDeleteResult(<?php echo $row['id']; ?>)" class="btn delete">Delete</button>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</section>

</body>
</html>
