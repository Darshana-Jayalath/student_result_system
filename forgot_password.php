<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Forgot Password</title>
<link rel="stylesheet" href="teacher_dashboard.css">
</head>
<body>
<div class="container login-container">
    <h2>Forgot Password</h2>
    <form method="post" action="send_otp.php">
        <input type="email" name="gmail" placeholder="Enter your Gmail" required>
        <button type="submit" name="send_otp">Send OTP</button>
    </form>
    <a href="teacher_login.html">Back to Login</a>
</div>
</body>
</html>
