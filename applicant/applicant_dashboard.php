<?php
session_start();
include '../includes/db_connect.php';

// Ensure applicant is logged in
if (!isset($_SESSION['rollno'])) {
    header("Location: applicant_login.php");
    exit();
}

$rollno = $_SESSION['rollno'];

// Fetch applicant details
$sql = "SELECT * FROM certificate_applications WHERE rollno = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $rollno);
$stmt->execute();
$result = $stmt->get_result();
$applicant = $result->fetch_assoc();

// Fetch documents
$docsSql = "SELECT * FROM documents WHERE rollno = ?";
$stmtDocs = $conn->prepare($docsSql);
$stmtDocs->bind_param("s", $rollno);
$stmtDocs->execute();
$docsResult = $stmtDocs->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Applicant Dashboard</title>
    <style>
        body {
            font-family: 'Times New Roman', serif;
            background: #f5f5f5;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 80%;
            margin: 40px auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 12px rgba(0,0,0,0.15);
        }
        h2 {
            text-align: center;
            color: #003366;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 25px 0;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
            font-size: 15px;
        }
        th {
            background: #003366;
            color: white;
            text-transform: uppercase;
        }
        .status-approved { color: green; font-weight: bold; }
        .status-rejected { color: red; font-weight: bold; }
        .status-returned { color: #ff9900; font-weight: bold; }
        .remarks { font-style: italic; color: #555; font-size: 14px; }
        .btn-reupload {
            background: #ff9900;
            color: white;
            padding: 8px 16px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
        }
        .btn-reupload:hover {
            background: #cc7a00;
        }
        .logout {
            display: block;
            text-align: right;
            margin-bottom: 10px;
        }
        .logout a {
            color: #003366;
            font-weight: bold;
            text-decoration: none;
        }
        .logout a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="logout"><a href="logout.php">Logout</a></div>
    <h2>Applicant Dashboard</h2>

    <table>
        <tr>
            <th>Roll No</th>
            <th>Name</th>
            <th>Verifier1 Status</th>
            <th>Verifier2 Status</th>
            <th>Super Admin Status</th>
        </tr>
        <tr>
            <td><?= htmlspecialchars($applicant['rollno']) ?></td>
            <td><?= htmlspecialchars($applicant['name']) ?></td>
            <td>
                <span class="status-<?= strtolower($applicant['verifier1_status']) ?>">
                    <?= htmlspecialchars($applicant['verifier1_status']) ?>
                </span><br>
                <div class="remarks"><?= htmlspecialchars($applicant['verifier1_remarks'] ?? '') ?></div>
            </td>
            <td>
                <span class="status-<?= strtolower($applicant['verifier2_status']) ?>">
                    <?= htmlspecialchars($applicant['verifier2_status']) ?>
                </span><br>
                <div class="remarks"><?= htmlspecialchars($applicant['verifier2_remarks'] ?? '') ?></div>
            </td>
            <td>
                <span class="status-<?= strtolower($applicant['superadmin_status']) ?>">
                    <?= htmlspecialchars($applicant['superadmin_status']) ?>
                </span><br>
                <div class="remarks"><?= htmlspecialchars($applicant['superadmin_remarks'] ?? '') ?></div>
            </td>
        </tr>
    </table>

    <h3 style="text-align:center; margin-top:30px;">Uploaded Documents</h3>
    <table>
        <tr>
            <th>Document Type</th>
            <th>View</th>
            <th>Status</th>
            <th>Remarks</th>
            <th>Action</th>
        </tr>
        <?php
        if ($docsResult->num_rows > 0) {
            while ($doc = $docsResult->fetch_assoc()) {
                $docType = $doc['doc_type'];
                $docPath = $doc['doc_path'];
                $docStatus = $doc['doc_status'] ?? 'Pending';
                $docRemarks = $doc['return_remarks'] ?? '';

                echo "<tr>";
                echo "<td>" . htmlspecialchars($docType) . "</td>";
                echo "<td><a href='" . htmlspecialchars($docPath) . "' target='_blank'>View</a></td>";
                
                // Status with color
                echo "<td class='status-" . strtolower($docStatus) . "'>" . htmlspecialchars($docStatus) . "</td>";
                echo "<td class='remarks'>" . htmlspecialchars($docRemarks) . "</td>";

                // If returned → allow re-upload
                if (strtolower($docStatus) === 'returned') {
                    echo "<td><a href='reupload_doc.php?doc_id=" . $doc['id'] . "' class='btn-reupload'>Re-upload</a></td>";
                } else {
                    echo "<td>—</td>";
                }

                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'><i>No documents uploaded</i></td></tr>";
        }
        ?>
    </table>
</div>
</body>
</html>