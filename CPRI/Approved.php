<?php
include("./Test/conact.php");

$sql = "SELECT * FROM test_results WHERE next_action='send_for_remaking' ORDER BY test_date DESC";
$result = mysqli_query($con, $sql);
?>

<?php include 'header.php'; ?>

<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary text-center rounded p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h6 class="mb-0">Approved Products</h6>
        </div>
        <div class="table-responsive">
            <table class="table text-start align-middle table-bordered table-hover mb-0">
                <thead>
                    <tr class="text-white">
                        <th scope="col">S#</th>
                        <th scope="col">Test ID</th>
                        <th scope="col">Product ID</th>
                        <th scope="col">Test Type</th>
                        <th scope="col">Department</th>
                        <th scope="col">Sequence</th>
                        <th scope="col">Test Date</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sno=1;
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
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
                    <tr>
                        <td><?php echo $sno; ?></td>
                        <td><?php echo $row['test_id']; ?></td>
                        <td><?php echo $row['product_id']; ?></td>
                        <td><?php echo $rows_test_name; ?></td>
                        <td><?php echo $rowss_dept_name; ?></td>
                        <td><?php echo $row['test_sequence']; ?></td>
                        <td><?php echo $row['test_date']; ?></td>
                        <td>
                            <a class="btn btn-sm btn-primary" href="./Test/details.php?id=<?php echo $row['id']; ?>">View</a>
                        </td>
                    </tr>
                    <?php
                            $sno++;
                        }
                    } else {
                        echo "<tr><td colspan='8'>No records found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>