<?php
include("conact.php");
// session_start();

if (isset($_POST['submit'])) {
    $id = $_GET['id'];
    $testerid = $_SESSION['TesterId'];
    $criteria_used = $_POST['criteria_used'];
    $observed_output = $_POST['observed_output'];
    $expected_output = $_POST['expected_output'];
    $remarks = $_POST['remarks'];

    $sql = "UPDATE test_results SET tester_id='$testerid', criteria_used='$criteria_used', observed_output='$observed_output',next_action='Approved', expected_output='$expected_output', result='PASS', remarks='$remarks' WHERE id=$id";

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
        <h6 class="mb-4">Tester Remarks (Pass)</h6>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Criteria Used:</label>
                <textarea name="criteria_used" class="form-control bg-dark text-white border-0" rows="3"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Observed Output:</label>
                <textarea name="observed_output" class="form-control bg-dark text-white border-0" rows="3"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Expected Output:</label>
                <textarea name="expected_output" class="form-control bg-dark text-white border-0" rows="3"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Remarks:</label>
                <textarea name="remarks" class="form-control bg-dark text-white border-0" rows="3"></textarea>
            </div>

            <button type="submit" name="submit" class="btn btn-primary">Save Data</button>
            <a href="read.php" class="btn btn-outline-primary ms-2">Cancel</a>
        </form>
    </div>
</div>

<?php include '../footer.php'; ?>
