<?php
    include "dbconnect.php";
    if(isset($_GET['editbtn'])){
        $id = $_GET['editbtn'];
        $query = "SELECT * FROM product_categories WHERE id=$id";
        $product = mysqli_query($conn,$query);
        $row = mysqli_fetch_assoc($product);
    }
?>
<?php $path = "../"; include '../header.php'; ?>

<div class="container-fluid pt-4 px-4">
    <div class="row g-4 justify-content-center">
        <div class="col-sm-12 col-xl-6">
            <div class="bg-secondary rounded h-100 p-4">
                <h6 class="mb-4 text-primary"><i class="fa fa-edit me-2"></i>Edit Product Category</h6>
                <form method="POST" action="codes.php" autocomplete="off">
                    <input type="hidden" value="<?php echo $id; ?>" name="sid">
                    <div class="mb-3">
                        <label class="form-label text-white">Category Name</label>
                        <input type="text" name="pname" value="<?php echo htmlspecialchars($row['category_name']); ?>" class="form-control bg-dark text-white border-0" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-white">Description</label>
                        <input type="text" name="pdesc" value="<?php echo htmlspecialchars($row['description']); ?>" class="form-control bg-dark text-white border-0">
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" name="update" class="btn btn-primary"><i class="fa fa-save me-2"></i>Update Category</button>
                        <a href="Read.php" class="btn btn-outline-light">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
