<?php
include("conact.php");

if (!isset($_GET['id'])) {
    die("Invalid Request");
}

$id = $_GET['id'];

$result = mysqli_query($con, "SELECT * FROM test_results WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Record Not Found");
}

$rows_test_name = 'Unknown';
if (!empty($row['test_type_id'])) {
    $testquery = mysqli_query($con, "SELECT * FROM test_types WHERE test_type_id = ".$row['test_type_id']);
    if ($testquery && mysqli_num_rows($testquery) > 0) {
        $rows = mysqli_fetch_assoc($testquery);
        $rows_test_name = $rows['test_type_name'] ?? 'Unknown';
    }
}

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
    <div class="bg-secondary rounded p-4">
        <h6 class="mb-4 text-start">Test Result Details</h6>
        <div class="table-responsive">
            <table class="table text-start align-middle table-bordered mb-0 text-white">
                <tbody>
                    <tr>
                        <th scope="row" style="width: 30%">Test ID</th>
                        <td><?php echo htmlspecialchars($row['test_id']); ?></td>
                    </tr>
                    <tr>
                        <th scope="row">Product ID</th>
                        <td><?php echo htmlspecialchars($row['product_id']); ?></td>
                    </tr>
                    <tr>
                        <th scope="row">Test Type</th>
                        <td><?php echo htmlspecialchars($rows_test_name); ?></td>
                    </tr>
                    <tr>
                        <th scope="row">Department</th>
                        <td><?php echo htmlspecialchars($rowss_dept_name); ?></td>
                    </tr>
                    <tr>
                        <th scope="row">Test Sequence</th>
                        <td><?php echo htmlspecialchars($row['test_sequence']); ?></td>
                    </tr>
                    <tr>
                        <th scope="row">Test Date</th>
                        <td><?php echo htmlspecialchars($row['test_date']); ?></td>
                    </tr>
                    <tr>
                        <th scope="row">Criteria Used</th>
                        <td><?php echo nl2br(htmlspecialchars($row['criteria_used'])); ?></td>
                    </tr>
                    <tr>
                        <th scope="row">Observed Output</th>
                        <td><?php echo nl2br(htmlspecialchars($row['observed_output'])); ?></td>
                    </tr>
                    <tr>
                        <th scope="row">Expected Output</th>
                        <td><?php echo nl2br(htmlspecialchars($row['expected_output'])); ?></td>
                    </tr>
                    <tr>
                        <th scope="row">Result</th>
                        <td class="<?php echo ($row['result']=='PASS') ? 'text-success' : 'text-danger'; ?>">
                            <?php echo htmlspecialchars($row['result']); ?>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Remarks</th>
                        <td><?php echo nl2br(htmlspecialchars($row['remarks'])); ?></td>
                    </tr>
                    <tr>
                        <th scope="row">Next Action</th>
                        <td><?php echo htmlspecialchars($row['next_action']); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="mt-4 text-start">
            <a href="read.php" class="btn btn-primary">Back to All Test Results</a>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
