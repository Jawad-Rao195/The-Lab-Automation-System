<?php
include("conact.php");

if (!isset($_GET['id'])) {
    die("Invalid Request");
}

$id = $_GET['id'];

$sql = "SELECT tr.*, u.full_name as tester_name 
        FROM test_results tr 
        LEFT JOIN users u ON tr.tester_id = u.user_id 
        WHERE tr.id='$id'";
$result = mysqli_query($con, $sql);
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
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h6 class="mb-0">Test Result Details</h6>
            <a href="read.php" class="btn btn-primary btn-sm">Back to List</a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered text-white">
                <tr>
                    <th width="30%" class="bg-dark">Test ID</th>
                    <td><?php echo htmlspecialchars($row['test_id']); ?></td>
                </tr>
                <tr>
                    <th class="bg-dark">Product ID</th>
                    <td><?php echo htmlspecialchars($row['product_id']); ?></td>
                </tr>
                <tr>
                    <th class="bg-dark">Tester Name</th>
                    <td class="text-primary fw-bold"><?php echo htmlspecialchars($row['tester_name'] ?? 'Not Assigned'); ?></td>
                </tr>
                <tr>
                    <th class="bg-dark">Test Type</th>
                    <td><?php echo htmlspecialchars($rows_test_name); ?></td>
                </tr>
                <tr>
                    <th class="bg-dark">Department</th>
                    <td><?php echo htmlspecialchars($rowss_dept_name); ?></td>
                </tr>
                <tr>
                    <th class="bg-dark">Test Sequence</th>
                    <td><?php echo htmlspecialchars($row['test_sequence']); ?></td>
                </tr>
                <tr>
                    <th class="bg-dark">Test Date</th>
                    <td><?php echo htmlspecialchars($row['test_date']); ?></td>
                </tr>
                <tr>
                    <th class="bg-dark">Criteria Used</th>
                    <td><?php echo nl2br(htmlspecialchars($row['criteria_used'])); ?></td>
                </tr>
                <tr>
                    <th class="bg-dark">Observed Output</th>
                    <td><?php echo nl2br(htmlspecialchars($row['observed_output'])); ?></td>
                </tr>
                <tr>
                    <th class="bg-dark">Expected Output</th>
                    <td><?php echo nl2br(htmlspecialchars($row['expected_output'])); ?></td>
                </tr>
                <tr>
                    <th class="bg-dark">Result</th>
                    <td>
                        <?php if($row['result'] == "PASS"): ?>
                            <span class="badge bg-success">PASS</span>
                        <?php elseif($row['result'] == "FAIL"): ?>
                            <span class="badge bg-danger">FAIL</span>
                        <?php else: ?>
                            <span class="badge bg-warning text-dark"><?php echo $row['result'] ?: 'Pending'; ?></span>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <th class="bg-dark">Remarks</th>
                    <td><?php echo nl2br(htmlspecialchars($row['remarks'])); ?></td>
                </tr>
                <tr>
                    <th class="bg-dark">Next Action</th>
                    <td><span class="text-primary"><?php echo htmlspecialchars($row['next_action']); ?></span></td>
                </tr>
            </table>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
