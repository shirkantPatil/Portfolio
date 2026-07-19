<?php
require_once 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form data
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    // Validate fields
    if (empty($name) || empty($email) || empty($message)) {
        echo "<script>
                alert('Please fill all fields.');
                window.location.href='index.php';
              </script>";
        exit();
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>
                alert('Please enter a valid email address.');
                window.location.href='index.php';
              </script>";
        exit();
    }

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");

    if (!$stmt) {
        die("Prepare Failed: " . $conn->error);
    }

    $stmt->bind_param("sss", $name, $email, $message);

    if ($stmt->execute()) {

        echo "<script>
                alert('Thank you! Your message has been sent successfully.');
                window.location.href='index.php';
              </script>";

    } else {

        die("Insert Failed: " . $stmt->error);

    }

    $stmt->close();
}

$conn->close();
?>
