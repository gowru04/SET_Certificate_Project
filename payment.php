<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include 'includes/db_connect.php';

$rollno = $_SESSION['rollno'] ?? null;
$name = $_SESSION['name'] ?? null;
if (!$rollno) {
    echo "Session expired. Please login again.";
    exit();
}

// Check mandatory docs uploaded
$required_types = ['SSLC Certificate', 'PG Certificate', 'PG Marksheet', 'B.Ed Marksheet'];
$placeholders = "'" . implode("','", $required_types) . "'";
$sql = "SELECT DISTINCT doc_type FROM documents WHERE rollno = ? AND doc_type IN ($placeholders)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $rollno);
$stmt->execute();
$res = $stmt->get_result();
$found = [];
while ($r = $res->fetch_assoc()) {
    $found[] = $r['doc_type'];
}
$missing = array_diff($required_types, $found);
if (!empty($missing)) {
    echo "<p style='color:red; font-weight:bold; text-align:center;'>
            ⚠️ Cannot proceed. Missing mandatory document(s): " . implode(', ', $missing) . ".
          </p>";
    echo "<p style='text-align:center;'><a href='upload_documents.php'><button>Go back to Upload</button></a></p>";
    exit();
}

$fee = 200;
$payment_error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $payment_method = $_POST['payment_method'] ?? '';
    $mobile = $_POST['mobile'] ?? '';
    if (empty($payment_method) || empty($mobile)) {
        $payment_error = "All fields are required.";
    } else {
        $transaction_no = strtoupper(uniqid('TXN'));
        $receipt_no = strtoupper(uniqid('RCPT'));
        $bank_ref = strtoupper(uniqid('BR'));
        $datetime = date("Y-m-d H:i:s");

        $update = $conn->prepare("UPDATE certificate_applications SET payment_status = 'Paid', status = 'Submitted for Verification' WHERE rollno = ?");
        $update->bind_param("s", $rollno);
        $update->execute();

        $_SESSION['payment_info'] = [
            'name' => $name,
            'mobile' => $mobile,
            'transaction_no' => $transaction_no,
            'transaction_datetime' => $datetime,
            'bank_ref' => $bank_ref,
            'receipt_no' => $receipt_no,
            'amount' => $fee,
            'status' => 'Paid',
            'method' => $payment_method
        ];

        header("Location: receipt.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment - SET Certificate</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background: #f8f9fb; }
        .container { max-width: 600px; margin: auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h2 { text-align: center; color: #1a3e7a; }
        .field { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input[type="text"], select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; }
        .fee-box { background: #eef6ff; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .btn { background: #004080; color: white; padding: 12px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        .btn:hover { background: #003060; }
        .error { color: crimson; font-weight: bold; margin-bottom: 15px; }
        .small { font-size: 0.9em; color: #555; }
        #method-icon { display: block; margin: 20px auto 0; max-height: 80px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Payment Page</h2>

        <div class="fee-box">
            <p><strong>Applicant: </strong> <?php echo htmlspecialchars($name); ?></p>
            <p><strong>Roll Number: </strong> <?php echo htmlspecialchars($rollno); ?></p>
            <p><strong>Fee to Pay: </strong> Rs.<?php echo number_format($fee); ?></p>
        </div>

        <?php if ($payment_error): ?>
            <div class="error"><?php echo $payment_error; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="field">
                <label for="mobile">Mobile Number (for receipt):</label>
                <input type="text" name="mobile" id="mobile" required placeholder="e.g.0000000000" pattern="\d{10}" title="Enter a valid 10-digit mobile number">
            </div>

            <div class="field">
                <label for="payment_method">Payment Method:</label>
                <select name="payment_method" id="payment_method" required onchange="updateIcon(this.value)">
                    <option value="">--Select--</option>
                    <option value="UPI">UPI</option>
                    <option value="Card">Card</option>
                    <option value="Netbanking">Netbanking</option>
                </select>
            </div>

            <img id="method-icon" src="" alt="Payment Method" style="display:none;" />

            <p class="small">This is a mock payment gateway. On submission, payment will be considered successful for demonstration.</p><br>

            <div style="text-align:center;">
                <button type="submit" class="btn">Pay Rs.<?php echo number_format($fee); ?></button>
            </div>
        </form>
    </div>

    <script>
        function updateIcon(method) {
            const icon = document.getElementById("method-icon");
            if (method === "UPI") {
                icon.src = "assets/upi.jpg";
                icon.style.display = "block";
            } else if (method === "Card") {
                icon.src = "assets/card.png";
                icon.style.display = "block";
            } else if (method === "Netbanking") {
                icon.src = "assets/net.jpg";
                icon.style.display = "block";
            } else {
                icon.style.display = "none";
            }
        }
    </script>
</body>
</html>