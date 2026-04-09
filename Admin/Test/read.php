<?php
include("../Connection.php");

$sql = "SELECT * FROM test_results WHERE result='pending' ORDER BY test_date DESC";
$result = mysqli_query($conn, $sql);
?>

<?php $path = "../"; include '../header.php'; ?>

<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary text-center rounded p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h6 class="mb-0">Pending Products for Testing</h6>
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
                    $sno = 1;
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            // Fetch Test Type safely
                            $test_type_id = $row['test_type_id'] ?? 0;
                            $rows_test_name = 'Unknown';
                            if ($test_type_id) {
                                $testquery = mysqli_query($conn, "SELECT * FROM test_types WHERE test_type_id = $test_type_id");
                                if ($testquery && mysqli_num_rows($testquery) > 0) {
                                    $tdata = mysqli_fetch_assoc($testquery);
                                    $rows_test_name = $tdata['test_type_name'];
                                }
                            }

                            // Fetch Department safely
                            $dept_id = $row['dept_id'] ?? 0;
                            $rowss_dept_name = 'Unknown';
                            if ($dept_id) {
                                $deptquery = mysqli_query($conn, "SELECT * FROM test_departments WHERE dept_id = $dept_id");
                                if ($deptquery && mysqli_num_rows($deptquery) > 0) {
                                    $ddata = mysqli_fetch_assoc($deptquery);
                                    $rowss_dept_name = $ddata['dept_name'];
                                }
                            }
                    ?>
                    <tr>
                        <td><?php echo $sno; ?></td>
                        <td><?php echo htmlspecialchars($row['test_id']); ?></td>
                        <td><?php echo htmlspecialchars($row['product_id']); ?></td>
                        <td><?php echo htmlspecialchars($rows_test_name); ?></td>
                        <td><?php echo htmlspecialchars($rowss_dept_name); ?></td>
                        <td><?php echo htmlspecialchars($row['test_sequence']); ?></td>
                        <td><?php echo htmlspecialchars($row['test_date']); ?></td>
                        <td>
                            <a class="btn btn-sm btn-primary" href="details.php?id=<?php echo $row['id']; ?>">View</a>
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

<?php include '../footer.php'; ?>
