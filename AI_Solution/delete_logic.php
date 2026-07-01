<?php
include('db.php');
include('admin_header.php'); // Keep the professional admin menu

$id = mysqli_real_escape_string($conn, $_GET['id']);
$action = mysqli_real_escape_string($conn, $_GET['action']);

// Initialize variables for the UI
$title = ""; $icon = ""; $color = ""; $message = "";

if ($action == 'trash') {
    $sql = "UPDATE inquiries SET is_deleted = 1 WHERE id = '$id'";
    $title = "Item Archived";
    $icon = "fa-trash-can";
    $color = "text-warning";
    $message = "The inquiry has been moved to the Recycle Bin. You can restore it later if needed.";
} elseif ($action == 'restore') {
    $sql = "UPDATE inquiries SET is_deleted = 0 WHERE id = '$id'";
    $title = "Item Restored";
    $icon = "fa-rotate-left";
    $color = "text-success";
    $message = "The inquiry has been returned to the active database successfully.";
} elseif ($action == 'permanent') {
    $sql = "DELETE FROM inquiries WHERE id = '$id'";
    $title = "Permanently Erased";
    $icon = "fa-fire-flame-curved";
    $color = "text-danger";
    $message = "The record has been permanently removed from the Sunderland HQ servers.";
}

if ($conn->query($sql) === TRUE) {
    ?>
    <!-- PROFESSIONAL STATUS UI -->
    <div class="container d-flex align-items-center justify-content-center" style="min-height: 80vh;">
        <div class="feature-card text-center shadow-lg p-5 animate-fade-in" style="max-width: 500px; border: 1px solid rgba(255,255,255,0.05);">
            <div class="mb-4">
                <i class="fa-solid <?php echo $icon . ' ' . $color; ?>" style="font-size: 5rem; filter: drop-shadow(0 0 15px rgba(255,255,255,0.1));"></i>
            </div>
            <h2 class="fw-bold text-white mb-3"><?php echo $title; ?></h2>
            <p class="text-secondary mb-5">
                <?php echo $message; ?>
            </p>
            
            <div class="d-grid gap-2">
                <a href="dashboard.php" class="btn btn-primary py-3 rounded-pill fw-bold">Return to Dashboard</a>
                <p class="small text-muted mt-2">Database Connection: <span class="text-success">Active</span></p>
            </div>
        </div>
    </div>
    <?php
} else {
    echo "<div class='container mt-5 text-white'>Error: " . $conn->error . "</div>";
}

include('footer.php');
?>