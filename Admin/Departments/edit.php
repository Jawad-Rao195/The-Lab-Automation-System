<?php
include 'connection.php';
include 'insert.php';
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($con, $_GET['id']);
    $query = "SELECT * FROM test_departments WHERE dept_id = '$id'";
    $result = mysqli_query($con, $query);
    if (mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
    } else {
        die("<div class='container-fluid pt-4 px-4'><div class='alert alert-danger'>Record Not Found</div></div>");
    }
} else {
    header("Location: read.php");
    exit();
}

if (isset($_POST['update'])) {
    $dept_id      = $_POST['dept_id'];
    $test_type_id = $_POST['test_type_id'];
    $dept_name    = $_POST['dept_name'];
    $location     = $_POST['location'];

    $update = "UPDATE test_departments SET test_type_id='$test_type_id', dept_name='$dept_name', location='$location' WHERE dept_id='$dept_id'";

    if (mysqli_query($con, $update)) {
        echo "<script>alert('Department updated successfully!'); window.location.href='read.php';</script>";
        exit();
    } else {
        echo "<script>alert('Update Failed!');</script>";
    }
}
?>

<?php $path = "../"; include '../header.php'; ?>

<div class="container-fluid pt-4 px-4">
    <div class="row g-4 justify-content-center">
        <div class="col-sm-12 col-xl-6">
            <div class="bg-secondary rounded h-100 p-4">
                <h6 class="mb-4 text-primary"><i class="fa fa-edit me-2"></i>Edit Test Department</h6>
                <form method="post" autocomplete="off">
                    <input type="hidden" name="dept_id" value="<?= $data['dept_id']; ?>">

                    <div class="mb-3">
                        <label class="form-label text-white">Test Type ID</label>
                        <input type="number" name="test_type_id" value="<?= $data['test_type_id']; ?>" class="form-control bg-dark text-white border-0" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-white">Department Name</label>
                        <input type="text" name="dept_name" value="<?= htmlspecialchars($data['dept_name']); ?>" class="form-control bg-dark text-white border-0" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-white">Location</label>
                        <input type="text" name="location" value="<?= htmlspecialchars($data['location']); ?>" class="form-control bg-dark text-white border-0">
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" name="update" class="btn btn-primary"><i class="fa fa-save me-2"></i>Update Department</button>
                        <a href="read.php" class="btn btn-outline-light">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
