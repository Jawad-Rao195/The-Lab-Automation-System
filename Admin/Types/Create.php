<?php $path = "../"; include '../header.php'; ?>

<div class="container-fluid pt-4 px-4">
    <div class="row g-4 justify-content-center">
        <div class="col-sm-12 col-xl-8">
            <div class="bg-secondary rounded h-100 p-4">
                <h6 class="mb-4 text-primary"><i class="fa fa-plus me-2"></i>Add New Test Type</h6>
                <form method="post" action="insert.php" autocomplete="off">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-white">Test Type Name</label>
                            <input type="text" name="test_type_name" placeholder="Enter Name" class="form-control bg-dark text-white border-0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-white">Test Code</label>
                            <input type="text" name="test_code" placeholder="Enter Code" class="form-control bg-dark text-white border-0" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-white">Description</label>
                        <textarea name="description" placeholder="Enter Description" class="form-control bg-dark text-white border-0" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-white">Applicable To</label>
                        <textarea name="applicable_to" placeholder="Enter Applicability" class="form-control bg-dark text-white border-0" rows="2"></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-white">Expected Output</label>
                        <textarea name="expected_output" placeholder="Enter Expected Output" class="form-control bg-dark text-white border-0" rows="2"></textarea>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                        <button type="submit" name="send" class="btn btn-primary px-5"><i class="fa fa-save me-2"></i>Save Test Type</button>
                        <a href="read.php" class="btn btn-outline-light px-5">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
