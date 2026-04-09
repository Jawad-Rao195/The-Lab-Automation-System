<?php
include 'connection.php';

if(isset($_GET['id'])){
    $id = mysqli_real_escape_string($con, $_GET['id']);
    $query = "SELECT * FROM test_types WHERE test_type_id = '$id'";
    $result = mysqli_query($con, $query);
    if(mysqli_num_rows($result) > 0){
        $data = mysqli_fetch_assoc($result);
    } else {
        die("<div class='container-fluid pt-4 px-4'><div class='alert alert-danger'>Record Not Found</div></div>");
    }
} else {
    header("Location: read.php");
    exit();
}
?>

<?php $path = "../"; include '../header.php'; ?>

<div class="container-fluid pt-4 px-4">
    <div class="row g-4 justify-content-center">
        <div class="col-sm-12 col-xl-8">
            <div class="bg-secondary rounded h-100 p-4">
                <h6 class="mb-4 text-primary"><i class="fa fa-edit me-2"></i>Edit Test Type</h6>
                <form method="post" action="insert.php" autocomplete="off">
                    <input type="hidden" name="test_type_id" value="<?= $data['test_type_id']; ?>">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-white">Test Type Name</label>
                            <input type="text" name="test_type_name" value="<?= htmlspecialchars($data['test_type_name']); ?>" class="form-control bg-dark text-white border-0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-white">Test Code</label>
                            <input type="text" name="test_code" value="<?= htmlspecialchars($data['test_code']); ?>" class="form-control bg-dark text-white border-0" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-white">Description</label>
                        <textarea name="description" class="form-control bg-dark text-white border-0" rows="3"><?= htmlspecialchars($data['description']); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-white">Applicable To</label>
                        <textarea name="applicable_to" class="form-control bg-dark text-white border-0" rows="2"><?= htmlspecialchars($data['applicable_to']); ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-white">Expected Output</label>
                        <textarea name="expected_output" class="form-control bg-dark text-white border-0" rows="2"><?= htmlspecialchars($data['expected_output']); ?></textarea>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                        <button type="submit" name="update" class="btn btn-primary px-5"><i class="fa fa-save me-2"></i>Update Test Type</button>
                        <a href="read.php" class="btn btn-outline-light px-5">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
