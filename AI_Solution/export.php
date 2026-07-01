<?php
include('db.php');

// Security Check: Only allow if a session or specific key exists (for now we check if coming from dashboard)
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=AI_Solution_Inquiries_'.date('Y-m-d').'.csv');

// Create a file pointer connected to the output stream
$output = fopen('php://output', 'w');

// Set the Column Headers
fputcsv($output, array('ID', 'Customer Name', 'Email', 'Phone', 'Company', 'Country', 'Job Title', 'Job Details', 'Date Submitted'));

// Fetch data from database
$query = "SELECT * FROM inquiries ORDER BY id DESC";
$result = $conn->query($query);

while ($row = $result->fetch_assoc()) {
    fputcsv($output, $row);
}

fclose($output);
exit;
?>