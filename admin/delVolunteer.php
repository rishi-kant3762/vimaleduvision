<?php
include 'connections/conn.php';
session_start();

// Restrict access if not logged in
if (!isset($_SESSION['MM_Username'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $VID = $_GET['id'];

    // Fetch case data to delete files
    $query = "SELECT volunteerPic FROM volunteer WHERE VID = $VID";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);

    if ($row) {
        // Delete case image
        if (!empty($row['volunteerPic'])) {
            $imagePath = "uploads/volunteerPics/" . $row['volunteerPic'];
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        // Delete case document
        // if (!empty($row['volunteerProfile'])) {
        //     $docPath = "uploads/profile/" . $row['volunteerProfile'];
        //     if (file_exists($docPath)) {
        //         unlink($docPath);
        //     }
        // }

        // Delete record from database
        $deleteQuery = "DELETE FROM volunteer WHERE VID = $VID";
        mysqli_query($conn, $deleteQuery);
    }
}

// Redirect after deletion
header("Location: allVolunteer.php");
exit;
