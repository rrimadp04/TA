<?php
session_start();
if (isset($_SESSION['logged_in'])) header("Location: dashboard.php");
$error = "";
if ($_POST) {
    $u = $_POST['username'] ?? '';
    $p = $_POST['password'] ?? '';
    if ($u === "Rima" && $p === "1234") {
        $_SESSION['logged_in'] = true;
        if (!isset($_SESSION['contacts'])) $_SESSION['contacts'] = [];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login - Contact Manager</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="bg-pink-50 min-h-screen flex items-center justify-center p-6">
  <div class="w-full max-w-md">
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden ring-1 ring-pink-100">
      <div class="px-8 py-10">
        <div class="flex justify-center mb-4">
          <!-- Solid User Icon -->
          <svg class="w-16 h-16 text-pink-500" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
            <path d="M12 12a5 5 0 100-10 5 5 0 000 10zm0 2c-5.33 0-8 2.67-8 4v2h16v-2c0-1.33-2.67-4-8-4z"/>
          </svg>
        </div>

        <h1 class="text-center text-2xl font-semibold text-pink-700 mb-6">Sistem Manajemen Kontak</h1>

        <?php if($error): ?>
          <div class="text-red-600 text-sm mb-3 text-center"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post" class="space-y-4">
          <div>
            <label class="text-sm text-gray-600">Username</label>
            <input name="username" required class="mt-1 w-full p-3 bg-pink-50 border border-pink-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-200">
          </div>
          <div>
            <label class="text-sm text-gray-600">Password</label>
            <input name="password" type="password" required class="mt-1 w-full p-3 bg-pink-50 border border-pink-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-200">
          </div>

          <button class="w-full py-3 bg-pink-500 text-white rounded-lg font-medium hover:bg-pink-600 transition">Masuk</button>
        </form>

        <p class="mt-4 text-center text-xs text-gray-500">
            Username : Rima | Pass : 1234 </p>
      </div>
    </div>
  </div>
</body>
</html>
