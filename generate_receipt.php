<?php
require 'vendor/autoload.php';
use Dompdf\Dompdf;
session_start();

if (!isset($_SESSION['payment_info'])) {
    echo "❌ No payment data found. Please go back.";
    exit();
}

$data = $_SESSION['payment_info'];

// HTML content for receipt
$html = '
<style>
    body { font-family: Arial, sans-serif; color: #333; }
    h2 { text-align: center; color: darkgreen; }
    table { width: 80%; margin: auto; border-collapse: collapse; }
    td { padding: 10px; border: 1px solid #ccc; }
    .thankyou { text-align: center; font-style: italic; font-weight: bold; margin-top: 30px; color: darkblue; }
</style>

<h2>Transaction Successful</h2>
<table>
    <tr><td><strong>Name:</strong></td><td>' . $data['name'] . '</td></tr>
    <tr><td><strong>Mobile No:</strong></td><td>' . $data['mobile'] . '</td></tr>
    <tr><td><strong>Transaction No:</strong></td><td>' . $data['transaction_no'] . '</td></tr>
    <tr><td><strong>Date & Time:</strong></td><td>' . $data['transaction_datetime'] . '</td></tr>
    <tr><td><strong>Bank Reference No:</strong></td><td>' . $data['bank_ref'] . '</td></tr>
    <tr><td><strong>Receipt No:</strong></td><td>' . $data['receipt_no'] . '</td></tr>
    <tr><td><strong>Amount:</strong></td><td>Rs.' . $data['amount'] . '</td></tr>
    <tr><td><strong>Status:</strong></td><td>' . $data['status'] . '</td></tr>
</table>

<p class="thankyou">Thank you for your payment!</p>
';

// Generate PDF
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Output as download
$dompdf->stream("Payment_Receipt_" . $data['receipt_no'] . ".pdf", ["Attachment" => true]);
?>