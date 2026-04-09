<?php $path = "../"; include '../header.php'; ?>

<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary text-center rounded p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h6 class="mb-0">Product Categories</h6>
            <a href="Create.php" class="btn btn-primary"><i class="fa fa-plus me-2"></i>Create New Category</a>
        </div>
        <div class="table-responsive">
            <table class="table text-start align-middle table-bordered table-hover mb-0">
                <thead>
                    <tr class="text-white">
                        <th scope="col">S#</th>
                        <th scope="col">Category Name</th>
                        <th scope="col">Description</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        include "dbconnect.php";
                        $sno = 1;
                        $query = "SELECT * FROM product_categories";
                        $std = mysqli_query($conn,$query);
                        while($row = mysqli_fetch_assoc($std)){
                    ?>
                    <tr>
                        <td><?php echo $sno; ?></td>
                        <td class="text-white"><?php echo htmlspecialchars($row['category_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['description']); ?></td>
                        <td>
                            <a class="btn btn-sm btn-primary" href="./Edit.php?editbtn=<?php echo $row['id'] ?>"><i class="fa fa-edit"></i></a>
                            <a class="btn btn-sm btn-danger" onclick="return confirm('Are you Sure!')" href="codes.php?deltbtn=<?php echo $row['id'] ?>"><i class="fa fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php
                        $sno++;
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
