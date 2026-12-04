<?php
/**
 * advanced_search.php
 * Provides dynamic filtering capabilities for records using PDO.
 */

require __DIR__ . '/app/bootstrap.php';

// Access Control
require_admin();

// 1. Initialize Filtering logic
$conditions = [];
$params = [];

/**
 * Helper function to build dynamic SQL conditions
 */
function addSearchCondition(&$conditions, &$params, $field, $value, $isLike = false) {
    if ($value !== '' && $value !== null) {
        if ($isLike) {
            $conditions[] = "$field LIKE ?";
            $params[] = "%$value%";
        } else {
            $conditions[] = "$field = ?";
            $params[] = $value;
        }
    }
}

// 2. Collect and sanitize inputs
$firstName  = trim($_GET['first_name'] ?? '');
$lastName   = trim($_GET['last_name'] ?? '');
$gender      = trim($_GET['gender'] ?? '');
$fileNo     = trim($_GET['file_no'] ?? '');
$nationalId = trim($_GET['national_id'] ?? '');
$department  = trim($_GET['department'] ?? '');
$category    = trim($_GET['category'] ?? '');

// Never list soft-deleted records
$conditions[] = "is_deleted = 0";

// 3. Map inputs to database columns
addSearchCondition($conditions, $params, 'first_name',  $firstName,  true);
addSearchCondition($conditions, $params, 'last_name',   $lastName,   true);
addSearchCondition($conditions, $params, 'gender',      $gender);
addSearchCondition($conditions, $params, 'file_no',     $fileNo);
addSearchCondition($conditions, $params, 'national_id', $nationalId);
addSearchCondition($conditions, $params, 'department',  $department);
addSearchCondition($conditions, $params, 'category',    $category);

// 4. Build the final SQL query
$sql = "SELECT * FROM records";
if (!empty($conditions)) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}
$sql .= " ORDER BY id DESC";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $results = $stmt->fetchAll();
} catch (PDOException $e) {
    // Do not expose database details to the browser
    die("Search error: could not run the search.");
}

$isSearch = $firstName !== '' || $lastName !== '' || $gender !== '' || $fileNo !== ''
         || $nationalId !== '' || $department !== '' || $category !== '';

function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function selected(string $current, string $option): string {
    return $current === $option ? ' selected' : '';
}

$categories = ['NORMAL' => 'Normal', 'EX_ENTRY' => 'Ex Entry', 'LEGAL_CASE' => 'Legal Case', 'FETUS' => 'Fetus'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Results - Record Manager</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <style>
        .cancelled { background-color: #f8d7da !important; text-decoration: line-through; }
        .has-file { border-left: 5px solid #28a745; }
    </style>
</head>
<body class="p-4">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Advanced Search</h2>
            <a href="dashboard.php" class="btn btn-secondary btn-sm">Back to Dashboard</a>
        </div>

        <form method="GET" action="advanced_search.php" class="card card-body mb-4">
            <div class="form-row">
                <div class="form-group col-md-3">
                    <label for="first_name">First name</label>
                    <input type="text" class="form-control" id="first_name" name="first_name" value="<?= e($firstName) ?>" placeholder="Contains...">
                </div>
                <div class="form-group col-md-3">
                    <label for="last_name">Last name</label>
                    <input type="text" class="form-control" id="last_name" name="last_name" value="<?= e($lastName) ?>" placeholder="Contains...">
                </div>
                <div class="form-group col-md-3">
                    <label for="file_no">File No</label>
                    <input type="text" class="form-control" id="file_no" name="file_no" value="<?= e($fileNo) ?>" placeholder="Exact match">
                </div>
                <div class="form-group col-md-3">
                    <label for="national_id">National ID</label>
                    <input type="text" class="form-control" id="national_id" name="national_id" value="<?= e($nationalId) ?>" placeholder="Exact match">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-3">
                    <label for="department">Department</label>
                    <input type="text" class="form-control" id="department" name="department" value="<?= e($department) ?>" placeholder="Exact match">
                </div>
                <div class="form-group col-md-3">
                    <label for="gender">Gender</label>
                    <select class="form-control" id="gender" name="gender">
                        <option value="">Any</option>
                        <option value="M"<?= selected($gender, 'M') ?>>Male</option>
                        <option value="F"<?= selected($gender, 'F') ?>>Female</option>
                    </select>
                </div>
                <div class="form-group col-md-3">
                    <label for="category">Category</label>
                    <select class="form-control" id="category" name="category">
                        <option value="">Any</option>
                        <?php foreach ($categories as $value => $label): ?>
                            <option value="<?= e($value) ?>"<?= selected($category, $value) ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary mr-2">Search</button>
                    <a href="advanced_search.php" class="btn btn-outline-secondary">Clear</a>
                </div>
            </div>
        </form>

        <h5 class="mb-3"><?= $isSearch ? 'Search results' : 'All records' ?> (<?= count($results) ?>)</h5>

        <div class="table-responsive">
            <table class="table table-bordered table-hover table-sm">
                <thead class="thead-dark">
                    <tr>
                        <th>ID</th>
                        <th>File No</th>
                        <th>National ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Gender</th>
                        <th>DOB</th>
                        <th>DOD</th>
                        <th>Mother Name</th>
                        <th>Father Name</th>
                        <th>Department</th>
                        <th>Category</th>
                        <th>File</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($results) > 0): ?>
                        <?php foreach ($results as $row): 
                            $rowClass = ($row['cancelled'] ?? 0) ? 'cancelled' : (($row['has_file'] ?? 0) ? 'has-file' : '');
                        ?>
                        <tr class="<?= $rowClass ?>">
                            <td><?= (int)$row['id'] ?></td>
                            <td><?= htmlspecialchars($row['file_no'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['national_id'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['first_name'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['last_name'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['gender'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['date_of_birth'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['date_of_death'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['mother_name'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['father_name'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['department'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['category'] ?? '') ?></td>
                            <td><?= ($row['has_file'] ?? 0) ? '<span class="badge badge-success">Yes</span>' : 'No' ?></td>
                            <td>
                                <?php if ($row['cancelled'] ?? 0): ?>
                                    <span class="badge badge-danger">Cancelled</span>
                                <?php else: ?>
                                    <span class="badge badge-info">Active</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="14" class="text-center">No records found matching your criteria.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>