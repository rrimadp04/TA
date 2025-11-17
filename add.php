<?php
session_start();
if (!isset($_SESSION['logged_in'])) header("Location:index.php");
$error = "";
if ($_POST) {
    $nama = trim($_POST['nama'] ?? '');
    $telepon = trim($_POST['telepon'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');
    if ($nama==='' || $telepon==='' || $email==='') {
        $error = "Nama, telepon, dan email wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } else {
        $foto = '';
        if (!empty($_FILES['foto']['name'])) {
            $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg','jpeg','png'])) {
                $error = "File foto harus JPG/JPEG/PNG.";
            } elseif ($_FILES['foto']['size'] > 2*1024*1024) {
                $error = "Ukuran foto maksimal 2MB.";
            } else {
                $foto = time().'_'.bin2hex(random_bytes(4)).'.'.$ext;
                move_uploaded_file($_FILES['foto']['tmp_name'], __DIR__.'/uploads/'.$foto);
            }
        }
        if (!$error) {
            $_SESSION['contacts'][] = [
                'nama'=>$nama,'telepon'=>$telepon,'email'=>$email,
                'keterangan'=>$keterangan,'foto'=>$foto
            ];
            header("Location: dashboard.php");
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Tambah Kontak</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="bg-pink-50 min-h-screen">
<header class="bg-gradient-to-r from-pink-100 to-white border-b border-pink-200">
  <div class="max-w-5xl mx-auto p-4 flex items-center justify-between">
    <div class="flex items-center gap-3">
      <div class="bg-pink-500 rounded-md p-2">
        <svg class="w-6 h-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
          <path d="M15 14a4 4 0 10-6 0v1H7v2h10v-2h-2v-1zM12 2a4 4 0 100 8 4 4 0 000-8z"/>
        </svg>
      </div>
      <div>
        <h1 class="text-xl font-semibold text-pink-700">Tambah Kontak Baru</h1>
        <p class="text-sm text-gray-600">Isi detail kontak dengan lengkap</p>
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
        <label class="text-sm text-gray-600">Nama Lengkap <span class="text-red-500">*</span></label>
        <input name="nama" required class="mt-1 w-full p-3 border border-pink-200 rounded-lg bg-pink-50" placeholder="Contoh: Rima Dwi Puspitasari">
      </div>
      <div>
        <label class="text-sm text-gray-600">Kategori</label>
        <select name="keterangan" class="mt-1 w-full p-3 border border-pink-200 rounded-lg bg-pink-50">
          <option value="">Umum</option>
          <option value="Keluarga">Keluarga</option>
          <option value="Sahabat">Sahabat</option>
          <option value="Rekan Kuliah">Temen Kuliah</option>
        </select>
      </div>

      <div>
        <label class="text-sm text-gray-600">Nomor Telepon <span class="text-red-500">*</span></label>
        <input name="telepon" required class="mt-1 w-full p-3 border border-pink-200 rounded-lg bg-pink-50" placeholder="0812xxxxxxx">
      </div>

      <div>
        <label class="text-sm text-gray-600">Email <span class="text-red-500">*</span></label>
        <input name="email" required class="mt-1 w-full p-3 border border-pink-200 rounded-lg bg-pink-50" placeholder="email@gmail.com">
      </div>

      <div class="md:col-span-2">
        <label class="text-sm text-gray-600">Alamat Lengkap</label>
        <textarea name="alamat" rows="3" class="mt-1 w-full p-3 border border-pink-200 rounded-lg bg-pink-50"></textarea>
      </div>

      <div>
        <label class="text-sm text-gray-600">Foto Profil (JPG/PNG, ≤2MB)</label>
        <input type="file" name="foto" class="mt-1">
      </div>

      <div class="md:col-span-2 text-right">
        <button type="submit" class="px-6 py-3 bg-pink-500 text-white rounded-lg hover:bg-pink-600">Simpan Kontak</button>
      </div>
    </form>
  </div>
</main>

<footer class="text-center text-gray-500 text-sm py-6">
<strong>Rima Dwi Puspitasari</strong> 2315061038 - PW B
</footer>
</body>
</html>
