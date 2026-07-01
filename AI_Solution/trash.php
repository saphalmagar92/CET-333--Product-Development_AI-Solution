<?php 
include('db.php');
session_start();

// Check if authorized
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

include('admin_header.php'); 
// ... (rest of your trash.php code) ...


$deleted_data = $conn->query("SELECT * FROM inquiries WHERE is_deleted = 1 ORDER BY id DESC");
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-warning fw-bold"><i class="fa-solid fa-trash-can me-2"></i> Recycle Bin</h2>
        <a href="dashboard.php" class="btn btn-outline-light btn-sm rounded-pill">Back to Dashboard</a>
    </div>

    <div class="feature-card p-0 border-0 shadow-lg overflow-hidden" style="background: #0f172a; border: 1px solid rgba(255,255,255,0.05);">
        <table class="table table-dark mb-0">
            <thead>
                <tr>
                    <th class="p-3 text-secondary">CUSTOMER</th>
                    <th class="p-3 text-secondary">REASON/DETAILS</th>
                    <th class="p-3 text-secondary text-end">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $deleted_data->fetch_assoc()): ?>
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                    <td class="p-3">
                        <div class="text-white fw-bold"><?php echo $row['customer_name']; ?></div>
                        <div class="small text-muted"><?php echo $row['email']; ?></div>
                    </td>
                    <td class="p-3 small text-secondary"><?php echo $row['job_details']; ?></td>
                    <td class="p-3 text-end">
                        <!-- Restore Button -->
                        <a href="delete_logic.php?id=<?php echo $row['id']; ?>&action=restore" class="btn btn-sm btn-success rounded-pill px-3 me-2">
                            <i class="fa-solid fa-rotate-left"></i> Restore
                        </a>
                       <!-- Permanent Delete (Triggers Custom Modal) -->
                    <button type="button" 
                          class="btn btn-sm btn-danger rounded-pill px-3" 
                         onclick="confirmWipe(<?php echo $row['id']; ?>)">
                     <i class="fa-solid fa-fire-flame-curved me-1"></i> Wipe
                        </button>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php if($deleted_data->num_rows == 0) echo "<div class='p-5 text-center text-muted'>Recycle Bin is Empty</div>"; ?>
    </div>
</div>
<!-- PERMANENT ERASE MODAL -->
<div class="modal fade" id="wipeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-danger border-opacity-25 text-white">
            <div class="modal-header border-white border-opacity-10">
                <h5 class="modal-title text-danger"><i class="fa-solid fa-triangle-exclamation me-2"></i> Security Warning</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <div class="mb-4">
                    <i class="fa-solid fa-skull-crossbones text-danger opacity-50" style="font-size: 4rem;"></i>
                </div>
                <h4 class="fw-bold mb-3">Confirm Permanent Erasure?</h4>
                <p class="text-secondary small px-4">
                    This action <span class="text-danger fw-bold">cannot be undone</span>. The customer inquiry will be permanently purged from the AI-Solution Sunderland database.
                </p>
            </div>
            <div class="modal-footer border-white border-opacity-10 justify-content-center">
                <button type="button" class="btn btn-secondary btn-sm px-4 rounded-pill" data-bs-dismiss="modal">Cancel</button>
                <!-- This button will be updated by JavaScript to point to the correct ID -->
                <a id="wipeConfirmLink" href="#" class="btn btn-danger btn-sm px-4 rounded-pill fw-bold">Erase Data</a>
            </div>
        </div>
    </div>
</div>

<script>
// Function to update the link and show the professional modal
function confirmWipe(id) {
    const confirmLink = document.getElementById('wipeConfirmLink');
    confirmLink.href = "delete_logic.php?id=" + id + "&action=permanent";
    
    const myModal = new bootstrap.Modal(document.getElementById('wipeModal'));
    myModal.show();
}
</script>

<?php include('footer.php'); ?>