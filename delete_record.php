<?php
require __DIR__ . '/app/bootstrap.php';
require_login();
require_post();

$recordId = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$deleteReason = isset($_POST['delete_reason']) ? trim($_POST['delete_reason']) : '';

$deletedBy = current_username() ?: 'UNKNOWN';

date_default_timezone_set('Europe/Istanbul');
$deletedAt = date('Y-m-d H:i:s');

if ($recordId <= 0) {
    echo '<div class="alert alert-danger text-center">Invalid record ID.</div>';
    header('refresh:2; url=dashboard.php');
    exit;
}

if ($deleteReason === '') {
    echo '<div class="alert alert-warning text-center">Deletion reason is required.</div>';
    header('refresh:2; url=dashboard.php');
    exit;
}

// 1) Mark as deleted (soft delete)
$stmt = $pdo->prepare("
    UPDATE records
    SET
        is_deleted = 1,
        deleted_reason = ?,
        deleted_at = ?,
        deleted_by = ?
    WHERE id = ?
");
$stmt->execute([$deleteReason, $deletedAt, $deletedBy, $recordId]);
$affected = $stmt->rowCount();

// 2) Log deletion event (optional but nice)
if ($affected > 0) {
    $logStmt = $pdo->prepare("
        INSERT INTO record_deletions (record_id, deleted_at, deleted_by, deleted_reason)
        VALUES (?, ?, ?, ?)
    ");
    $logStmt->execute([$recordId, $deletedAt, $deletedBy, $deleteReason]);

    echo '<div class="alert alert-success text-center">Record deleted successfully.</div>';
} else {
    echo '<div class="alert alert-warning text-center">No changes were made (record may not exist).</div>';
}

header('refresh:2; url=dashboard.php');
exit;
