<?php
include("conact.php");

if (!isset($_GET['id'])) {
    die("Invalid Request");
}

$id = $_GET['id'];

// Fetch the existing record
$result = mysqli_query($con, "SELECT * FROM test_results WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Record Not Found");
}

// Fetch all products for the dropdown
$products = [];
$productQuery = mysqli_query($con, "SELECT * FROM products ORDER BY id DESC");
while ($p = mysqli_fetch_assoc($productQuery)) {
    $products[] = $p;
}

// Fetch all test types
$testTypes = [];
$testTypeQuery = mysqli_query($con, "SELECT * FROM test_types ORDER BY test_type_name ASC");
while ($t = mysqli_fetch_assoc($testTypeQuery)) {
    $testTypes[] = $t;
}

// Fetch all departments
$departments = [];
$deptQuery = mysqli_query($con, "SELECT * FROM test_departments ORDER BY dept_name ASC");
while ($d = mysqli_fetch_assoc($deptQuery)) {
    $departments[] = $d;
}

if (isset($_POST['update'])) {
    $test_id = $_POST['test_id'];
    $product_id = $_POST['product_id'];
    $test_type_id = $_POST['test_type_id'];
    $dept_id = $_POST['dept_id'];
    $test_sequence = $_POST['test_sequence'];
    $test_date = $_POST['test_date'];
    $result_val = $_POST['result'];
    $next_action = $_POST['next_action'];

    $updateSql = "UPDATE test_results SET
        test_id='$test_id',
        product_id='$product_id',
        test_type_id='$test_type_id',
        dept_id='$dept_id',
        test_sequence='$test_sequence',
        test_date='$test_date',
        result='$result_val',
        next_action='$next_action'
        WHERE id='$id'
    ";

    if (mysqli_query($con, $updateSql)) {
        header("Location: read.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>

<?php $path = "../"; include '../header.php'; ?>

<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary rounded p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h6 class="mb-0">Edit Test Result</h6>
            <a href="read.php" class="btn btn-primary btn-sm">View All Test Results</a>
        </div>
        
        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Product Name & ID:</label>
                    <select name="product_id" id="product_select" class="form-select bg-dark text-white border-0" required>
                        <?php foreach($products as $p): ?>
                            <option value="<?php echo $p['product_id']; ?>" <?php if($row['product_id'] == $p['product_id']) echo "selected"; ?>>
                                <?php echo htmlspecialchars($p['product_name'] .' / '. $p['product_id']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Test Code (Readonly):</label>
                    <input type="text" name="test_id" id="test_id" class="form-control bg-dark text-white border-0" value="<?php echo htmlspecialchars($row['test_id']); ?>" readonly required>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Test Type:</label>
                    <select name="test_type_id" class="form-select bg-dark text-white border-0" required>
                        <?php foreach($testTypes as $type): ?>
                            <option value="<?php echo $type['test_type_id']; ?>" <?php if($row['test_type_id'] == $type['test_type_id']) echo "selected"; ?>>
                                <?php echo htmlspecialchars($type['test_type_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Department:</label>
                    <select name="dept_id" class="form-select bg-dark text-white border-0" required>
                        <?php foreach($departments as $dept): ?>
                            <option value="<?php echo $dept['dept_id']; ?>" <?php if($row['dept_id'] == $dept['dept_id']) echo "selected"; ?>>
                                <?php echo htmlspecialchars($dept['dept_name'] .' / '. $dept['location']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Test Sequence:</label>
                    <select name="test_sequence" class="form-select bg-dark text-white border-0" required>
                        <option value="1st" <?php if($row['test_sequence'] == "1st") echo "selected"; ?>>1st</option>
                        <option value="2nd" <?php if($row['test_sequence'] == "2nd") echo "selected"; ?>>2nd</option>
                        <option value="3rd" <?php if($row['test_sequence'] == "3rd") echo "selected"; ?>>3rd</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Test Date:</label>
                    <input type="date" name="test_date" value="<?php echo $row['test_date']; ?>" class="form-control bg-dark text-white border-0" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Result:</label>
                    <select name="result" class="form-select bg-dark text-white border-0" required>
                        <option value="PASS" <?php if($row['result'] == "PASS") echo "selected"; ?>>PASS</option>
                        <option value="FAIL" <?php if($row['result'] == "FAIL") echo "selected"; ?>>FAIL</option>
                        <option value="pending" <?php if($row['result'] == "pending") echo "selected"; ?>>pending</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Next Action:</label>
                    <select name="next_action" class="form-select bg-dark text-white border-0" required>
                        <option value="Approved" <?php if($row['next_action'] == "Approved") echo "selected"; ?>>Approved</option>
                        <option value="Rejected" <?php if($row['next_action'] == "Rejected") echo "selected"; ?>>Rejected</option>
                        <option value="send_to_CPRI" <?php if($row['next_action'] == "send_to_CPRI") echo "selected"; ?>>send_to_CPRI</option>
                        <option value="send_for_remaking" <?php if($row['next_action'] == "send_for_remaking") echo "selected"; ?>>send_for_remaking</option>
                    </select>
                </div>
            </div>

            <div class="mt-4 text-center">
                <button type="submit" name="update" class="btn btn-primary px-5">Update Record</button>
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
        }
    });
});
</script>

<?php include '../footer.php'; ?>
