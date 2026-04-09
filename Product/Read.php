<?php
include 'Connection.php';

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// DELETE LOGIC
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM products WHERE id=$id");
    header("Location: Read.php");
}

// FETCH DATA
$result = mysqli_query($conn, "SELECT * FROM products");


$message = "";
if (isset($_SESSION['success_msg'])) {
    $message = "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                    <strong>Success!</strong> ".$_SESSION['success_msg']."
                    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                </div>";
    unset($_SESSION['success_msg']);
}
?>

<?php $path = "../"; include '../header.php'; ?>
<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary text-center rounded p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h6 class="mb-0">All Products</h6>
            <a href="Create.php" class="btn btn-sm btn-primary">Add New Product</a>
        </div>

        <div class="table-responsive">

        <?php echo $message; ?>

            <table class="table text-start align-middle table-bordered table-hover mb-0">
                <thead>
                    <tr class="text-white">
                        <th>ID</th>
                        <th>Product ID</th>
                        <th>Name</th>
                        <th>Code</th>
                        <th>Status</th>
                        <th>Manufactured Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>

                <?php while($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['product_id']; ?></td>
                        <td><?php echo $row['product_name']; ?></td>
                        <td><?php echo $row['product_code']; ?></td>
                        <td><?php echo $row['current_status']; ?></td>
                        <td><?php echo $row['manufactured_date']; ?></td>
                        <td>
                            <a href="Edit.php?id=<?php echo $row['id']; ?>" 
                               class="btn btn-warning btn-sm">Edit</a>

                            <a href="Read.php?delete=<?php echo $row['id']; ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Are you sure you want to delete?');">
                               Delete
                            </a>
                        </td>
                    </tr>

                <?php } ?>

                </tbody>
            </table>

        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
