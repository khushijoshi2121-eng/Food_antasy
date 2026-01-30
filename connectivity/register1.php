<?php
include "db_connect.php"; // contains DB connection code

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullName    = $_POST['fullName'];
    $birthdate   = $_POST['birthdate'];
    $city        = $_POST['city'];
    $address     = $_POST['address'];
    $pincode     = $_POST['pincode'];
    $password    = $_POST['password']; // (hash if needed for security)
    $countryCode = $_POST['countryCode'];
    $contact     = $_POST['contact'];

    $fullContact = $countryCode . $contact;

    $sql = "INSERT INTO accounts (fullName, birthdate, city, address, pincode, password, contact)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssss", $fullName, $birthdate, $city, $address, $pincode, $password, $fullContact);

    if ($stmt->execute()) {
        header("Location: finalhome.html");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
