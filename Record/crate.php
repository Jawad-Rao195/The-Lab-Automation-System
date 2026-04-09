<?php
include("conact.php");

if (isset($_POST['submit'])) {

    $test_id = $_POST['test_id'];
    $product_id = $_POST['product_id'];
    $test_type_id = $_POST['test_type_id'];
    $dept_id = $_POST['dept_id'];
    $test_sequence = $_POST['test_sequence'];
    $test_date = $_POST['test_date'];

    $sql = "INSERT INTO test_results 
    (test_id, product_id, test_type_id, dept_id, test_sequence, test_date)
    VALUES 
    ('$test_id', '$product_id', '$test_type_id', '$dept_id', '$test_sequence', '$test_date')";

    if (mysqli_query($con, $sql)) {
       echo "
                    <script>
                        alert('Record Added Successfully')
                        window.location.href='./read.php'
                    </script>
                ";
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>

<?php $path = "../"; include '../header.php'; ?>

<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary rounded p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h6 class="mb-0">Test Results Data Entry</h6>
            <a href="read.php" class="btn btn-primary btn-sm">View All Test Results</a>
        </div>
        
        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Product Name & ID:</label>
                    <select name="product_id" id="product_select" class="form-select bg-dark text-white border-0" required>
                        <option value="">Select Product</option>
                        <?php
                            $query = "SELECT * FROM products ORDER BY id DESC";
                            $type = mysqli_query($con, $query);
                            while($row = mysqli_fetch_assoc($type)){
                        ?>
                            <option value="<?php echo $row['product_id'] ?>"><?php echo htmlspecialchars($row['product_name'] .' / '. $row['product_id'])?></option>
                        <?php
                            }
                        ?>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Test Code (Auto):</label>
                    <input type="text" name="test_id" id="test_id" class="form-control bg-dark text-white border-0" placeholder="Auto-generated T-ID" readonly required>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Test Type:</label>
                    <select name="test_type_id" class="form-select bg-dark text-white border-0" required>
                        <option value="">Select Test Type</option>
                        <?php
                            $query = "SELECT * FROM test_types";
                            $type = mysqli_query($con, $query);
                            while($row = mysqli_fetch_assoc($type)){
                        ?>
                            <option value="<?php echo $row['test_type_id'] ?>"><?php echo htmlspecialchars($row['test_type_name']) ?></option>
                        <?php
                            }
                        ?>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Department:</label>
                    <select name="dept_id" class="form-select bg-dark text-white border-0" required>
                        <option value="">Select Department</option>
                        <?php
                            $query = "SELECT * FROM test_departments";
                            $type = mysqli_query($con, $query);
                            while($row = mysqli_fetch_assoc($type)){
                        ?>
                            <option value="<?php echo $row['dept_id'] ?>"><?php echo htmlspecialchars($row['dept_name'] .' / '. $row['location'])?></option>
                        <?php
                            }
                        ?>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Test Sequence:</label>
                    <select name="test_sequence" class="form-select bg-dark text-white border-0" required>
                        <option value="">Select Sequence</option>
                        <option value="1st">1st</option>
                        <option value="2nd">2nd</option>
                        <option value="3rd">3rd</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Test Date:</label>
                    <input type="date" name="test_date" value="<?php echo date('Y-m-d'); ?>" class="form-control bg-dark text-white border-0" required>
                </div>
            </div>

            <div class="mt-4 text-center">
                <button type="submit" name="submit" class="btn btn-primary px-5">Save Data Entry</button>
            </div>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('#product_select').change(function() {
        var productID = $(this).val();
        if (productID) {
            $('#test_id').val('T-' + productID);
        } else {
            $('#test_id').val('');
        }
    });
});
</script>

<?php include '../footer.php'; ?>
