<?php
include '../includes/db_connect.php';

// Fetch applications
$sql = "SELECT * FROM certificate_applications";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Super Admin Dashboard</title>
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
            background: #660000;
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
        .btn-return {
            background: #ff9900;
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
        .doc-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 5px;
        }
        .doc-item label {
            font-size: 13px;
            color: #333;
            margin-left: 6px;
        }
    </style>
</head>
<body>
    <h2 style="text-align:center; margin:20px; color:#003366;">Super Admin Dashboard</h2><br>

    <table>
        <tr>
            <th>Roll No</th>
            <th>Name</th>
            <th>Uploaded Documents</th>
            <th>Verifier1 Status</th>
            <th>Verifier2 Status</th>
            <th>Super Admin Decision</th>
            <th>Super Admin Action</th>
        </tr>

        <?php
        if ($result->num_rows > 0) {
            while ($app = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($app['rollno']) . "</td>";
                echo "<td>" . htmlspecialchars($app['name']) . "</td>";

                // Fetch documents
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

                        echo "<div class='doc-item'>
                                <div>
                                    <strong>" . htmlspecialchars($docType) . "</strong> 
                                    <a href='" . htmlspecialchars($docPath) . "' target='_blank' class='btn-view'>View</a>
                                </div>
                                <div>
                                    <input type='checkbox' name='return_docs[]' value='" . htmlspecialchars($docType) . "' id='" . htmlspecialchars($docType) . "'>
                                    <label for='" . htmlspecialchars($docType) . "'>Mark for Reupload</label>
                                </div>
                              </div>";
                    }
                } else {
                    echo "<div style='text-align:center; color:#888;'><i>No documents uploaded</i></div>";
                }
                echo "</td>";

                // Verifier statuses
                echo "<td>" . htmlspecialchars($app['verifier1_status']) . "<br><i>" . htmlspecialchars($app['verifier1_remarks']) . "</i></td>";
                echo "<td>" . htmlspecialchars($app['verifier2_status']) . "<br><i>" . htmlspecialchars($app['verifier2_remarks']) . "</i></td>";

                // Super Admin actions
                echo "<td>
                        <form method='POST' action='process_superadmin.php' style='display:flex; flex-direction:column; align-items:center; gap:8px;'>
                            <textarea name='remarks' placeholder='Remarks (optional)' rows='2'></textarea>
                            <input type='hidden' name='rollno' value='" . htmlspecialchars($app['rollno']) . "'>
                            <input type='hidden' name='action_by' value='superadmin'>
                            <div class='action-buttons'>
                                <button type='submit' name='action' value='approve' class='btn-approve'>Approve</button>
                                <button type='submit' name='action' value='reject' class='btn-reject'>Reject</button>
                                <button type='submit' name='action' value='return' class='btn-return'>Return</button>
                            </div>
                        </form>
                      </td>";

                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='6'><i>No applications available</i></td></tr>";
        }
        ?>
    </table>
</body>
</html>
