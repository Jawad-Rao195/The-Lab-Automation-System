<?php

include("connection.php");

if (isset($_POST['send'])) {
    // Get form data safely
    $test_type_name = $_POST['test_type_name'];
    $test_code = $_POST['test_code'];
    $description = $_POST['description'];
    $applicable_to = $_POST['applicable_to'];
    $expected_output = $_POST['expected_output'];

    $query = "INSERT INTO test_types (test_type_name, test_code, description, applicable_to, expected_output, created_at) 
VALUES ('$test_type_name', '$test_code', '$description', '$applicable_to', '$expected_output', NOW())";
    if (mysqli_query($con, $query)) {
        echo "<script>alert('Test Type Inserted Successfully'); window.open('read.php','_self');</script>";
    } else {
        echo "Error: " . mysqli_error($con); // <-- This will show why it failed
    }
}


if (isset($_GET['deltbtn'])) {
    $id = intval($_GET['deltbtn']); // sanitize input

    $stmt = $con->prepare("DELETE FROM test_types WHERE test_type_id = ?");
    if (!$stmt) {
        die("Prepare failed: " . $con->error);
    }

    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>alert('Data Deleted Successfully'); window.location='read.php';</script>";
        exit;
    } else {
        echo "Execute failed: " . $stmt->error;
    }

    $stmt->close();
}





if(isset($_POST['update'])){
    $id   = $_POST['test_type_id'];
    $name = $_POST['test_type_name'];
    $code = $_POST['test_code'];
    $desc = $_POST['description'];
    $app  = $_POST['applicable_to'];
    $exp  = $_POST['expected_output'];

    $updatequery = "UPDATE test_types 
                    SET test_type_name='$name',
                        test_code='$code',
                        description='$desc',
                        applicable_to='$app',
                        expected_output='$exp'
                    WHERE test_type_id=$id";

    if(mysqli_query($con, $updatequery)){
        echo "
            <script>
                alert('Data Updated Successfully');
                window.open('read.php','_self');
            </script>
        ";
    }
}
?>

