<?php
include('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $title = mysqli_real_escape_string($conn, $_POST['job_title']);
    $details = mysqli_real_escape_string($conn, $_POST['job_details']);

    $sql = "UPDATE inquiries SET customer_name='$name', job_title='$title', job_details='$details' WHERE id='$id'";

    if ($conn->query($sql) === TRUE) {
        // Success: Redirect back to dashboard (Note: requires pass to be re-sent or session used)
        // For now, we use a simple alert and redirect
        echo "<script>
                alert('Inquiry updated successfully!');
                window.location.href='dashboard.php';
              </script>";
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>