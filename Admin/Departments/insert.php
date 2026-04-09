<?php
include("connection.php");

/* =========================
   INSERT DEPARTMENT
========================= */
if (isset($_POST['send'])) {

    // Validate fields
    if (empty($_POST['test_type_id']) || empty($_POST['dept_name']) || empty($_POST['location'])) {
        die("All fields are required.");
    }

    $test_type_id = intval($_POST['test_type_id']);
    $dept_name    = trim($_POST['dept_name']);
    $location     = trim($_POST['location']);

    // ✅ Check if test_type_id exists (FIX for foreign key error)
    $check = $con->prepare("SELECT test_type_id FROM test_types WHERE test_type_id = ?");
    $check->bind_param("i", $test_type_id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows == 0) {
        die("Invalid Test Type selected.");
    }
    $check->close();

    // ✅ Insert using prepared statement
    $stmt = $con->prepare("INSERT INTO test_departments 
        (test_type_id, dept_name, location, created_at) 
        VALUES (?, ?, ?, NOW())");

    $stmt->bind_param("iss", $test_type_id, $dept_name, $location);

    if ($stmt->execute()) {
        echo "<script>
                alert('Department Added Successfully');
                window.location='read.php';
              </script>";
    } else {
        echo "Insert Error: " . $stmt->error;
    }

    $stmt->close();
}


/* =========================
   DELETE DEPARTMENT
========================= */
if (isset($_GET['deltbtn'])) {

    $id = intval($_GET['deltbtn']);

    $stmt = $con->prepare("DELETE FROM test_departments WHERE dept_id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>
                alert('Department Deleted Successfully');
                window.location='read.php';
              </script>";
        exit;
    } else {
        echo "Delete Failed: " . $stmt->error;
    }

    $stmt->close();
}


/* =========================
   UPDATE DEPARTMENT
========================= */
if (isset($_POST['update'])) {

    if (empty($_POST['dept_id']) || empty($_POST['test_type_id']) || empty($_POST['dept_name']) || empty($_POST['location'])) {
        die("All fields are required.");
    }

    $dept_id      = intval($_POST['dept_id']);
    $test_type_id = intval($_POST['test_type_id']);
    $dept_name    = trim($_POST['dept_name']);
    $location     = trim($_POST['location']);

    // ✅ Check if test_type_id exists before updating
    $check = $con->prepare("SELECT test_type_id FROM test_types WHERE test_type_id = ?");
    $check->bind_param("i", $test_type_id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows == 0) {
        die("Invalid Test Type selected.");
    }
    $check->close();

    $stmt = $con->prepare("UPDATE test_departments 
        SET test_type_id = ?, 
            dept_name = ?, 
            location = ? 
        WHERE dept_id = ?");

    $stmt->bind_param("issi", $test_type_id, $dept_name, $location, $dept_id);

    if ($stmt->execute()) {
        echo "<script>
                alert('Department Updated Successfully');
                window.location='read.php';
              </script>";
    } else {
        echo "Update Error: " . $stmt->error;
    }

    $stmt->close();
}
?>