<?php
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['signUp'])) {
        $name = $_POST['Name'];
        $user = $_POST['user'];
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

        // Insert into database
        $stmt = $conn->prepare("INSERT INTO users (name, user, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $user, $password);
        
        if ($stmt->execute()) {
            echo "Registration successful!";
        } else {
            echo "Error: " . $stmt->error;
        }
    } elseif (isset($_POST['signIn'])) {
        $user = $_POST['user'];
        $password = $_POST['password'];

        // Check credentials
        $stmt = $conn->prepare("SELECT password FROM users WHERE user = ?");
        $stmt->bind_param("s", $user);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows > 0) {
            $stmt->bind_result($hashed_password);
            $stmt->fetch();
            if (password_verify($password, $hashed_password)) {
                echo "Login successful!";
            } else {
                echo "Invalid password.";
            }
        } else {
            echo "User not found.";
        }
    }
}
?>