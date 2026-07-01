<?php 
include('db.php');
session_start(); // Start the session to remember the login

// 1. If a password was just submitted, check it and save to session
if (isset($_POST['pass']) && $_POST['pass'] == 'sunderland123') {
    $_SESSION['admin_logged_in'] = true;
}

// 2. If the user is NOT logged in (neither via POST nor via Session), show Access Denied
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    include('header.php'); 
    ?>
    <div class="container d-flex align-items-center justify-content-center" style="min-height: 80vh; padding-top: 100px;">
        <div class="feature-card text-center shadow-lg p-5" style="max-width: 500px; border: 1px solid #ff4b2b;">
            <div class="mb-4">
                <i class="fa-solid fa-shield-halved text-danger" style="font-size: 5rem; filter: drop-shadow(0 0 10px rgba(255, 75, 43, 0.3));"></i>
            </div>
            <h2 class="fw-bold text-white mb-3">Access Denied</h2>
            <p class="text-light mb-4">Authentication is required to access the AI-Solution Admin Dashboard. Please provide a valid security key.</p>
            <a href="login.php" class="btn btn-outline-light w-100 py-3 rounded-pill">Return to Login</a>
        </div>
    </div>
    <?php 
    include('footer.php');
    exit;
}

// 3. User is authorized! Continue to load the dashboard.
include('admin_header.php'); 
// ... (rest of your existing dashboard code) ...
// Use the specialized Admin Navigation

// 2. DATA CALCULATIONS (Filtering for is_deleted = 0)
$total_q = $conn->query("SELECT id FROM inquiries WHERE is_deleted = 0");
$total_inquiries = $total_q->num_rows;

$country_q = $conn->query("SELECT DISTINCT country FROM inquiries WHERE is_deleted = 0");
$unique_countries = $country_q->num_rows;

$latest_data = $conn->query("SELECT * FROM inquiries WHERE is_deleted = 0 ORDER BY id DESC");

// Chart Data Logic
$chart_q = $conn->query("SELECT country, COUNT(*) as count FROM inquiries WHERE is_deleted = 0 GROUP BY country");
$countries = []; $counts = [];
while($row = $chart_q->fetch_assoc()){
    $countries[] = $row['country'];
    $counts[] = $row['count'];
}
?>

<!-- 3. DASHBOARD UI -->
<div class="container-fluid px-5" style="padding-top: 50px; padding-bottom: 80px;">
    
    <!-- Top Command Toolbar -->
    <div class="row align-items-center mb-5">
        <div class="col-md-6">
            <h2 class="fw-bold text-white mb-1">Inquiry Intelligence</h2>
            <p class="text-secondary small mb-0"><i class="fa-solid fa-tower-broadcast text-primary me-1"></i> Sunderland Global Operations Terminal</p>
        </div>
        <div class="col-md-6 text-md-end d-flex justify-content-md-end gap-2 mt-3 mt-md-0">
            <a href="trash.php" class="btn btn-outline-warning btn-sm px-3 rounded-pill">
                <i class="fa-solid fa-trash-can me-1"></i> Recycle Bin
            </a>
            <a href="manual.php" class="btn btn-dark border-secondary btn-sm px-3 rounded-pill">
                <i class="fa-solid fa-book-open me-2"></i> User Manual
            </a>
            <a href="export.php" class="btn btn-success btn-sm px-3 rounded-pill shadow-sm">
                <i class="fa-solid fa-file-csv me-2"></i> Export CSV
            </a>
            <a href="login.php" class="btn btn-danger btn-sm px-3 rounded-pill">
                <i class="fa-solid fa-power-off"></i>
            </a>
        </div>
    </div>

    <!-- Analytics & Stats Row -->
    <div class="row g-4 mb-5">
        <!-- Stat 1 -->
        <div class="col-md-3">
            <div class="feature-card p-4 border-primary border-opacity-10 shadow h-100">
                <small class="text-secondary text-uppercase fw-bold ls-1">Total Active</small>
                <h1 class="display-5 fw-bold text-primary mb-0"><?php echo $total_inquiries; ?></h1>
            </div>
        </div>
        <!-- Stat 2 -->
        <div class="col-md-3">
            <div class="feature-card p-4 border-primary border-opacity-10 shadow h-100">
                <small class="text-secondary text-uppercase fw-bold ls-1">Global Reach</small>
                <h1 class="display-5 fw-bold text-white mb-0"><?php echo $unique_countries; ?> <span class="fs-6 text-secondary">Regions</span></h1>
            </div>
        </div>
        <!-- Chart -->
        <div class="col-md-6">
            <div class="feature-card p-4 shadow h-100">
                <canvas id="inquiryChart" style="max-height: 120px;"></canvas>
            </div>
        </div>
    </div>

    <!-- Project Inquiry Database Table -->
    <div class="feature-card p-0 border-0 shadow-lg overflow-hidden" style="background: #0f172a; border: 1px solid rgba(255,255,255,0.05);">
        
        <!-- Table Header & Search -->
        <div class="p-4 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid rgba(255,255,255,0.1); background: rgba(255,255,255,0.02);">
            <h5 class="mb-0 fw-bold text-white">Requirement Database</h5>
            <input type="text" id="dbSearch" onkeyup="searchTable()" class="form-control w-25 bg-dark border-secondary text-white" placeholder="Search customer or company..." style="font-size: 0.85rem; border-radius: 8px;">
        </div>

       <div class="table-responsive">
    <table class="table table-custom mb-0" id="inquiryTable" style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: rgba(0, 210, 255, 0.05);">
                <th class="p-3 text-primary small">CUSTOMER</th>
                <th class="p-3 text-primary small">COMPANY & ORIGIN</th>
                <th class="p-3 text-primary small text-center">JOB TITLE</th>
                <th class="p-3 text-primary small">REQUIREMENT DETAILS</th>
                <!-- ADDED DATE HEADER -->
                <th class="p-3 text-primary small">DATE</th> 
                <th class="p-3 text-primary small text-end px-4">ACTIONS</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $latest_data->fetch_assoc()): ?>
            <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                <td class="p-3" style="background: #1e293b;">
                    <div class="fw-bold text-white"><?php echo $row['customer_name']; ?></div>
                    <div class="small text-muted" style="font-size: 0.75rem;"><?php echo $row['email']; ?></div>
                </td>
                <td class="p-3" style="background: #1e293b;">
                    <div class="text-light small"><?php echo !empty($row['company_name']) ? $row['company_name'] : 'Private Client'; ?></div>
                    <div class="text-primary fw-bold small"><?php echo $row['country']; ?></div>
                </td>
                <td class="p-3 text-center" style="background: #1e293b;">
                    <span class="badge border border-primary text-primary" style="font-size: 0.7rem;">
                        <?php echo !empty($row['job_title']) ? $row['job_title'] : 'N/A'; ?>
                    </span>
                </td>
                <td class="p-3 text-light small" style="background: #1e293b; max-width: 250px;">
                    <?php echo substr($row['job_details'], 0, 60); ?>...
                </td>
                <!-- ADDED DATE DATA CELL -->
                <td class="p-3 text-secondary small" style="background: #1e293b; white-space: nowrap;">
                    <i class="fa-regular fa-calendar-check me-1"></i>
                    <?php echo date('d M, Y', strtotime($row['submitted_at'])); ?>
                </td>
                <td class="p-3 text-end px-4" style="background: #1e293b; white-space: nowrap;">
                    <!-- Edit Button -->
                    <button class="btn btn-sm btn-outline-primary rounded-pill px-3 me-2" 
                            onclick="openEditModal(<?php echo htmlspecialchars(json_encode($row)); ?>)">
                        <i class="fa-solid fa-pen-to-square"></i> Edit
                    </button>
                    <!-- Delete Button -->
                    <a href="delete_logic.php?id=<?php echo $row['id']; ?>&action=trash" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                        <i class="fa-solid fa-trash"></i>
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- 4. EDIT MODAL -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-primary border-opacity-25 text-white">
            <div class="modal-header border-white border-opacity-10">
                <h5 class="modal-title">Modify Inquiry</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="update_inquiry.php" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="mb-3">
                        <label class="small text-secondary">Customer Name</label>
                        <input type="text" name="customer_name" id="edit_name" class="form-control bg-dark text-white border-secondary">
                    </div>
                    <div class="mb-3">
                        <label class="small text-secondary">Job Title</label>
                        <input type="text" name="job_title" id="edit_title" class="form-control bg-dark text-white border-secondary">
                    </div>
                    <div class="mb-3">
                        <label class="small text-secondary">Specific Requirements</label>
                        <textarea name="job_details" id="edit_details" class="form-control bg-dark text-white border-secondary" rows="4"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-white border-opacity-10">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm px-4">Update System</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- 5. SCRIPTS (Charts, Search, Modal) -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// 1. Chart.js Implementation
const ctx = document.getElementById('inquiryChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($countries); ?>,
        datasets: [{
            label: 'Inquiries by Country',
            data: <?php echo json_encode($counts); ?>,
            backgroundColor: 'rgba(0, 210, 255, 0.4)',
            borderColor: '#00d2ff',
            borderWidth: 1,
            borderRadius: 5
        }]
    },
    options: { 
        plugins: { legend: { display: false } },
        scales: { 
            y: { beginAtZero: true, grid: { color: 'rgba(255,255,255,0.05)' } },
            x: { grid: { display: false } }
        } 
    }
});

// 2. Search Functionality
function searchTable() {
    var input = document.getElementById("dbSearch");
    var filter = input.value.toUpperCase();
    var table = document.getElementById("inquiryTable");
    var tr = table.getElementsByTagName("tr");
    for (var i = 1; i < tr.length; i++) {
        var td = tr[i].getElementsByTagName("td")[0];
        if (td) {
            var txtValue = td.textContent || td.innerText;
            tr[i].style.display = (txtValue.toUpperCase().indexOf(filter) > -1) ? "" : "none";
        }
    }
}

// 3. Modal Function
function openEditModal(data) {
    document.getElementById('edit_id').value = data.id;
    document.getElementById('edit_name').value = data.customer_name;
    document.getElementById('edit_title').value = data.job_title;
    document.getElementById('edit_details').value = data.job_details;
    var myModal = new bootstrap.Modal(document.getElementById('editModal'));
    myModal.show();
}
</script>

<?php include('footer.php'); ?>