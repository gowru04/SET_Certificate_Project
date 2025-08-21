<?php
include '../includes/db_connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $docId = $_POST['doc_id'];
    $fileName = $_FILES['new_doc']['name'];
    $tmpName = $_FILES['new_doc']['tmp_name'];

    $uploadDir = "../uploads/";
    $targetFile = $uploadDir . basename($fileName);

    if (move_uploaded_file($tmpName, $targetFile)) {
        $sql = "UPDATE documents SET doc_path=?, returned=0 WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $targetFile, $docId);
        $stmt->execute();

        $_SESSION['message'] = "Document reuploaded successfully!";
    } else {
        $_SESSION['message'] = "Error uploading document!";
    }
    header("Location: applicant_dashboard.php");
    exit();
}
?>