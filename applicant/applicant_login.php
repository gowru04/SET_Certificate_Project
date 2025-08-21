<?php
session_start();
include '../includes/db_connect.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rollno = trim($_POST['rollno']);
    $dob = trim($_POST['dob']); // assuming applicant logs in with Roll No + DOB

    $sql = "SELECT * FROM certificate_applications WHERE rollno = ? AND dob = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $rollno, $dob);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $_SESSION['applicant_rollno'] = $rollno;
        header("Location: applicant_dashboard.php");
        exit();
    } else {
        $error = "Invalid Roll Number or Date of Birth!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Applicant Login</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-box {
            background: #fff;
            padding: 40px;
            width: 350px;
            border-radius: 10px;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
            text-align: center;
        }
        .login-box h2 {
            margin-bottom: 25px;
            color: #003366;
        }
        .input-field {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
        }
        .btn-login {
            width: 100%;
            padding: 12px;
            background: #003366;
            border: none;
            color: #fff;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
        }
        .btn-login:hover {
            background: #0055aa;
        }
        .error {
            color: red;
            margin-top: 10px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Applicant Login</h2>
        <form method="POST">
            <input type="text" name="rollno" class="input-field" placeholder="Enter Roll Number" required>
            <input type="date" name="dob" class="input-field" required>
            <button type="submit" class="btn-login">Login</button>
        </form>
        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
    </div>
</body>
</html>