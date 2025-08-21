<?php
session_start();
include 'includes/db_connect.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $rollno = strtoupper(trim($_POST['rollno']));

    // Format Month-Year input
    $input = strtolower(trim($_POST['monthyear']));
    $input = str_replace(' ', '', $input);

    $months = [
        'january' => 'JAN', 'february' => 'FEB', 'march' => 'MAR',
        'april' => 'APR', 'may' => 'MAY', 'june' => 'JUN',
        'july' => 'JUL', 'august' => 'AUG', 'september' => 'SEP',
        'october' => 'OCT', 'november' => 'NOV', 'december' => 'DEC'
    ];

    $monthyear = strtoupper($input);
    foreach ($months as $full => $short) {
        if (strpos($input, $full) === 0) {
            $year = preg_replace('/[^0-9]/', '', $input);
            $monthyear = $short . $year;
            break;
        }
    }

    if (empty($rollno) || empty($monthyear)) {
        $error = "❌ All fields are required.";
    } else {
        $sql = "SELECT * FROM setpasslist WHERE rollno = ? AND exam = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $rollno, $monthyear);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();

            $passcategory = strtoupper($row['passcategory']); // GN or BN
            $p1 = $row['p1_mark'];
            $p2 = $row['p2_mark'];

            // Calculate percentages
            $p1_percent = ($p1 / 120) * 100;
            $p2_percent = ($p2 / 120) * 100;
            $overall_percent = (($p1 + $p2) / 240) * 100;

            $is_pass = false;

            if ($passcategory === 'GN') {
                if ($p1_percent >= 40 && $p2_percent >= 40 && $overall_percent >= 48) {
                    $is_pass = true;
                }
            } elseif ($passcategory === 'BN') {
                if ($p1_percent >= 35 && $p2_percent >= 35 && $overall_percent >= 45) {
                    $is_pass = true;
                }
            }

            // Save session data
            $_SESSION['rollno'] = $row['rollno'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['p1_mark'] = $p1;
            $_SESSION['p2_mark'] = $p2;
            $_SESSION['passcategory'] = $passcategory;

            if ($is_pass) {
                $_SESSION['result_status'] = "Pass";
            } else {
                $_SESSION['result_status'] = "Fail";
            }

            header("Location: result_status.php");
            exit();
        } else {
            $error = "❌ No result found for the given Roll Number";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Candidate Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h2>SET Certificate Application - Candidate Login</h2>

    <form method="POST" action="">
        <label>Roll Number:</label><br>
        <input type="text" name="rollno" required><br><br>

        <label>Month & Year of Exam:</label><br>
        <input type="text" name="monthyear" placeholder="e.g. MAR2020" required><br>

        <div class="center-button">
            <button type="submit">Check Result</button>
        </div>
    </form>

    <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
</body>
</html>