<?php
session_start();
if (!isset($_SESSION['rollno'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Result Status</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h2>Result Status</h2>

    <table border="1" cellpadding="10">
        <tr><td>Name:</td><td><?php echo $_SESSION['name']; ?></td></tr>
        <tr><td>Roll No:</td><td><?php echo $_SESSION['rollno']; ?></td></tr>
        <tr><td>Paper 1 Mark:</td><td><?php echo $_SESSION['p1_mark']; ?></td></tr>
        <tr><td>Paper 2 Mark:</td><td><?php echo $_SESSION['p2_mark']; ?></td></tr>
        <tr><td>Result Status:</td><td style="color:green;"><?php echo $_SESSION['result_status']; ?></td></tr>
    </table>
<br>
<?php if ($_SESSION['result_status'] == 'Pass'): ?>
        <div style="text-align:center; margin-top:20px; color:blue;">
            <p>Congratulations! You are eligible to apply for the certificate.</p><br>
        <form method="submit" action="apply_certificate.php">
            <button type="submit">Apply for Certificate</button>
        </form>
    </div>
<?php endif; ?>
</body>
</html>