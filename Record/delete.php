<?php
include("conact.php"); // DB connection

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Delete query
    $sql = "DELETE FROM test_results WHERE id='$id'";
    if (mysqli_query($con, $sql)) {
        header("Location: read.php"); // redirect back to table
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($con);
    }
} else {
    echo "Invalid Request";
}
?>