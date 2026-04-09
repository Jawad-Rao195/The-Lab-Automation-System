<?php
// session_start();
include 'Connection.php';
$message = "";
// GET ID
if (isset($_GET['id'])) {
    $id = $_GET['id'];  
    $result = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
    $row = mysqli_fetch_assoc($result);
}

// UPDATE LOGIC
if (isset($_POST['update'])) {

    $id = intval($_POST['id']);
    $product_id = $_POST['product_id'];
    $product_code = $_POST['product_code'];
    $product_name = $_POST['product_name'];
    $category_id = $_POST['category_id'];
    $revision = $_POST['revision'];
    $manufacturing_number = $_POST['manufacturing_number'];
    $manufactured_date = $_POST['manufactured_date'];
    $specifications = $_POST['specifications'];
    $current_status = $_POST['current_status'];

    $sql = "UPDATE products SET
            product_id='$product_id',
            product_code='$product_code',
            product_name='$product_name',
            category_id='$category_id',
            revision='$revision',
            manufacturing_number='$manufacturing_number',
            manufactured_date='$manufactured_date',
            specifications='$specifications',   
            current_status='$current_status'
            WHERE id=$id";

     if (mysqli_query($conn, $sql)) {
        $_SESSION['success_msg'] = "Product updated successfully!";
        header("Location: Read.php"); 
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<?php $path = "../"; include '../header.php'; ?>
<div class="container mt-5">
    <div class="bg-secondary text-start rounded p-4">
        <div class="card-header bg-primary text-white mb-4 rounded">
            <h4 class="mb-0 p-2">Edit Product</h4>
        </div>
        <div>
            <form method="POST">
                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Product ID (Readonly)</label>
                        <input type="text" name="product_id" id="product_id" value="<?php echo $row['product_id']; ?>" class="form-control bg-dark border-0 text-white" readonly required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Product Code</label>
                        <input type="text" name="product_code" id="product_code" value="<?php echo $row['product_code']; ?>" class="form-control bg-dark border-0 text-white" readonly required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Manufacturing Number</label>
                        <input type="text" name="manufacturing_number" id="manufacturing_number" value="<?php echo $row['manufacturing_number']; ?>" class="form-control bg-dark border-0 text-white" readonly required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-8 mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="product_name" value="<?php echo $row['product_name']; ?>" class="form-control bg-dark border-0 text-white" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Manufactured Date</label>
                        <input type="date" name="manufactured_date" value="<?php echo $row['manufactured_date']; ?>" class="form-control bg-dark border-0 text-white">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-select bg-dark border-0 text-white">
                            <option value="">No Choose</option>
                            <?php
                                $query = "SELECT * FROM product_categories";
                                $type = mysqli_query($conn, $query);
                                while($cat_row = mysqli_fetch_assoc($type)){
                            ?>
                                <option value="<?php echo $cat_row['id'] ?>" <?php if($row['category_id'] == $cat_row['id']) echo "selected"; ?>><?php echo $cat_row['category_name'] ?></option>
                            <?php
                                }
                            ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Revision</label>
                        <select name="revision" id="revision" class="form-select bg-dark border-0 text-white" required>
                            <option value="R1" <?php if($row['revision'] == "R1") echo "selected"; ?>>R1</option>
                            <option value="R2" <?php if($row['revision'] == "R2") echo "selected"; ?>>R2</option>
                            <option value="R3" <?php if($row['revision'] == "R3") echo "selected"; ?>>R3</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Specifications</label>
                    <textarea name="specifications" class="form-control bg-dark border-0 text-white" rows="3"><?php echo $row['specifications']; ?></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label">Current Status</label>
                        <select name="current_status" class="form-select bg-dark border-0 text-white">
                            <option <?php if($row['current_status']=="Active") echo "selected"; ?>>Active</option>
                            <option <?php if($row['current_status']=="Inactive") echo "selected"; ?>>Inactive</option>
                            <option <?php if($row['current_status']=="In Production") echo "selected"; ?>>In Production</option>
                            <option <?php if($row['current_status']=="Discontinued") echo "selected"; ?>>Discontinued</option>
                        </select>
                    </div>
                </div>

                <div class="text-center">
                    <button type="submit" name="update" class="btn btn-primary px-5 py-2">Update Product</button>
                    <a href="Read.php" class="btn btn-outline-light px-5 py-2 ms-2">Back</a>
                </div>

            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    function updateProductID() {
        var code = $('#product_code').val();
        var num = $('#manufacturing_number').val();
        var rev = $('#revision').val();
        
        if (rev && code && num) {
            var revNum = rev.replace(/\D/g, '');
            var productID = code + revNum + num;
            $('#product_id').val(productID);
        }
    }

    $('#revision').change(function() {
        updateProductID();
    });
});
</script>

<?php include '../footer.php'; ?>
