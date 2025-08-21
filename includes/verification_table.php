<?php
// session_start();  ❌ Removed to avoid warning

include '../includes/db_connect.php';

// Fetch applications
$sql = "SELECT * FROM certificate_applications";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Verifier Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            background: #f8f9fa;
        }
        table {
            width: 95%;
            margin: 20px auto;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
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
        textarea {
            resize: none;
            width: 90%;
            font-family: 'Times New Roman', serif;
            font-size: 14px;
        }
        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 5px;
        }
        .btn-approve {
            background: #28a745;
            color: white;
            border: none;
            padding: 6px 14px;
            border-radius: 4px;
            cursor: pointer;
        }
        .btn-reject {
            background: #dc3545;
            color: white;
            border: none;
            padding: 6px 14px;
            border-radius: 4px;
            cursor: pointer;
        }
        .btn-view {
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
        }
        .btn-view:hover {
            text-decoration: underline;
        }
        i {
            color: #888;
        }
    </style>
</head>
<body>
    <h2 style="text-align:center; margin:20px;">Verifier Dashboard</h2>

    <table>
        <tr>
            <th>Roll No</th>
            <th>Name</th>
            <th>Uploaded Documents</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>

        <?php
        if ($result->num_rows > 0) {
            while ($app = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($app['rollno']) . "</td>";
                echo "<td>" . htmlspecialchars($app['name']) . "</td>";

                // Fetch all uploaded documents for this applicant
                $docsSql = "SELECT * FROM documents WHERE rollno = ?";
                $stmt = $conn->prepare($docsSql);
                $stmt->bind_param("s", $app['rollno']);
                $stmt->execute();
                $docsResult = $stmt->get_result();

                echo "<td style='text-align:left;'>";
                if ($docsResult->num_rows > 0) {
                    while ($doc = $docsResult->fetch_assoc()) {
                        $docType = $doc['doc_type'] ?? 'Unknown Document';
                        $docPath = $doc['doc_path'] ?? '';

                        echo "<div style='margin-bottom:6px; text-align:center; display:flex; justify-content:center; gap:10px; align-items:center;'>
                                 <strong>" . htmlspecialchars($docType) . "</strong> 
                                <a href='" . htmlspecialchars($docPath) . "' target='_blank' class='btn-view'>View</a>
                            </div>";
                    }
                } else {
                    echo "<i>No documents uploaded</i>";
                }
                echo "</td>";

                // Status
                echo "<td>" . htmlspecialchars($app['verifier1_status']) . "</td>";

                // Actions
                echo "<td>
                        <form method='POST' action='process_verification.php' style='display:flex; flex-direction:column; align-items:center; gap:8px;'>
                            <textarea name='remarks' placeholder='Remarks (optional)' rows='2'></textarea>
                            <input type='hidden' name='rollno' value='" . htmlspecialchars($app['rollno']) . "'>
                            <input type='hidden' name='action_by' value='verifier1'>
                            <div class='action-buttons'>
                                <button type='submit' name='action' value='approve' class='btn-approve'>Approve</button>
                                <button type='submit' name='action' value='reject' class='btn-reject'>Reject</button>
                            </div>
                        </form>
                      </td>";

                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'><i>No applications found</i></td></tr>";
        }
        ?>
    </table>
</body>
</html>