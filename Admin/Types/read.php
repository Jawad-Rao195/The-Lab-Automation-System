<?php include 'connection.php';?>
<?php $path = "../"; include '../header.php'; ?>

<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary text-center rounded p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h6 class="mb-0">Test Type List</h6>
            <a href="Create.php" class="btn btn-primary"><i class="fa fa-plus me-2"></i>Add Test Type</a>
        </div>
        <div class="table-responsive">
            <table class="table text-start align-middle table-bordered table-hover mb-0">
                <thead>
                    <tr class="text-white">
                        <th scope="col">ID</th>
                        <th scope="col">Name</th>
                        <th scope="col">Code</th>
                        <th scope="col">Description</th>
                        <th scope="col">Applicable To</th>
                        <th scope="col">Expected Output</th>
                        <th scope="col">Created At</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = mysqli_query($con, "SELECT * FROM test_types");
                    while($row = mysqli_fetch_assoc($result)){
                    ?>
                    <tr>
                        <td><?= $row['test_type_id']; ?></td>
                        <td class="text-white"><?= htmlspecialchars($row['test_type_name']); ?></td>
                        <td><?= htmlspecialchars($row['test_code']); ?></td>
                        <td><?= htmlspecialchars($row['description']); ?></td>
                        <td><?= htmlspecialchars($row['applicable_to']); ?></td>
                        <td><?= htmlspecialchars($row['expected_output']); ?></td>
                        <td><?= $row['created_at']; ?></td>
                        <td>
                            <a class="btn btn-sm btn-primary" href="edit.php?id=<?= $row['test_type_id']; ?>"><i class="fa fa-edit"></i></a>
                            <a class="btn btn-sm btn-danger" href="insert.php?deltbtn=<?= $row['test_type_id']; ?>" onclick="return confirm('Are you sure you want to delete this?');"><i class="fa fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
