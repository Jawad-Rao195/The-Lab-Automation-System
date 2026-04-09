<?php
include("conact.php");

if (!isset($_GET['id'])) {
    die("Invalid Request");
}

$id = $_GET['id'];

$result = mysqli_query($con, "SELECT * FROM test_results WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("<div class='container-fluid pt-4 px-4'><div class='alert alert-danger'>Record Not Found</div></div>");
}

// Fetch Test Type safely
$rows_test_name = 'Unknown';
if (!empty($row['test_type_id'])) {
    $testquery = mysqli_query($con, "SELECT * FROM test_types WHERE test_type_id = ".$row['test_type_id']);
    if ($testquery && mysqli_num_rows($testquery) > 0) {
        $rows = mysqli_fetch_assoc($testquery);
        $rows_test_name = $rows['test_type_name'] ?? 'Unknown';
    }
}

// Fetch Department safely
$rowss_dept_name = 'Unknown';
if (!empty($row['dept_id'])) {
    $deptquery = mysqli_query($con, "SELECT * FROM test_departments WHERE dept_id = ".$row['dept_id']);
    if ($deptquery && mysqli_num_rows($deptquery) > 0) {
        $rowss = mysqli_fetch_assoc($deptquery);
        $rowss_dept_name = $rowss['dept_name'] ?? 'Unknown';
    }
}
?>

<?php $path = "../"; include '../header.php'; ?>

<div class="container-fluid pt-4 px-4">
    <div class="row g-4 justify-content-center">
        <div class="col-sm-12 col-xl-10">
            <div class="bg-secondary rounded h-100 p-4">
                <h6 class="mb-4 text-primary"><i class="fa fa-file-alt me-2"></i>Test Result Details</h6>
                <div class="table-responsive">
                    <table class="table table-borderless text-white">
                        <tbody>
                            <tr>
                                <th scope="row" class="text-primary" style="width: 40%;">Test ID</th>
                                <td>: <?php echo htmlspecialchars($row['test_id']); ?></td>
                            </tr>
                            <tr>
                                <th scope="row" class="text-primary">Product ID</th>
                                <td>: <?php echo htmlspecialchars($row['product_id']); ?></td>
                            </tr>
                            <tr>
                                <th scope="row" class="text-primary">Test Type</th>
                                <td>: <?php echo htmlspecialchars($rows_test_name); ?></td>
                            </tr>
                            <tr>
                                <th scope="row" class="text-primary">Department</th>
                                <td>: <?php echo htmlspecialchars($rowss_dept_name); ?></td>
                            </tr>
                            <tr>
                                <th scope="row" class="text-primary">Test Sequence</th>
                                <td>: <?php echo htmlspecialchars($row['test_sequence']); ?></td>
                            </tr>
                            <tr>
                                <th scope="row" class="text-primary">Test Date</th>
                                <td>: <?php echo htmlspecialchars($row['test_date']); ?></td>
                            </tr>
                            <tr>
                                <th scope="row" class="text-primary">Criteria Used</th>
                                <td>: <?php echo nl2br(htmlspecialchars($row['criteria_used'])); ?></td>
                            </tr>
                            <tr>
                                <th scope="row" class="text-primary">Observed Output</th>
                                <td>: <?php echo nl2br(htmlspecialchars($row['observed_output'])); ?></td>
                            </tr>
                            <tr>
                                <th scope="row" class="text-primary">Expected Output</th>
                                <td>: <?php echo nl2br(htmlspecialchars($row['expected_output'])); ?></td>
                            </tr>
                            <tr>
                                <th scope="row" class="text-primary">Result Status</th>
                                <td>: 
                                    <span class="badge <?php echo ($row['result']=='PASS') ? 'bg-success' : 'bg-danger'; ?>">
                                        <?php echo htmlspecialchars($row['result']); ?>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row" class="text-primary">Remarks</th>
                                <td>: <?php echo nl2br(htmlspecialchars($row['remarks'])); ?></td>
                            </tr>
                            <tr>
                                <th scope="row" class="text-primary">Next Action</th>
                                <td>: <span class="text-warning"><?php echo htmlspecialchars($row['next_action']); ?></span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 border-top pt-4 d-flex justify-content-center">
                    <a href="read.php" class="btn btn-primary m-2">
                        <i class="fa fa-arrow-left me-2"></i>Back to List
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
