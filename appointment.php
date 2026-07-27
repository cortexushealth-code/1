<?php
$name     = $_POST['name'] ?? '';
$phone    = $_POST['phone'] ?? '';
$problem  = $_POST['problem'] ?? '';
$date     = $_POST['date'] ?? '';
$message  = $_POST['message'] ?? '';

if (empty($name) || empty($phone)) {
    echo "Name and phone are required.";
    exit;
}

$to      = "cortexushealth@gmail.com";
$subject = "New Appointment Request - CORTEXUS";

$body = "New appointment request:\n\n"
     . "Name: $name\n"
     . "Phone: $phone\n"
     . "Problem: $problem\n"
     . "Preferred Date: $date\n"
     . "Message: $message\n";

$headers = "From: noreply@yourdomain.com\r\n";

if (mail($to, $subject, $body, $headers)) {
    echo "Thank you! Your appointment request has been received. We will contact you soon.";
} else {
    echo "Error sending request. Please try again or call us directly.";
}
?>
