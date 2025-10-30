<?php
session_start();
include 'db.php';
include 'helper.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    echo "<pre>POST data: "; var_dump($_POST); echo "</pre>";

    $email = input_test($_POST['email']);
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users1 WHERE email='$email'");
    
    if($result && $result->num_rows > 0){
        $user = $result->fetch_assoc();
        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            header("Location: dashboard.php");
            exit();
        } else {
            echo "Invalid password";
        }
    } else {
        echo "Invalid email or password";
    }
}
?>

<form method="POST" action="">
    Email: <input type="email" name="email" required><br>
    Password: <input type="password" name="password" required><br>
    <button type="submit">Login</button>
</form>