<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_SESSION['rollno'])) {
    header("Location: login.php");
    exit();
}

$rollno = $_SESSION['rollno'];
$name = $_SESSION['name'];
$p1_mark = $_SESSION['p1_mark'];
$p2_mark = $_SESSION['p2_mark'];
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $mobile = $_POST['mobile'];
    $course = $_POST['course'];
    $year = $_POST['year'];
    $university = $_POST['university'];
    $passcategory = $_POST['passcategory'];

    // Insert into certificate_applications table
    $stmt = $conn->prepare("INSERT INTO certificate_applications (rollno, name, course, year, university, payment_status, status) VALUES (?, ?, ?, ?, ?, 'Unpaid', 'Pending')");
    $stmt->bind_param("sssss", $rollno, $name, $course, $year, $university);
    
    if ($stmt->execute()) {
        $success = "✅ Application submitted successfully. Proceed to upload documents.";
        header("Location: upload_documents.php");
        exit();
    } else {
        $success = "❌ Failed to submit application. Try again.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Apply for Certificate</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h2><center>SET Certificate Application Form </center></h2>

    <form method="POST" action="">
        <label>Roll Number:</label><br>
        <input type="text" name="rollno" value="<?php echo $rollno; ?>" readonly><br><br>

        <label>Name :</label><br>
        <input type="text" name="name" value="<?php echo $name; ?>" readonly><br><br>

        <label>Paper 1 Mark :</label><br>
        <input type="text" name="p1_mark" value="<?php echo $p1_mark; ?>" readonly><br><br>

        <label>Paper 2 Mark :</label><br>
        <input type="text" name="p2_mark" value="<?php echo $p2_mark; ?>" readonly><br><br>

        <label>Mobile Number:</label><br>
        <input type="text" name="mobile" required><br><br>

        <label>Pass Category :</label><br>
        <select name="passcategory" required>
            <option value="">--Select--</option>
            <option value="GN">GN</option>
            <option value="BN">BN</option>
        </select><br><br>

        <div class="center-button">
        <button type="submit">Submit Application</button>
        </div><br>
        
    </form>

    <p><?php echo $success; ?></p>
</body>
</html>