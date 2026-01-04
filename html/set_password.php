<?php
require_once 'includes/Database.php';

$database = new Database();
$db = $database->connect();

$username = 'admin';
$password = 'admin123';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$query = "UPDATE users SET password = :password WHERE username = :username";
$stmt = $db->prepare($query);
$stmt->bindParam(':password', $hashed_password);
$stmt->bindParam(':username', $username);

if($stmt->execute()) {
    echo "Password updated successfully!";
} else {
    echo "Error updating password.";
}
?> 