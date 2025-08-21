<?php
session_start();
include '../includes/db_connect.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$role = $_SESSION['role'];
$username = $_SESSION['admin_username'];

$app_id = $_GET['app_id'] ?? null;
if (!$app_id) {
    echo "No application selected.";
    exit();
}

// Fetch application details
$stmt = $conn->prepare("SELECT * FROM certificate_applications WHERE id = ?");
$stmt->bind_param("i", $app_id);
$stmt->execute();
$app_result = $stmt->get_result();
if ($app_result->num_rows === 0) {
    echo "Application not found.";
    exit();
}
$app = $app_result->fetch_assoc();
$rollno = $app['rollno'];

// Handle verification actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    $status_update = "";

    if ($role === 'verifier1') {
        if ($action === 'approve') {
            $status_update = "step1_verified";
        } elseif ($action === 'reject') {
            $status_update = "rejected";
        }
    } elseif ($role === 'verifier2') {
        if ($action === 'approve') {
            $status_update = "step2_verified";
        } elseif ($action === 'reject') {
            $status_update = "rejected";
        }
    } elseif ($role === 'superadmin') {
        if ($action === 'approve') {
            $status_update = "approved";
        } elseif ($action === 'reject') {
            $status_update = "rejected";
        } elseif ($action === 'return') {
            $status_update = "returned";
        }
    }

    if ($status_update) {
        $update = $conn->prepare("UPDATE certificate_applications SET status = ?, verified_by = ?, verified_on = NOW() WHERE id = ?");
        $update->bind_param("ssi", $status_update, $username, $app_id);
        $update->execute();
        header("Location: dashboard.php");
        exit();
    }
}

// Fetch uploaded documents
$docs_stmt = $conn->prepare("SELECT * FROM documents WHERE rollno = ?");
$docs_stmt->bind_param("s", $rollno);
$docs_stmt->execute();
$docs_result = $docs_stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Verify Application - <?php echo htmlspecialchars($rollno); ?></title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        body { font-family: Arial, sans-serif; background:#f5f7fa; padding:20px; }
        .card { background:#fff; padding:20px; border-radius:8px; box-shadow:0 6px 16px rgba(0,0,0,0.05); max-width:900px; margin:auto; }
        table { width:100%; border-collapse:collapse; margin-top:15px; }
        th, td { border:1px solid #ccc; padding:10px; }
        .btn { padding:8px 16px; border:none; border-radius:4px; cursor:pointer; margin-right:8px; }
        .approve { background:#28a745; color:#fff; }
        .reject { background:#dc3545; color:#fff; }
        .return { background:#ffc107; color:#000; }
    </style>
</head>
<body>
<div class="card">
    <h2>Application Verification</h2>
    <p><strong>Applicant Name:</strong> <?php echo htmlspecialchars($app['name']); ?></p>
    <p><strong>Roll Number:</strong> <?php echo htmlspecialchars($app['rollno']); ?></p>
    <p><strong>Mobile:</strong> <?php echo htmlspecialchars($app['mobile']); ?></p>
    <p><strong>Pass Category:</strong> <?php echo htmlspecialchars($app['passcategory']); ?></p>
    <p><strong>Payment Status:</strong> <?php echo htmlspecialchars($app['payment_status']); ?></p>
    <p><strong>Current Status:</strong> <?php echo htmlspecialchars($app['status']); ?></p>

    <h3>Uploaded Documents</h3>
    <table>
        <tr><th>Type</th><th>File</th></tr>
        <?php while ($doc = $docs_result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($doc['doc_type']); ?></td>
                <td><a href="../<?php echo htmlspecialchars($doc['doc_path']); ?>" target="_blank">View</a></td>
            </tr>
        <?php endwhile; ?>
    </table>

    <form method="POST" action="">
        <?php if ($role === 'verifier1'): ?>
            <button name="action" value="approve" class="btn approve">Approve Step 1</button>
            <button name="action" value="reject" class="btn reject">Reject</button>
        <?php elseif ($role === 'verifier2'): ?>
            <button name="action" value="approve" class="btn approve">Approve Step 2</button>
            <button name="action" value="reject" class="btn reject">Reject</button>
        <?php elseif ($role === 'superadmin'): ?>
            <button name="action" value="approve" class="btn approve">Final Approve</button>
            <button name="action" value="reject" class="btn reject">Reject</button>
            <button name="action" value="return" class="btn return">Return to Verifier</button>
        <?php endif; ?>
    </form>
</div>
</body>
</html>