<?php
session_start();
if (!isset($_SESSION['logged_in'])) header("Location:index.php");
$id = $_GET['id'] ?? null;
if ($id===null || !isset($_SESSION['contacts'][$id])) { header("Location: dashboard.php"); exit; }
$contact = $_SESSION['contacts'][$id];
$error = "";
if ($_POST) {
    $nama = trim($_POST['nama'] ?? '');
    $telepon = trim($_POST['telepon'] ?? '');
    $email = trim($_POST['email'] ?? '');
    if ($nama==='' || $telepon==='' || $email==='') {
        $error = "Nama, telepon dan email wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } else {
        $foto = $contact['foto'] ?? '';
        if (!empty($_FILES['foto']['name'])) {
            $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            $foto = time().'_'.bin2hex(random_bytes(4)).'.'.$ext;
            move_uploaded_file($_FILES['foto']['tmp_name'], __DIR__.'/uploads/'.$foto);
        }
        $_SESSION['contacts'][$id] = [
            'nama'=>$nama,'telepon'=>$telepon,'email'=>$email,'keterangan'=>trim($_POST['keterangan'] ?? ''),'foto'=>$foto
        ];
        header("Location: dashboard.php");
        exit;
    }
}
?>
<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Edit Kontak</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="bg-pink-50 min-h-screen">
<header class="bg-gradient-to-r from-pink-100 to-white border-b border-pink-200">
  <div class="max-w-5xl mx-auto p-4 flex items-center justify-between">
    <div class="flex items-center gap-3">
      <div class="bg-pink-500 rounded-md p-2">
        <svg class="w-6 h-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
          <path d="M12 2a4 4 0 100 8 4 4 0 000-8zM4 20v-2c0-2.67 5.33-4 8-4s8 1.33 8 4v2H4z"/>
        </svg>
      </div>
      <div>
        <h1 class="text-xl font-semibold text-pink-700">Edit Kontak</h1>
        <p class="text-sm text-gray-600">Perbarui data kontak</p>
      </div>
    </div>
    <a href="dashboard.php" class="px-3 py-2 border rounded-lg text-gray-600">← Kembali</a>
  </div>
</header>

<main class="max-w-5xl mx-auto p-6">
  <div class="bg-white rounded-xl p-6 shadow border border-pink-100">
    <?php if($error): ?><div class="text-red-600 mb-3"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div>
        <label class="text-sm text-gray-600">Nama Lengkap</label>
        <input name="nama" value="<?= htmlspecialchars($contact['nama']) ?>" class="mt-1 w-full p-3 border border-pink-200 rounded-lg bg-pink-50">
      </div>
      <div>
        <label class="text-sm text-gray-600">Kategori</label>
        <select name="keterangan" class="mt-1 w-full p-3 border border-pink-200 rounded-lg bg-pink-50">
          <option><?= htmlspecialchars($contact['keterangan'] ?? '') ?></option>
          <option value="Keluarga">Keluarga</option>
          <option value="Teman">Teman</option>
          <option value="Kerja">Kerja</option>
        </select>
      </div>

      <div>
        <label class="text-sm text-gray-600">Nomor Telepon</label>
        <input name="telepon" value="<?= htmlspecialchars($contact['telepon']) ?>" class="mt-1 w-full p-3 border border-pink-200 rounded-lg bg-pink-50">
      </div>
      <div>
        <label class="text-sm text-gray-600">Email</label>
        <input name="email" value="<?= htmlspecialchars($contact['email']) ?>" class="mt-1 w-full p-3 border border-pink-200 rounded-lg bg-pink-50">
      </div>

      <div class="md:col-span-2">
        <label class="text-sm text-gray-600">Alamat Lengkap</label>
        <textarea name="alamat" rows="3" class="mt-1 w-full p-3 border border-pink-200 rounded-lg bg-pink-50"><?= htmlspecialchars($contact['alamat'] ?? '') ?></textarea>
      </div>

      <div>
        <label class="text-sm text-gray-600">Foto Profil (opsional)</label>
        <?php if (!empty($contact['foto']) && file_exists(__DIR__.'/uploads/'.$contact['foto'])): ?>
          <img src="uploads/<?= $contact['foto'] ?>?v=<?= time() ?>" class="w-28 h-28 rounded-full object-cover mb-2 border border-pink-200">
        <?php endif; ?>
        <input type="file" name="foto">
      </div>

      <div class="md:col-span-2 text-right">
        <button class="px-6 py-3 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600">Update</button>
      </div>
    </form>
  </div>
</main>

<footer class="text-center text-gray-500 text-sm py-6">
  <strong>Rima Dwi Puspitasari</strong> — 2315061038 — PW B
</footer>
</body>
</html>
