<?php
include "Connection.php";
include "header.php";

$name = "";
if(isset($_SESSION['Manufacturer'])){
    $name = $_SESSION['Manufacturer'];
} else {
    header('location: logout.php');
    exit();
}

$query = mysqli_query($conn, "SELECT * FROM users WHERE full_name = '$name'");
$user = mysqli_fetch_assoc($query);

if(!$user){
    die("User not found.");
}
?>

<div class="container-fluid pt-4 px-4">
    <div class="row g-4 justify-content-center">
        <div class="col-sm-12 col-xl-6">
            <div class="bg-secondary rounded h-100 p-4 text-center">
                <img class="rounded-circle mb-4" src="img/user.jpg" alt="" style="width: 120px; height: 120px; border: 4px solid #eb1616;">
                <h4 class="mb-1 text-primary"><?php echo htmlspecialchars($user['full_name']); ?></h4>
                <p class="mb-4 text-white-50">Manufacturer Portfolio</p>
                
                <div class="text-start">
                    <div class="bg-dark rounded p-3 mb-3">
                        <h6 class="text-primary mb-2"><i class="fa fa-envelope me-2"></i>Email Address</h6>
                        <p class="mb-0 text-white"><?php echo htmlspecialchars($user['email']); ?></p>
                    </div>
                    <div class="bg-dark rounded p-3 mb-3">
                        <h6 class="text-primary mb-2"><i class="fa fa-phone me-2"></i>Phone Number</h6>
                        <p class="mb-0 text-white"><?php echo htmlspecialchars($user['phone']); ?></p>
                    </div>
                    <div class="bg-dark rounded p-3 mb-3">
                        <h6 class="text-primary mb-2"><i class="fa fa-briefcase me-2"></i>Role</h6>
                        <p class="mb-0 text-white"><?php echo htmlspecialchars($user['role']); ?></p>
                    </div>
                    <div class="bg-dark rounded p-3">
                        <h6 class="text-primary mb-2"><i class="fa fa-building me-2"></i>Department</h6>
                        <p class="mb-0 text-white"><?php echo htmlspecialchars($user['department']); ?></p>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="index.php" class="btn btn-outline-primary px-4"><i class="fa fa-arrow-left me-2"></i>Back to Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>
