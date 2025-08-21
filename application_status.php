<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_SESSION['rollno'])) {
    header("Location: login.php");
    exit();
}

$rollno = $_SESSION['rollno'];

// Fetch latest application status
$stmt = $conn->prepare("SELECT status, remarks FROM certificate_applications WHERE rollno = ? ORDER BY submitted_at DESC LIMIT 1");
$stmt->bind_param("s", $rollno);
$stmt->execute();
$res = $stmt->get_result();

$status_message = "";
$remarks_text = "";
if ($res->num_rows > 0) {
    $row = $res->fetch_assoc();
    $status = strtolower($row['status']);
    $remarks_text = trim($row['remarks']);

    switch ($status) {
        case 'approved':
            $status_message = "✅ Your certificate is approved and will be dispatched.";
            break;
        case 'pending':
        case 'submitted for verification':
        case 'step1_verified':
        case 'step2_verified':
            $status_message = "⏳ Your application is under verification.";
            break;
        case 'rejected':
            $status_message = "❌ Your application was rejected.";
            break;
        case 'returned':
            $status_message = "🔄 Your application was returned for corrections.";
            break;
        default:
            $status_message = "ℹ️ No application found or status unknown.";
    }
} else {
    $status_message = "ℹ️ You have not applied for the certificate yet.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Application Status</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { font-family: Arial, sans-serif; background: #f0f4f8; padding: 40px; }
        .status-box {
            max-width: 700px;
            margin: auto;
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        }
        h2 { text-align: center; color: #004080; }
        .status-message { font-size: 18px; margin-top: 20px; padding: 15px; border-radius: 5px; }
        .remarks { margin-top: 15px; padding: 10px; background: #f8f9fa; border-left: 4px solid #ccc; }
    </style>
</head>
<body>
    <div class="status-box">
        <h2>Application Status</h2>
        <div class="status-message">
            <?php echo $status_message; ?>
        </div>

        <?php if (!empty($remarks_text)): ?>
            <div class="remarks">
                <strong>Remarks:</strong><br>
                <?php echo nl2br(htmlspecialchars($remarks_text)); ?>
            </div>
        <?php endif; ?>

        <div style="text-align:center; margin-top:20px;">
            <a href="result_status.php"><button>⬅ Back to Dashboard</button></a>
        </div>
    </div>
</body>
</html>