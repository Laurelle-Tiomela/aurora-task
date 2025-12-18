<?php
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (!empty($username) && !empty($password)) {
       
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

       
        $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        
        try {
            $stmt->execute([$username, $hashedPassword]);
            header("Location: login.php?success=registered");
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) { 
                $error = "Username already exists.";
            } else {
                $error = "Registration failed.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Register - Aurora</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-gray-900 text-white flex items-center justify-center h-screen">
    <form method="POST" class="bg-gray-800 p-8 rounded-lg shadow-xl w-96">
        <h2 class="text-2xl font-bold mb-4">Create Account</h2>
        <?php if(isset($error)) echo "<p class='text-red-500 mb-4'>$error</p>"; ?>
        <input type="text" name="username" placeholder="Username" class="w-full p-2 mb-4 bg-gray-700 rounded" required>
        <input type="password" name="password" placeholder="Password" class="w-full p-2 mb-4 bg-gray-700 rounded" required>
        <button type="submit" class="w-full bg-purple-600 p-2 rounded font-bold hover:bg-purple-700">Register</button>
        <p class="mt-4 text-sm text-gray-400">Already have an account? <a href="login.php" class="text-purple-400">Login</a></p>
    </form>
</body>
</html>