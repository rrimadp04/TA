<?php
session_start();
if (!isset($_SESSION['logged_in'])) header("Location: index.php");
$contacts = $_SESSION['contacts'] ?? [];
$search = $_GET['search'] ?? '';
if ($search !== '') {
    $contacts = array_filter($contacts, function($c) use ($search) {
        return stripos($c['nama'],$search)!==false || stripos($c['email'],$search)!==false || stripos($c['telepon'],$search)!==false;
    });
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Dashboard - Contact Manager</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="bg-pink-50 min-h-screen">
  <!-- Top bar -->
  <header class="bg-gradient-to-r from-pink-100 to-white border-b border-pink-200">
    <div class="max-w-5xl mx-auto flex items-center justify-between p-4">
      <div class="flex items-center gap-3">
        <div class="bg-pink-500 rounded-md p-2">
          <!-- Users solid -->
          <svg class="w-6 h-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
            <path d="M16 11c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM8 11c1.657 0 3-1.343 3-3S9.657 5 8 5 5 6.343 5 8s1.343 3 3 3zM8 13c-2.67 0-8 1.337-8 4v2h6.5c.334-.61.825-1.176 1.437-1.62C9.48 16.23 8.77 14.98 8 13zM16 13c-.67 0-1.48 1.23-2.937 2.38.613.444 1.103 1.01 1.437 1.62H24v-2c0-2.663-5.33-4-8-4z"/>
          </svg>
        </div>
        <div>
          <h1 class="text-2xl font-semibold text-pink-700">Daftar Kontak</h1>
          <p class="text-sm text-gray-600">Kelola data kontakmu secara mudah</p>
        </div>
      </div>

      <div class="flex items-center gap-3">
        <div class="text-sm text-gray-600 mr-2">Rima Dwi Puspitasari</div>
        <a href="logout.php" class="bg-red-500 text-white px-3 py-2 rounded-lg hover:bg-red-600">Keluar</a>
      </div>
    </div>
  </header>

  <main class="max-w-5xl mx-auto p-6">
    <!-- top card -->
    <div class="bg-white rounded-xl p-4 shadow border border-pink-100 mb-6">
      <div class="flex items-center justify-between">
        <div>
          <h2 class="text-lg font-semibold text-pink-700">Daftar Kontak</h2>
          <p class="text-sm text-gray-600">Total: <strong><?= count($_SESSION['contacts'] ?? []) ?></strong> kontak</p>
        </div>
        <a href="add.php" class="bg-pink-500 text-white px-4 py-2 rounded-lg shadow hover:bg-pink-600">Tambah Kontak Baru</a>
      </div>
    </div>

    <!-- search & filters -->
    <div class="bg-white rounded-xl p-4 shadow border border-pink-100 mb-6">
      <form method="GET" class="flex gap-3 items-center">
        <input name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Cari berdasarkan nama, telepon, atau email..."
               class="flex-1 p-3 border border-pink-200 rounded-lg focus:ring-2 focus:ring-pink-200">
        <button type="submit" class="px-4 py-2 bg-pink-500 text-white rounded-lg">Cari</button>
        <a href="dashboard.php" class="px-3 py-2 border rounded-lg text-gray-600">Reset</a>
      </form>
    </div>

    <!-- contacts grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <?php if (empty($contacts)): ?>
        <div class="col-span-full bg-white rounded-xl p-8 border border-pink-100 text-center shadow">
          <svg class="mx-auto mb-3 w-12 h-12 text-pink-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" d="M5.5 17.5A7.5 7.5 0 0112 15a7.5 7.5 0 016.5 2.5M12 7.5a3 3 0 100-6 3 3 0 000 6z"/>
          </svg>
          <p class="text-gray-600">Belum ada kontak. Tambahkan kontak baru sekarang.</p>
        </div>
      <?php else: ?>
        <?php foreach ($contacts as $i => $c): ?>
          <div class="bg-white rounded-xl p-4 shadow border border-pink-100 hover:shadow-lg transition">
            <div class="flex items-center gap-4">
              <?php if (!empty($c['foto']) && file_exists('uploads/'.$c['foto'])): ?>
                <img src="uploads/<?= $c['foto'] ?>?v=<?= time() ?>" class="w-16 h-16 rounded-full object-cover border border-pink-200">
              <?php else: ?>
                <div class="w-16 h-16 rounded-full bg-pink-100 flex items-center justify-center text-pink-600 font-bold text-xl">
                  <?= strtoupper($c['nama'][0] ?? '?') ?>
                </div>
              <?php endif; ?>
              <div class="flex-1">
                <div class="flex justify-between items-start">
                  <div>
                    <h3 class="text-lg font-semibold text-pink-700"><?= htmlspecialchars($c['nama']) ?></h3>
                    <p class="text-sm text-gray-600"><?= htmlspecialchars($c['keterangan'] ?? '') ?></p>
                  </div>
                  <div class="text-right">
                    <a href="edit.php?id=<?= $i ?>" class="inline-block px-3 py-1 bg-yellow-400 text-white rounded-md hover:scale-105 transition">Edit</a>
                    <a href="delete.php?id=<?= $i ?>" onclick="return confirm('Hapus kontak ini?')" class="inline-block px-3 py-1 bg-red-500 text-white rounded-md hover:scale-105 transition ml-2">Hapus</a>
                  </div>
                </div>
                <div class="mt-3 text-sm text-gray-600">
                  <div><?= htmlspecialchars($c['email']) ?></div>
                  <div class="mt-1"><?= htmlspecialchars($c['telepon']) ?></div>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

  </main>

  <footer class="text-center text-gray-500 text-sm py-6">
    <strong>Rima Dwi Puspitasari</strong> 2315061038 - PW B
  </footer>
</body>
</html>
