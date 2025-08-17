<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!empty($_POST['email']) && !empty($_POST['password'])) {
        $email = $conn->real_escape_string($_POST['email']);
        $password = $_POST['password'];

        $stmt = $conn->prepare("SELECT * FROM Voters WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();
            if (password_verify($password, $row['password'])) {
                $_SESSION['voter_id'] = $row['voter_id'];
                header("Location: vote.html");
                exit; // Important: Stop further execution
            } else {
                echo "Invalid password!";
            }
        } else {
            echo "No user found with this email!";
        }
    } else {
        echo "Email and password are required!";
    }
}
?>
