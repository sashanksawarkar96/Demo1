<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $type = $_POST['type'];
    $address = $_POST['address'];
    $message = $_POST['message'];

    $file = fopen("registrations.csv", "a");
    fputcsv($file, [$fullname, $email, $mobile, $type, $address, $message]);
    fclose($file);

    echo "<h2>Thank you for registering, $fullname!</h2>";
    echo "<p><a href='index.html'>Go back</a></p>";
}
?>
