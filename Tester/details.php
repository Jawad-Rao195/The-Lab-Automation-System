<?php
include "header.php"; // Sidebar aur Navbar
include("./Test/conact.php"); // DB Connection

if (!isset($_GET['id'])) {
    echo "<script>window.location.href='Approved.php';</script>";
    exit();
}

$id = mysqli_real_escape_string($con, $_GET['id']);
$result = mysqli_query($con, "SELECT * FROM test_results WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("<div class='container-fluid pt-4 px-4'><div class='alert alert-danger'>Record Not Found</div></div>");
}

// Fetch Test Type safely
$rows_test_name = 'Unknown';
if (!empty($row['test_type_id'])) {
    $t_id = $row['test_type_id'];
    $testquery = mysqli_query($con, "SELECT * FROM test_types WHERE test_type_id = $t_id");
    if ($testquery && mysqli_num_rows($testquery) > 0) {
        $t_data = mysqli_fetch_assoc($testquery);
        $rows_test_name = $t_data['test_type_name'];
    }
}

// Fetch Department safely
$rowss_dept_name = 'Unknown';
if (!empty($row['dept_id'])) {
    $d_id = $row['dept_id'];
    $deptquery = mysqli_query($con, "SELECT * FROM test_departments WHERE dept_id = $d_id");
    if ($deptquery && mysqli_num_rows($deptquery) > 0) {
        $d_data = mysqli_fetch_assoc($deptquery);
        $rowss_dept_name = $d_data['dept_name'];
    }
}
?>

<div class="container-fluid pt-4 px-4">
    <div class="row g-4 justify-content-center">
        <div class="col-sm-12 col-xl-10">
            <div class="bg-secondary rounded h-100 p-4">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h6 class="mb-0 text-primary"><i class="fa fa-check-circle me-2"></i>Approved Test Details</h6>
                    <span class="badge bg-success px-3 py-2">Approved Status</span>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover text-white">
                        <tbody>
                            <tr>
                                <th scope="row" class="text-primary" style="width: 30%;">Test ID</th>
                                <td><?php echo htmlspecialchars($row['test_id']); ?></td>
                            </tr>
                            <tr>
                                <th scope="row" class="text-primary">Product ID</th>
                                <td><?php echo htmlspecialchars($row['product_id']); ?></td>
                            </tr>
                            <tr>
                                <th scope="row" class="text-primary">Test Type</th>
                                <td><?php echo htmlspecialchars($rows_test_name); ?></td>
                            </tr>
                            <tr>
                                <th scope="row" class="text-primary">Department</th>
                                <td><?php echo htmlspecialchars($rowss_dept_name); ?></td>
                            </tr>
                            <tr>
                                <th scope="row" class="text-primary">Test Sequence</th>
                                <td><?php echo htmlspecialchars($row['test_sequence']); ?></td>
                            </tr>
                            <tr>
                                <th scope="row" class="text-primary">Test Date</th>
                                <td><?php echo htmlspecialchars($row['test_date']); ?></td>
                            </tr>
                            <tr class="bg-dark">
                                <th scope="row" class="text-primary">Criteria Used</th>
                                <td><?php echo nl2br(htmlspecialchars($row['criteria_used'])); ?></td>
                            </tr>
                            <tr>
                                <th scope="row" class="text-primary">Observed Output</th>
                                <td><?php echo nl2br(htmlspecialchars($row['observed_output'])); ?></td>
                            </tr>
                            <tr>
                                <th scope="row" class="text-primary">Expected Output</th>
                                <td><?php echo nl2br(htmlspecialchars($row['expected_output'])); ?></td>
                            </tr>
                            <tr>
                                <th scope="row" class="text-primary">Final Result</th>
                                <td>
                                    <b class="<?php echo ($row['result']=='PASS') ? 'text-success' : 'text-danger'; ?>">
                                        <?php echo htmlspecialchars($row['result']); ?>
                                    </b>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row" class="text-primary">Remarks</th>
                                <td><?php echo nl2br(htmlspecialchars($row['remarks'])); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 border-top pt-4 d-flex justify-content-center">
                    <a href="Approved.php" class="btn btn-outline-primary m-2">
                        <i class="fa fa-arrow-left me-2"></i>Back to Approved List
                    </a>
                    <button onclick="window.print()" class="btn btn-primary m-2">
                        <i class="fa fa-print me-2"></i>Print Certificate
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>
