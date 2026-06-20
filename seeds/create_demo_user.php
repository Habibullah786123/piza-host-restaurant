<?php
require_once __DIR__ . '/../admin/includes/config.php';

// Demo user details
$username = 'demo';
$email = 'demo@wefeast.com';
$password = 'demo123';
$full_name = 'Demo User';
$phone = '123-456-7890';

// Check if user already exists
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
$stmt->bind_param("ss", $username, $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "Demo user already exists!
";
    exit;
}

// Hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insert new user
$stmt = $conn->prepare("INSERT INTO users (username, email, password, full_name, phone) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $username, $email, $hashedPassword, $full_name, $phone);

if ($stmt->execute()) {
    $userId = $conn->insert_id;
    echo "Demo user created successfully!
";
    echo "Username: $username
";
    echo "Email: $email
";
    echo "Password: $password
";
    echo "User ID: $userId
";
} else {
    echo "Error creating demo user: " . $stmt->error . "
";
}
?>