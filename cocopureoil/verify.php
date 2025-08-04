<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $searchName = strtolower(trim($_POST['fullname']));
    $searchMobile = trim($_POST['mobile']);

    $file = fopen("registrations.csv", "r");
    $found = false;
    $headers = fgetcsv($file); // skip headers

    while (($row = fgetcsv($file)) !== false) {
        list($name, $email, $mobile, $type, $address, $message) = $row;
        if (strtolower($name) === $searchName && $mobile === $searchMobile) {
            echo "<h2>Registration Found:</h2>";
            echo "<ul>
                    <li><strong>Full Name:</strong> $name</li>
                    <li><strong>Email:</strong> $email</li>
                    <li><strong>Mobile:</strong> $mobile</li>
                    <li><strong>Type:</strong> $type</li>
                    <li><strong>Address:</strong> $address</li>
                    <li><strong>Message:</strong> $message</li>
                  </ul>";
            echo "<p><a href='verify.html'><button>Go Back</button></a></p>";
            $found = true;
            break;
        }
    }
    fclose($file);

    if (!$found) {
        echo "<h2>No registration found for that name and mobile number.</h2>";
        echo "<p><a href='verify.html'><button>Try Again</button></a></p>";
    }
}
?>
