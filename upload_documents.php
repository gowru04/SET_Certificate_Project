<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include 'includes/db_connect.php';

$rollno = $_SESSION['rollno'] ?? null;
if (!$rollno) {
    echo "Session expired. Please login again.";
    exit();
}

$allowed_ext = ['jpg', 'jpeg', 'pdf'];
$max_size = 500 * 1024; // 500 KB
$upload_folder = "uploads/";
$message = "";
$successful_upload = false; // track if at least one file uploaded

// Handle uploads
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    foreach ($_FILES['documents']['name'] as $key => $name) {
        if ($_FILES['documents']['error'][$key] === 4) {
            continue; // No file uploaded (optional)
        }

        $tmp_name = $_FILES['documents']['tmp_name'][$key];
        $size = $_FILES['documents']['size'][$key];
        $type_ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        $doc_type = $_POST['doc_type'][$key];

        // Server-side validation (redundant safety)
        if ($size > $max_size) {
            $message .= "❌ $name is too large. Max 500KB.<br>";
            continue;
        }

        if (!in_array($type_ext, $allowed_ext)) {
            $message .= "❌ $name has invalid type. Only jpg, jpeg, pdf allowed.<br>";
            continue;
        }

        $new_name = $rollno . "_" . time() . "_" . basename($name);
        $path = $upload_folder . $new_name;

        if (move_uploaded_file($tmp_name, $path)) {
            $stmt = $conn->prepare("INSERT INTO documents (rollno, user_id, doc_name, doc_path, doc_type) VALUES (?, 0, ?, ?, ?)");
            $stmt->bind_param("ssss", $rollno, $name, $path, $doc_type);
            $stmt->execute();
            $successful_upload = true;
        } else {
            $message .= "❌ Failed to upload $name.<br>";
        }
    }

    if ($successful_upload) {
        // Mark upload status
        $conn->query("UPDATE certificate_applications SET uploadstatus = 1 WHERE rollno = '$rollno'");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload Documents</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { font-family: 'Times New Roman', Times, serif; }
        table { border-collapse: collapse; width: 85%; margin: auto; }
        th, td { border: 1px solid #aaa; padding: 12px; vertical-align: middle; }
        h2 { text-align: center; }
        .center-button { text-align: center; margin-top: 25px; }
        .message-box { margin-top: 15px; color: darkgreen; text-align: center; }
        .required-marker { color: red; font-weight: bold; }
        .preview-btn { background: none; border: none; cursor: pointer; padding: 0; margin-left: 8px; }
        .preview-icon { width: 24px; height: 24px; vertical-align: middle; }
        .modal { display: none; position: fixed; z-index: 999; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.6); }
        .modal-content { background-color: #fff; margin: 60px auto; padding: 15px; border-radius: 8px; width: 80%; max-width: 800px; position: relative; }
        .close-btn { position: absolute; right: 12px; top: 8px; font-size: 24px; cursor: pointer; }
        .preview-area { max-height: 80vh; overflow: auto; }
        .file-label-group { display: flex; align-items: center; gap: 8px; }
        .disabled-overlay {
            pointer-events: none;
            opacity: 0.6;
        }
    </style>
</head>
<body>
    <h2>Upload Documents</h2>

    <form method="POST" action="" enctype="multipart/form-data" id="docForm" <?php if ($successful_upload) echo 'class="disabled-overlay"';?>>
        <table>
            <tr><th>Document Type</th><th>Upload File</th></tr>

            <?php
            $doc_labels = [
                "SSLC Certificate", "PG Certificate", "PG Marksheet", "B.Ed Marksheet",
                "Non-Creamy Layer Certificate", "Disability Certificate",
                "Community Certificate", "Equivalency Certificate"
            ];
            $mandatory = ["SSLC Certificate", "PG Certificate", "PG Marksheet", "B.Ed Marksheet"];

            foreach ($doc_labels as $index => $doc) {
                $is_required = in_array($doc, $mandatory) ? "required" : "";
                $label = in_array($doc, $mandatory)
                    ? "$doc <span class='required-marker'>*</span>"
                    : $doc;

                $input_id = "doc_input_" . $index;

                echo "<tr>
                        <td>$label<input type='hidden' name='doc_type[]' value='$doc'></td>
                        <td class='file-label-group'>
                            <input type='file' name='documents[]' id='$input_id' accept='.jpg,.jpeg,.pdf' $is_required data-doc-type='$doc' " . ($successful_upload ? "disabled" : "") . ">
                            <button type='button' class='preview-btn' aria-label='Preview selected file' data-input='$input_id' " . ($successful_upload ? "disabled" : "") . ">
                                <img src='assets/view-icon.png' alt='' class='preview-icon' />
                            </button>
                        </td>
                      </tr>";
            }
            ?>
        </table>

        <div class="center-button">
            <button type="submit" <?php if ($successful_upload) echo 'disabled'; ?>>Upload Documents</button>
        </div>
    </form>

    <div class="message-box"><?php echo $message; ?></div>

    <!-- Uploaded documents summary and payment gating -->
    <?php
    // Check if all mandatory documents are uploaded for this rollno
    $required_types = ['SSLC Certificate', 'PG Certificate', 'PG Marksheet', 'B.Ed Marksheet'];
    $placeholders = "'" . implode("','", $required_types) . "'";
    $sql = "SELECT DISTINCT doc_type FROM documents WHERE rollno = ? AND doc_type IN ($placeholders)";
    $stmt2 = $conn->prepare($sql);
    $stmt2->bind_param("s", $rollno);
    $stmt2->execute();
    $res2 = $stmt2->get_result();

    $found = [];
    while ($r = $res2->fetch_assoc()) {
        $found[] = $r['doc_type'];
    }

    $missing = array_diff($required_types, $found);
    $all_uploaded = empty($missing);
    ?>

    <div style="width:85%; margin: 20px auto;">
        <?php if ($all_uploaded): ?>
            <p style="color:green; font-weight:bold;" >✅ All mandatory documents uploaded. You can proceed to payment.</p>
            <div class="center-button">
                <a href="payment.php"><button>Proceed to Payment</button></a>
            </div>
        <?php else: ?>
            <p style="color:crimson; font-weight:bold;">
                ⚠️ Missing mandatory document(s): <?php echo implode(', ', $missing); ?>.
                Please upload them to enable payment.
            </p>
        <?php endif; ?>
    </div>

    <!-- Preview Modal -->
    <div id="previewModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" id="closeModal">&times;</span>
            <div class="preview-area" id="previewArea"></div>
        </div>
    </div>

    <script>
        const allowedTypes = ['jpg', 'jpeg', 'pdf'];
        const maxSize = 500 * 1024; // 500KB
        const modal = document.getElementById('previewModal');
        const previewArea = document.getElementById('previewArea');
        const closeModal = document.getElementById('closeModal');

        document.querySelectorAll('input[type="file"]').forEach(input => {
            input.addEventListener('change', (e) => {
                const file = input.files[0];
                if (!file) return;

                // Validate size
                if (file.size > maxSize) {
                    alert('❌ ' + file.name + ' is too large. Max 500KB.');
                    input.value = ""; // clear
                    return;
                }

                // Validate extension
                const ext = file.name.split('.').pop().toLowerCase();
                if (!allowedTypes.includes(ext)) {
                    alert('❌ ' + file.name + ' has invalid format. Only jpg, jpeg, pdf allowed.');
                    input.value = "";
                    return;
                }
            });
        });

        document.querySelectorAll('.preview-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const inputId = btn.getAttribute('data-input');
                const fileInput = document.getElementById(inputId);
                const file = fileInput.files[0];

                if (!file) {
                    alert('Please choose a file first to preview.');
                    return;
                }

                const ext = file.name.split('.').pop().toLowerCase();
                if (!allowedTypes.includes(ext)) {
                    alert('Preview not supported for this file type.');
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    previewArea.innerHTML = '';

                    if (ext === 'pdf') {
                        const embed = document.createElement('embed');
                        embed.src = e.target.result;
                        embed.type = 'application/pdf';
                        embed.style.width = '100%';
                        embed.style.height = '80vh';
                        previewArea.appendChild(embed);
                    } else {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.style.maxWidth = '100%';
                        img.style.maxHeight = '80vh';
                        previewArea.appendChild(img);
                    }

                    modal.style.display = 'block';
                };

                reader.readAsDataURL(file);
            });
        });

        closeModal.addEventListener('click', () => {
            modal.style.display = 'none';
        });

        window.addEventListener('click', (e) => {
            if (e.target === modal) modal.style.display = 'none';
        });
    </script>
</body>
</html>