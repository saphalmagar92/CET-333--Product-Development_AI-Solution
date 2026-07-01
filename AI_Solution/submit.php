<?php
include('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $company = mysqli_real_escape_string($conn, $_POST['company_name']);
    $country = mysqli_real_escape_string($conn, $_POST['country']);
    $title = mysqli_real_escape_string($conn, $_POST['job_title']);
    $details = mysqli_real_escape_string($conn, $_POST['job_details']);

    $sql = "INSERT INTO inquiries (customer_name, email, phone, country, job_title, job_details) 
            VALUES ('$name', '$email', '$phone', '$country', '$title', '$details')";

    if ($conn->query($sql) === TRUE) {
        // DISPLAY PROFESSIONAL SUCCESS PAGE
        include('header.php'); 
        ?>
        
        <div class="container d-flex align-items-center justify-content-center" style="min-height: 80vh; padding-top: 100px;">
            <div class="feature-card text-center shadow-lg p-5" style="max-width: 600px; border: 1px solid rgba(0, 210, 255, 0.3);">
                <div class="mb-4">
                    <i class="fa-solid fa-circle-check text-primary" style="font-size: 5rem; filter: drop-shadow(0 0 15px rgba(0, 210, 255, 0.5));"></i>
                </div>
                <h2 class="fw-bold text-white mb-3">Requirement Received</h2>
                <p class="text-light mb-4">
                    Thank you, <span class="text-primary fw-bold"><?php echo $name; ?></span>. Your job details have been securely transmitted to our <span class="text-primary">Sunderland hub</span>.
                </p>
                <p class="text-secondary small mb-5">
                    Our AI software is now gauging your requirements to provide the most affordable prototyping solution. A DEX specialist will contact you shortly.
                </p>
                <a href="index.php" class="btn btn-primary btn-lg w-100 py-3 shadow">Return to Home</a>
            </div>
        </div>

        <?php 
        include('footer.php'); 
    } else {
        echo "Error: " . $conn->error;
    }
}
?>