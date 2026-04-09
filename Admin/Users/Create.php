<?php
include 'Connection.php';
if(isset($_POST['send'])){
    $fullname = $_POST['full_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];
    $phone = $_POST['phone'];
    $department = $_POST['department'];

    $query = "INSERT INTO users (full_name, email, password, role, phone, department, created_at) VALUES ('$fullname','$email','$password','$role','$phone','$department', NOW())";
    if(mysqli_query($con,$query)){
        echo "<script>alert('SignUp Successfully'); window.location.href='Read.php';</script>";
    }
}
?>

<?php $path = "../"; include '../header.php'; ?>

<div class="container-fluid pt-4 px-4">
    <div class="row g-4 justify-content-center">
        <div class="col-sm-12 col-xl-6">
            <div class="bg-secondary rounded h-100 p-4">
                <h6 class="mb-4 text-primary"><i class="fa fa-user-plus me-2"></i>Create New User</h6>
                <form method="POST" action="" autocomplete="off">
                    <div class="mb-3">
                        <label class="form-label text-white">Full Name</label>
                        <input type="text" name="full_name" placeholder="Enter Full Name" class="form-control bg-dark text-white border-0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-white">Email</label>
                        <input type="email" name="email" placeholder="Enter Email" class="form-control bg-dark text-white border-0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-white">Password</label>
                        <input type="password" name="password" placeholder="Enter Password" class="form-control bg-dark text-white border-0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-white">Role</label>
                        <select name="role" class="form-select bg-dark text-white border-0" required>
                            <option value="">Select Role</option>
                            <option value="Manufacturer">Manufacturer</option>
                            <option value="Tester">Tester</option>
                            <option value="CPRI">CPRI</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-white">Department</label>
                        <input type="text" name="department" placeholder="Enter Department" class="form-control bg-dark text-white border-0">
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-white">Phone</label>
                        <input type="text" name="phone" placeholder="Enter Phone" class="form-control bg-dark text-white border-0">
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" name="send" class="btn btn-primary"><i class="fa fa-save me-2"></i>Register User</button>
                        <a href="Read.php" class="btn btn-outline-light">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
