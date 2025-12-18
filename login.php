<?php
session_start();
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT id, password FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $username;
        header("Location: ../index.php");
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Login - Aurora</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-gray-900 text-white flex items-center justify-center h-screen">
    <form method="POST" class="bg-gray-800 p-8 rounded-lg shadow-xl w-96">
        <h2 class="text-2xl font-bold mb-4 text-purple-400">Aurora Login</h2>
        <?php if(isset($error)) echo "<p class='text-red-500 mb-4'>$error</p>"; ?>
        <input type="text" name="username" placeholder="Username" class="w-full p-2 mb-4 bg-gray-700 rounded border border-gray-600 focus:border-purple-500 outline-none" required>
        <input type="password" name="password" placeholder="Password" class="w-full p-2 mb-4 bg-gray-700 rounded border border-gray-600 focus:border-purple-500 outline-none" required>
        <button type="submit" class="w-full bg-purple-600 p-2 rounded font-bold hover:bg-purple-700 transition">Enter Workspace</button>
        <p class="mt-4 text-sm text-gray-400 text-center">New here? <a href="register.php" class="text-purple-400 hover:underline">Create Account</a></p>
    </form>
</body>
</html>