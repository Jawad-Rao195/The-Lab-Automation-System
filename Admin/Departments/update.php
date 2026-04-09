<?php
include 'connection.php';

if (isset($_POST['update'])) {

    $dept_id      = mysqli_real_escape_string($con, $_POST['dept_id']);
    $test_type_id = mysqli_real_escape_string($con, $_POST['test_type_id']);
    $dept_name    = mysqli_real_escape_string($con, $_POST['dept_name']);
    $location     = mysqli_real_escape_string($con, $_POST['location']);

    $query = "UPDATE test_departments SET
                test_type_id = '$test_type_id',
                dept_name    = '$dept_name',
                location     = '$location'
              WHERE dept_id = '$dept_id'";

    if (mysqli_query($con, $query)) {
        header("Location: read.php?msg=Department updated successfully");
        exit();
    } else {
        echo "Update Error: " . mysqli_error($con);
    }

} else {
    echo "Invalid Request!";
}
?>