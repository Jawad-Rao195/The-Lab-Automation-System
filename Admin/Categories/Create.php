<?php $path = "../"; include '../header.php'; ?>

<div class="container-fluid pt-4 px-4">
    <div class="row g-4 justify-content-center">
        <div class="col-sm-12 col-xl-6">
            <div class="bg-secondary rounded h-100 p-4">
                <h6 class="mb-4 text-primary"><i class="fa fa-plus me-2"></i>Create New Product Category</h6>
                <form method="POST" action="codes.php" autocomplete="off">
                    <div class="mb-3">
                        <label class="form-label text-white">Category Name</label>
                        <input type="text" name="pname" placeholder="Enter Category Name" class="form-control bg-dark text-white border-0" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-white">Description</label>
                        <input type="text" name="pdesc" placeholder="Enter Category Description" class="form-control bg-dark text-white border-0">
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" name="send" class="btn btn-primary"><i class="fa fa-save me-2"></i>Add Category</button>
                        <a href="Read.php" class="btn btn-outline-light">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
