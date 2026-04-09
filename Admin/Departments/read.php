<?php 
include 'connection.php'; 
include 'insert.php'; 
?>
<?php $path = "../"; include '../header.php'; ?>

<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary text-center rounded p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h6 class="mb-0">Test Departments List</h6>
            <a href="create.php" class="btn btn-primary"><i class="fa fa-plus me-2"></i>Add Department</a>
        </div>
        <div class="table-responsive">
            <table class="table text-start align-middle table-bordered table-hover mb-0">
                <thead>
                    <tr class="text-white">
                        <th scope="col">ID</th>
                        <th scope="col">Test Type ID</th>
                        <th scope="col">Department Name</th>
                        <th scope="col">Location</th>
                        <th scope="col">Created At</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = mysqli_query($con, "SELECT * FROM test_departments ORDER BY dept_id DESC");
                    while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <tr>
                        <td><?= $row['dept_id']; ?></td>
                        <td><?= $row['test_type_id']; ?></td>
                        <td class="text-white"><?= htmlspecialchars($row['dept_name']); ?></td>
                        <td><?= htmlspecialchars($row['location']); ?></td>
                        <td><?= $row['created_at']; ?></td>
                        <td>
                            <a class="btn btn-sm btn-primary" href="edit.php?id=<?= $row['dept_id']; ?>"><i class="fa fa-edit"></i></a>
                            <a class="btn btn-sm btn-danger" href="read.php?deltbtn=<?= $row['dept_id']; ?>" onclick="return confirm('Are you sure you want to delete this department?');"><i class="fa fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
