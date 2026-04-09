<?php
include("conact.php");
session_start();

if (isset($_POST['submit'])) {
    $id = $_GET['id'];
    $testerid = $_SESSION['TesterId'];

    $remarks = $_POST['remarks'];

    $sql = "UPDATE test_results SET tester_id='$testerid', result='FAIL', next_action='Rejected', remarks='$remarks' WHERE id=$id";

    if (mysqli_query($con, $sql)) {
       echo "
                    <script>
                        alert('Remarks Added Successfully')
                        window.location.href='./read.php'
                    </script>
                ";
    }
}
?>

<?php $path = "../"; include '../header.php'; ?>

<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary rounded p-4">
        <h6 class="mb-4">Tester Remarks (Fail)</h6>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Remarks:</label>
                <textarea name="remarks" class="form-control bg-dark text-white border-0" rows="5"></textarea>
            </div>

            <button type="submit" name="submit" class="btn btn-danger">Save Data</button>
            <a href="read.php" class="btn btn-outline-primary ms-2">Cancel</a>
        </form>
    </div>
</div>

<?php include '../footer.php'; ?>
