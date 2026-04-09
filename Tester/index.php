<?php
    include "Connection.php";
    include "header.php";

    $query1 = mysqli_query($conn,"SELECT * FROM test_results WHERE next_action='Rejected'");
    $reject = mysqli_num_rows($query1);

    $query2 = mysqli_query($conn,"SELECT * FROM test_results WHERE next_action='Approved'");
    $approve = mysqli_num_rows($query2);

    $query3 = mysqli_query($conn,"SELECT * FROM test_results WHERE next_action='send_for_remaking'");
    $pending = mysqli_num_rows($query3);

    $query4 = mysqli_query($conn,"SELECT * FROM products");
    $product = mysqli_num_rows($query4);
?>

            <!-- Sale & Revenue Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="row g-4">
                    <div class="col-sm-6 col-xl-3">
                        <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4">
                            <i class="fa fa-boxes fa-3x text-primary"></i>
                            <div class="ms-3">
                                <p class="mb-2">Total Products</p>
                                <h6 class="mb-0"><?php echo $product ?></h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4">
                            <i class="fa fa-hourglass-half fa-3x text-primary"></i>
                            <div class="ms-3">
                                <p class="mb-2">Pending</p>
                                <h6 class="mb-0"><?php echo $pending ?></h6>
                                
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4">
                            <i class="fa fa-check-circle fa-3x text-primary"></i>
                            <div class="ms-3">
                                <p class="mb-2">Approved</p>
                                                                <h6 class="mb-0"><?php echo $approve ?></h6>

                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4">
                            <i class="fa fa-times-circle fa-3x text-primary"></i>
                            <div class="ms-3">
                                <p class="mb-2">Rejected</p>
                                <h6 class="mb-0"><?php echo $reject ?></h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Sale & Revenue End -->

            <!-- Recent Sales Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="bg-secondary text-center rounded p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h6 class="mb-0">Recent Activities</h6>
                        <a href="./Test/read.php">Show All</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table text-start align-middle table-bordered table-hover mb-0">
                            <thead>
                                <tr class="text-white">
                                    <th scope="col">S#</th>
                                    <th scope="col">Test ID</th>
                                    <th scope="col">Product ID</th>
                                    <th scope="col">Test Sequence</th>
                                    <th scope="col">Test Date</th>
                                    <th scope="col">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $sno = 1;
                                    $query = "SELECT * FROM test_results WHERE result='PASS' OR result='FAIL'";
                                    $record = mysqli_query($conn,$query);
                                    while($row = mysqli_fetch_assoc($record)){

                                    
                                ?>
                                <tr>
                                    <td><?php echo $sno ?></td>
                                    <td><?php echo $row['test_id'] ?></td>
                                    <td><?php echo $row['product_id'] ?></td>
                                    <td><?php echo $row['test_sequence'] ?></td>
                                    <td><?php echo $row['test_date'] ?></td>
                                    <td><?php echo $row['next_action'] ?></td>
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
            <!-- Recent Sales End -->


            <!-- Widgets Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="row g-4">

                    <div class="col-sm-12 col-md-12 col-xl-12">
                        <div class="h-100 bg-secondary rounded p-4">
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <h6 class="mb-0">Calender</h6>
                                
                            </div>
                            <div id="calender"></div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Widgets End -->
<?php include "footer.php" ?>
