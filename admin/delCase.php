<?php
include 'connections/conn.php';
session_start();

// Restrict access if not logged in
if (!isset($_SESSION['MM_Username'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $caseID = $_GET['id'];

    // Fetch case data to delete files
    $query = "SELECT casePics, caseDocuments FROM cases WHERE caseID = $caseID";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);

    if ($row) {
        // Delete case image
        if (!empty($row['casePics'])) {
            $imagePath = "uploads/pics/" . $row['casePics'];
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        // Delete case document
        if (!empty($row['caseDocuments'])) {
            $docPath = "uploads/docs/" . $row['caseDocuments'];
            if (file_exists($docPath)) {
                unlink($docPath);
            }
        }

        // Delete record from database
        $deleteQuery = "DELETE FROM cases WHERE caseID = $caseID";
        mysqli_query($conn, $deleteQuery);
    }
}

// Redirect after deletion
header("Location: allCase.php");
exit;
