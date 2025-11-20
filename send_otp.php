<?php
include 'db_connect.php';

if(isset($_POST['send_otp'])){
    $gmail = $_POST['gmail'];
    
    $stmt = $conn->prepare("SELECT * FROM teachers WHERE gmail=?");
    $stmt->bind_param("s", $gmail);
    $stmt->execute();
    $result = $stmt->get_result();
    $teacher = $result->fetch_assoc();
    $stmt->close();

    if($teacher){
        $otp = rand(100000,999999);
        $_SESSION['otp'] = $otp;
        $_SESSION['otp_gmail'] = $gmail;

        // For simplicity, we'll just display OTP (replace with mail() in real deployment)
        echo "<p>OTP sent to $gmail: <strong>$otp</strong></p>";
        echo "<a href='reset_password.php'>Go to Reset Password</a>";
    } else {
        echo "<p class='error'>Gmail not found!</p>";
        echo "<a href='forgot_password.php'>Try Again</a>";
    }
}
?>
