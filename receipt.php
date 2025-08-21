<?php
session_start();
if (!isset($_SESSION['payment_info'])) {
    echo "❌ No payment info found.";
    exit();
}
$data = $_SESSION['payment_info'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment Receipt</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { font-family: 'Times New Roman', Times, serif; margin: 30px; background-color: #f5f5f5; }
        .receipt-box {
            background: #fff;
            padding: 30px;
            max-width: 700px;
            margin: auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        h2 { text-align: center; color: green; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        td { padding: 10px; border-bottom: 1px solid #ccc; }
        .btn { display: block; margin: 25px auto; padding: 12px 20px; background: #004080; color: white; border: none; border-radius: 6px; cursor: pointer; }
        .btn:hover { background: #003060; }
        .thankyou { text-align: center; font-style: italic; font-weight: bold; margin-top: 30px; color: darkblue; }
    </style>
</head>
<body>
    <div class="receipt-box">
        <h2>Transaction Successful</h2>
        <table>
            <tr><td><strong>Name</strong></td><td><?php echo $data['name']; ?></td></tr>
            <tr><td><strong>Mobile No</strong></td><td><?php echo $data['mobile']; ?></td></tr>
            <tr><td><strong>Transaction No</strong></td><td><?php echo $data['transaction_no']; ?></td></tr>
            <tr><td><strong>Date & Time</strong></td><td><?php echo $data['transaction_datetime']; ?></td></tr>
            <tr><td><strong>Bank Ref No</strong></td><td><?php echo $data['bank_ref']; ?></td></tr>
            <tr><td><strong>Receipt No</strong></td><td><?php echo $data['receipt_no']; ?></td></tr>
            <tr><td><strong>Amount</strong></td><td>₹<?php echo $data['amount']; ?></td></tr>
            <tr><td><strong>Status</strong></td><td><?php echo $data['status']; ?></td></tr>
        </table>

        <div class="thankyou">Thank you for your payment !</div><br>

        <form method="GET" action="generate_receipt.php">
            <button class="btn" type="submit">Download Receipt</button>
        </form>
    </div>
</body>
</html>