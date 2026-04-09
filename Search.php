<?php
include 'Connection.php';

$where_clauses = ["1=1"];

if (isset($_GET['search'])) {
    // Smart Search for Product ID or Test ID
    if (!empty($_GET['smart_query'])) {
        $q = mysqli_real_escape_string($conn, $_GET['smart_query']);
        $where_clauses[] = "(tr.product_id LIKE '%$q%' OR tr.test_id LIKE '%$q%' OR p.product_name LIKE '%$q%')";
    }
    
    // Primary Filters
    if (!empty($_GET['category_id'])) {
        $category_id = intval($_GET['category_id']);
        $where_clauses[] = "p.category_id = $category_id";
    }
    if (!empty($_GET['result'])) {
        $result_val = mysqli_real_escape_string($conn, $_GET['result']);
        $where_clauses[] = "tr.result = '$result_val'";
    }

    // Advanced Filters (Optional)
    if (!empty($_GET['test_type_id'])) {
        $test_type_id = intval($_GET['test_type_id']);
        $where_clauses[] = "tr.test_type_id = $test_type_id";
    }
    if (!empty($_GET['status'])) {
        $status = mysqli_real_escape_string($conn, $_GET['status']);
        $where_clauses[] = "p.current_status = '$status'";
    }
    if (!empty($_GET['tester_id'])) {
        $tester_id = intval($_GET['tester_id']);
        $where_clauses[] = "tr.tester_id = $tester_id";
    }
    if (!empty($_GET['date_from']) && !empty($_GET['date_to'])) {
        $from = mysqli_real_escape_string($conn, $_GET['date_from']);
        $to = mysqli_real_escape_string($conn, $_GET['date_to']);
        $where_clauses[] = "tr.test_date BETWEEN '$from' AND '$to'";
    }
}

$where_sql = implode(" AND ", $where_clauses);

$query = "SELECT tr.*, p.product_name, p.current_status, c.category_name, tt.test_type_name, u.full_name as tester_name 
          FROM test_results tr
          JOIN products p ON tr.product_id = p.product_id
          JOIN product_categories c ON p.category_id = c.id
          JOIN test_types tt ON tr.test_type_id = tt.test_type_id
          LEFT JOIN users u ON tr.tester_id = u.user_id
          WHERE $where_sql
          ORDER BY tr.test_date DESC";

$results = mysqli_query($conn, $query);
?>

<?php $path = ""; include 'header.php'; ?>

<div class="container-fluid pt-4 px-4">
    <div class="bg-secondary rounded p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h6 class="mb-0">Search System</h6>
        </div>

        <form method="GET" class="mb-4">
            <input type="hidden" name="search" value="1">
            
            <!-- Quick Filters -->
            <div class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small text-muted">Smart Search (ID, Code, or Name)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-dark border-0 text-primary"><i class="fa fa-search"></i></span>
                        <input type="text" name="smart_query" class="form-control bg-dark text-white border-0" placeholder="Type here..." value="<?php echo @$_GET['smart_query']; ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">Category</label>
                    <select name="category_id" class="form-select bg-dark text-white border-0">
                        <option value="">All Categories</option>
                        <?php
                        $cats = mysqli_query($conn, "SELECT * FROM product_categories");
                        while($c = mysqli_fetch_assoc($cats)) {
                            $sel = (@$_GET['category_id'] == $c['id']) ? "selected" : "";
                            echo "<option value='{$c['id']}' $sel>{$c['category_name']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">Result</label>
                    <select name="result" class="form-select bg-dark text-white border-0">
                        <option value="">All</option>
                        <option value="PASS" <?php if(@$_GET['result']=="PASS") echo "selected"; ?>>PASS</option>
                        <option value="FAIL" <?php if(@$_GET['result']=="FAIL") echo "selected"; ?>>FAIL</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Search</button>
                </div>
            </div>

            <!-- Advanced Toggle -->
            <div class="mt-3">
                <a class="text-primary small text-decoration-none" style="cursor: pointer;" data-bs-toggle="collapse" href="#advancedFilters">
                    <i class="fa fa-sliders-h me-1"></i> Advanced Filters
                </a>
            </div>

            <div class="collapse <?php if(!empty($_GET['date_from']) || !empty($_GET['status'])) echo 'show'; ?>" id="advancedFilters">
                <div class="row g-3 mt-1 pb-3 border-bottom border-dark">
                    <div class="col-md-3">
                        <label class="form-label small text-muted">Test Type</label>
                        <select name="test_type_id" class="form-select form-select-sm bg-dark text-white border-0">
                            <option value="">All</option>
                            <?php
                            $types = mysqli_query($conn, "SELECT * FROM test_types");
                            while($t = mysqli_fetch_assoc($types)) {
                                $sel = (@$_GET['test_type_id'] == $t['test_type_id']) ? "selected" : "";
                                echo "<option value='{$t['test_type_id']}' $sel>{$t['test_type_name']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small text-muted">Product Status</label>
                        <select name="status" class="form-select form-select-sm bg-dark text-white border-0">
                            <option value="">All</option>
                            <option value="Active" <?php if(@$_GET['status']=="Active") echo "selected"; ?>>Active</option>
                            <option value="In Production" <?php if(@$_GET['status']=="In Production") echo "selected"; ?>>In Production</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small text-muted">From</label>
                        <input type="date" name="date_from" class="form-control form-control-sm bg-dark text-white border-0" value="<?php echo @$_GET['date_from']; ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small text-muted">To</label>
                        <input type="date" name="date_to" class="form-control form-control-sm bg-dark text-white border-0" value="<?php echo @$_GET['date_to']; ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small text-muted">Tester</label>
                        <select name="tester_id" class="form-select form-select-sm bg-dark text-white border-0">
                            <option value="">All</option>
                            <?php
                            $testers = mysqli_query($conn, "SELECT * FROM users WHERE role='Tester'");
                            while($u = mysqli_fetch_assoc($testers)) {
                                $sel = (@$_GET['tester_id'] == $u['user_id']) ? "selected" : "";
                                echo "<option value='{$u['user_id']}' $sel>{$u['full_name']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
            </div>
        </form>

        <div class="table-responsive mt-2">
            <table class="table text-start align-middle table-bordered table-hover mb-0">
                <thead>
                    <tr class="text-white">
                        <th>Date</th>
                        <th>Code</th>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Result</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($results) > 0): ?>
                        <?php while($r = mysqli_fetch_assoc($results)): ?>
                            <tr>
                                <td><?php echo date('d M y', strtotime($r['test_date'])); ?></td>
                                <td class="text-primary small"><?php echo $r['test_id']; ?></td>
                                <td>
                                    <h6 class="mb-0 small text-white"><?php echo $r['product_name']; ?></h6>
                                    <small class="text-muted"><?php echo $r['product_id']; ?></small>
                                </td>
                                <td class="small"><?php echo $r['category_name']; ?></td>
                                <td>
                                    <?php if($r['result'] == "PASS"): ?>
                                        <span class="badge bg-success">PASS</span>
                                    <?php elseif($r['result'] == "FAIL"): ?>
                                        <span class="badge bg-danger">FAIL</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a class="btn btn-sm btn-outline-primary" href="details.php?id=<?php echo $r['id']; ?>"><i class="fa fa-eye"></i></a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="fa fa-search-minus fa-3x text-muted mb-3"></i><br>
                                No matching records found. Try different filters.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
