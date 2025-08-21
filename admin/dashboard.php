<?php
session_start();
include '../includes/db_connect.php';
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
$role = $_SESSION['role'];
$username = $_SESSION['admin_username'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - SET Certificate</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        body { font-family: Arial, sans-serif; background:#f5f7fa; padding:30px; }
        .header { display:flex; justify-content:space-between; align-items:center; }
        .card { background:#fff; padding:20px; border-radius:8px; box-shadow:0 6px 16px rgba(0,0,0,0.04); margin-top:20px; }
        .role { font-weight:bold; color:#004080; }
        .logout { text-decoration:none; background:#d9534f; color:#fff; padding:8px 12px; border-radius:5px; }
        table { width:100%; border-collapse:collapse; margin-top:15px; }
        th, td { border:1px solid #ccc; padding:10px; text-align:left; }
        .btn { padding:6px 12px; border:none; border-radius:4px; cursor:pointer; }
        .verify { background:#28a745; color:#fff; }
        .status-badge { padding:4px 8px; border-radius:4px; color:#fff; font-size:0.9em; }
        .pending { background:#ffc107; color:#000; }
        .approved { background:#28a745; }
        .rejected { background:#dc3545; }
        .returned { background:#17a2b8; }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <h2>Welcome, <?php echo htmlspecialchars($username); ?></h2>
            <div class="role">Role: <?php echo htmlspecialchars($role); ?></div>
        </div>
        <div>
            <a class="logout" href="logout.php">Logout</a>
        </div>
    </div>

    <div class="card">
        <h3>Applications for Your Action</h3>

        <?php
        // Status filter per role
        if ($role === 'verifier1') {
            $status_condition = "status IN ('Submitted for Verification','Pending')";
        } elseif ($role === 'verifier2') {
            $status_condition = "status = 'step1_verified'";
        } elseif ($role === 'superadmin') {
            $status_condition = "status = 'step2_verified'";
        } else {
            $status_condition = "1=0";
        }

        $sql = "SELECT * FROM certificate_applications WHERE $status_condition ORDER BY submitted_at DESC";
        $res = $conn->query($sql);
        if ($res && $res->num_rows > 0) {
            echo "<table>
                    <tr>
                        <th>ID</th><th>Roll No</th><th>Name</th><th>Payment</th><th>Status</th><th>Submitted On</th><th>Action</th>
                    </tr>";
            while ($row = $res->fetch_assoc()) {
                $id = $row['id'];
                $rollno = htmlspecialchars($row['rollno']);
                $name = htmlspecialchars($row['name']);
                $payment_status = htmlspecialchars($row['payment_status']);
                $status = htmlspecialchars($row['status']);
                $submitted = htmlspecialchars($row['submitted_at']);

                // Badge color
                $badge_class = "";
                if (in_array($status, ['Pending','Submitted for Verification'])) $badge_class = "pending";
                elseif ($status === 'approved') $badge_class = "approved";
                elseif ($status === 'rejected') $badge_class = "rejected";
                elseif ($status === 'returned') $badge_class = "returned";

                echo "<tr>
                        <td>{$id}</td>
                        <td>{$rollno}</td>
                        <td>{$name}</td>
                        <td>{$payment_status}</td>
                        <td><span class='status-badge {$badge_class}'>$status</span></td>
                        <td>{$submitted}</td>
                        <td><a href='verify.php?app_id={$id}'><button class='btn verify'>Verify / Review</button></a></td>
                      </tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No applications found for your stage.</p>";
        }
        ?>
    </div>
</body>
</html>