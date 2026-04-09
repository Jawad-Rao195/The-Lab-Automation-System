<?php $path = "../"; include '../header.php'; ?>

<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary text-center rounded p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h6 class="mb-0">Users Management</h6>
            <a href="Create.php" class="btn btn-primary"><i class="fa fa-user-plus me-2"></i>Add User</a>
        </div>
        <div class="table-responsive">
            <table class="table text-start align-middle table-bordered table-hover mb-0">
                <thead>
                    <tr class="text-white">
                        <th scope="col">Full Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Phone</th>
                        <th scope="col">Role</th>
                        <th scope="col">Department</th>
                        <th scope="col">Created At</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        include "Connection.php";
                        $query = "SELECT * FROM users";
                        $std = mysqli_query($con,$query);
                        while($row = mysqli_fetch_assoc($std)){
                    ?>
                    <tr>
                        <td class="text-white"><?php echo htmlspecialchars($row['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td><span class="badge bg-info"><?php echo htmlspecialchars($row['role']); ?></span></td>
                        <td><?php echo htmlspecialchars($row['department']); ?></td>
                        <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                        <td>
                            <a class="btn btn-sm btn-primary" href="./Edit.php?editbtn=<?php echo $row['user_id']; ?>"><i class="fa fa-edit"></i></a>
                            <a class="btn btn-sm btn-danger" onclick="return confirm('Are you Sure?')" href="Edit.php?deltbtn=<?php echo $row['user_id']; ?>"><i class="fa fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
