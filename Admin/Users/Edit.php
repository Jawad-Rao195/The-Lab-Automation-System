<?php
include "connection.php";
if(isset($_GET['editbtn'])){
    $id = $_GET['editbtn'];
    $query = "SELECT * FROM users WHERE user_id=$id";
    $student = mysqli_query($con,$query);
    $row = mysqli_fetch_assoc($student);
}

if(isset($_GET['deltbtn'])){
    $id = $_GET['deltbtn'];
    $que = "DELETE FROM users WHERE user_id=$id"; 
    if(mysqli_query($con,$que)){
        echo "<script>alert('Data Delete Successfully'); window.location.href='Read.php';</script>";
    }
}

if(isset($_POST['update'])){
    $fullname = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $department = $_POST['department'];
    $id = $_POST['user_id'];

    $updatequery = "UPDATE users SET full_Name='$fullname', email='$email', phone='$phone', department='$department' WHERE user_id=$id";

    if(mysqli_query($con,$updatequery)){
        echo "<script>alert('Data Updated Successfully'); window.location.href='Read.php';</script>";
    }
}
?>
<?php $path = "../"; include '../header.php'; ?>

<div class="container-fluid pt-4 px-4">
    <div class="row g-4 justify-content-center">
        <div class="col-sm-12 col-xl-6">
            <div class="bg-secondary rounded h-100 p-4">
                <h6 class="mb-4 text-primary"><i class="fa fa-user-edit me-2"></i>Edit User Profile</h6>
                <form method="POST" action="" autocomplete="off">
                    <input type="hidden" value="<?php echo $id; ?>" name="user_id">  

                    <div class="mb-3">
                        <label class="form-label text-white">Full Name</label>
                        <input type="text" name="full_name" value="<?php echo htmlspecialchars($row['full_name']); ?>" class="form-control bg-dark text-white border-0" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-white">Email</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>" class="form-control bg-dark text-white border-0" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-white">Phone</label>
                        <input type="text" name="phone" value="<?php echo htmlspecialchars($row['phone']); ?>" class="form-control bg-dark text-white border-0">
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-white">Department</label>
                        <input type="text" name="department" value="<?php echo htmlspecialchars($row['department']); ?>" class="form-control bg-dark text-white border-0">
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" name="update" class="btn btn-primary"><i class="fa fa-save me-2"></i>Update User</button>
                        <a href="Read.php" class="btn btn-outline-light">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
