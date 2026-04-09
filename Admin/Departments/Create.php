<?php
include 'connection.php';

$message = "";

if (isset($_POST['send'])) {
    $test_type_id = intval($_POST['test_type_id']);
    $dept_name    = trim($_POST['dept_name']);
    $location     = trim($_POST['location']);

    $check = $con->prepare("SELECT test_type_id, test_type_name FROM test_types WHERE test_type_id = ?");
    $check->bind_param("i", $test_type_id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows == 0) {
        $message = "<div class='alert alert-danger'>Invalid Test Type ID.</div>";
    } else {
        $stmt = $con->prepare("INSERT INTO test_departments (test_type_id, dept_name, location) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $test_type_id, $dept_name, $location);

        if ($stmt->execute()) {
            echo "<script>alert('Department added successfully!'); window.location.href='read.php';</script>";
        } else {
            $message = "<div class='alert alert-danger'>Insert failed: " . $stmt->error . "</div>";
        }
        $stmt->close();
    }
    $check->close();
}
?>

<?php $path = "../"; include '../header.php'; ?>

<div class="container-fluid pt-4 px-4">
    <div class="row g-4 justify-content-center">
        <div class="col-sm-12 col-xl-6">
            <div class="bg-secondary rounded h-100 p-4">
                <h6 class="mb-4 text-primary"><i class="fa fa-plus me-2"></i>Add Test Department</h6>
                
                <?php echo $message; ?>

                <form method="post" autocomplete="off">
                    <div class="mb-3">
                        <label class="form-label text-white">Select Test Type</label>
                        <select name="test_type_id" class="form-select bg-dark text-white border-0" required>
                            <option value="">Choose Test Type...</option>
                            <?php
                                $query = "SELECT * FROM test_types";
                                $type = mysqli_query($con, $query);
                                while($row = mysqli_fetch_assoc($type)){
                            ?>
                                <option value="<?php echo $row['test_type_id']; ?>"><?php echo htmlspecialchars($row['test_type_name']); ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-white">Department Name</label>
                        <input type="text" name="dept_name" placeholder="Enter Department Name" class="form-control bg-dark text-white border-0" required />
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-white">Location</label>
                        <input type="text" name="location" placeholder="Enter Location (optional)" class="form-control bg-dark text-white border-0" />
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" name="send" class="btn btn-primary"><i class="fa fa-save me-2"></i>Save Department</button>
                        <a href="read.php" class="btn btn-outline-light">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
