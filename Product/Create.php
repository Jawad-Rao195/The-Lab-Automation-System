<?php
// Database Connection
include 'Connection.php';
$message='';

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch the last manufacturing number to increment it
$query = "SELECT manufacturing_number FROM products ORDER BY id DESC LIMIT 1";
$result = mysqli_query($conn, $query);
$last_num = 0;
if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    // Extract numeric part if it exists, otherwise use 0
    // If format was LABP100025, we need to handle the structure
    // Actually, let's just count total products or get the max ID-based number
    $last_num = (int)filter_var($row['manufacturing_number'], FILTER_SANITIZE_NUMBER_INT);
}
$next_num = str_pad($last_num + 1, 5, '0', STR_PAD_LEFT);
$default_code = "LABP";

if (isset($_POST['submit'])) {
    $product_id = $_POST['product_id'];
    $product_code = $_POST['product_code'];
    $product_name = $_POST['product_name'];
    $category_id = $_POST['category_id'];
    $revision = $_POST['revision'];
    $manufacturing_number = $_POST['manufacturing_number'];
    $manufactured_date = $_POST['manufactured_date'];
    $specifications = $_POST['specifications'];
    $current_status = $_POST['current_status'];

    $sql = "INSERT INTO products 
            (product_id, product_code, product_name, category_id, revision,
             manufacturing_number, manufactured_date, specifications,
             current_status, created_at)
            VALUES 
            ('$product_id', '$product_code', '$product_name', '$category_id', '$revision',
             '$manufacturing_number', '$manufactured_date', '$specifications',
             '$current_status', now())";

    if (mysqli_query($conn, $sql)) {
        $message = "<div class='alert alert-success'>Product Added Successfully!</div>";
        echo "
            <script>
                alert('Product Added');
                window.open('Read.php','_self')
            </script>
        ";
    } else {
        $message = "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}
?>

<?php $path = "../"; include '../header.php'; ?>
<div class="container mt-5">
    <div class="bg-secondary text-center rounded p-4">
        <div class="card-header bg-primary text-white mb-4">
            <h4>Add Product</h4>
        </div>
        <div class="text-start">

            <?php echo $message; ?>

            <form method="POST">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Product ID (10-Digit)</label>
                        <input type="text" name="product_id" id="product_id" class="form-control bg-dark border-0 text-white" readonly required>
                        <small class="text-muted">Auto-generated based on Code+Rev+Num</small>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Product Code</label>
                        <input type="text" name="product_code" id="product_code" value="<?php echo $default_code; ?>" class="form-control bg-dark border-0 text-white" readonly required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Manufacturing Number</label>
                        <input type="text" name="manufacturing_number" id="manufacturing_number" value="<?php echo $next_num; ?>" class="form-control bg-dark border-0 text-white" readonly required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-8 mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="product_name" class="form-control bg-dark border-0 text-white" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Manufactured Date</label>
                        <input type="date" name="manufactured_date" value="<?php echo date('Y-m-d'); ?>" class="form-control bg-dark border-0 text-white">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-select bg-dark border-0 text-white" required>
                            <option value="">Choose Category</option>
                            <?php
                                $query = "SELECT * FROM product_categories";
                                $type = mysqli_query($conn, $query);
                                while($row = mysqli_fetch_assoc($type)){
                            ?>
                                <option value="<?php echo $row['id'] ?>"><?php echo $row['category_name'] ?></option>
                            <?php
                                }
                            ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Revision</label>
                        <select name="revision" id="revision" class="form-select bg-dark border-0 text-white" required>
                            <option value="">Choose Revision</option>
                            <option value="R1">R1</option>
                            <option value="R2">R2</option>
                            <option value="R3">R3</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Specifications</label>
                    <textarea name="specifications" class="form-control bg-dark border-0 text-white" rows="3"></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label">Current Status</label>
                        <select name="current_status" class="form-select bg-dark border-0 text-white" required>
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                            <option value="In Production">In Production</option>
                            <option value="Discontinued">Discontinued</option>
                        </select>
                    </div>
                </div>

                <div class="text-center">
                    <button type="submit" name="submit" class="btn btn-primary px-5 py-2">Save Product</button>
                    <a href="Read.php" class="btn btn-outline-light px-5 py-2 ms-2">Cancel</a>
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
            // Extract number from Revision (e.g., R1 -> 1)
            var revNum = rev.replace(/\D/g, '');
            var productID = code + revNum + num;
            $('#product_id').val(productID);
        } else {
            $('#product_id').val('');
        }
    }

    $('#revision').change(function() {
        updateProductID();
    });

    // Initial check
    updateProductID();
});
</script>

<?php include '../footer.php'; ?>
