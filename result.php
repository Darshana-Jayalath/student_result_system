<?php
include 'db_connect.php'; // Use centralized DB connection

$search_id = "";
$error = "";

if(isset($_POST['search'])){
    $search_id = trim($_POST['studentid']);

    if($search_id == ""){
        $error = "Please enter a Student ID.";
    } else {
        header("Location: view_result.php?studentid=".$search_id);
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Result Search</title>
<link rel="stylesheet" href="result.css">
</head>
<body>
<header>
    <div class="container">
        <div class="logo">University Results</div>
        <nav>
            <ul>
                <li><a href="index.html">Home</a></li>
                <li><a href="result.php">Result</a></li>
            </ul>
        </nav>
    </div>
</header>

<section class="section">
    <div class="container">
        <h2>Search Student Result</h2>
        <form method="post" class="form-inline">
            <input type="text" name="studentid" placeholder="Example: 25ST201" value="<?php echo htmlspecialchars($search_id); ?>" required>
            <button type="submit" name="search">Search</button>
        </form>
        <?php if($error) echo "<p class='error'>$error</p>"; ?>
        <p class="example">Example Student IDs: 25ST201, 25ST202, 25ST203</p>
    </div>
</section>
</body>
</html>
