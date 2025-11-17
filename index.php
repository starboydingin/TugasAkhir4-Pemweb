<?php
session_start();

if (!isset($_SESSION['kontak'])) {
    $_SESSION['kontak'] = [];
}

$daftar_kontak = $_SESSION['kontak'];

$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kontak</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background: linear-gradient(135deg, #bbf7d0, #4ade80);
        }
    </style>
</head>

<body class="min-h-screen flex justify-center py-10 px-4">

    <div class="w-full max-w-3xl">

        <h1 class="text-3xl font-bold text-center text-green-900 drop-shadow mb-8">
            Manajemen Kontak Sederhana
        </h1>

        <?php if ($error): ?>
            <div class="mb-5 bg-red-100 border border-red-300 text-red-700 p-4 rounded-lg shadow">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <div class="bg-white/90 shadow-xl rounded-xl p-6 border border-green-200 mb-6">
            <h2 class="text-xl font-semibold text-green-800 mb-4">Tambah Kontak</h2>

            <form action="aksi.php" method="POST">
                <input type="hidden" name="aksi" value="tambah">

                <label class="block mb-1 font-medium">Nama:</label>
                <input type="text" name="nama"
                    class="w-full mb-4 px-4 py-2 border border-green-300 rounded-lg focus:ring-2 focus:ring-green-400 outline-none"
                    required>

                <label class="block mb-1 font-medium">Telepon:</label>
                <input type="text" name="telepon"
                    class="w-full mb-4 px-4 py-2 border border-green-300 rounded-lg focus:ring-2 focus:ring-green-400 outline-none"
                    required>

                <button type="submit"
                    class="w-full py-2 mt-2 text-white font-semibold rounded-lg shadow
                           bg-gradient-to-r from-green-600 to-green-500
                           hover:from-green-500 hover:to-green-400 transition">
                    Tambah Kontak
                </button>
            </form>
        </div>

        <div class="bg-white/90 shadow-xl rounded-xl p-6 border border-green-200">
            <h2 class="text-xl font-semibold text-green-800 mb-4">Daftar Kontak</h2>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-green-100">
                            <th class="p-3">No</th>
                            <th class="p-3">Nama</th>
                            <th class="p-3">Telepon</th>
                            <th class="p-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php if (empty($daftar_kontak)): ?>
                            <tr>
                                <td colspan="4" class="p-4 text-center text-gray-500 italic">
                                    Belum ada data kontak.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($daftar_kontak as $id => $kontak): ?>
                                <tr class="border-b hover:bg-green-50 transition">
                                    <td class="p-3"><?php echo $id + 1; ?></td>
                                    <td class="p-3"><?php echo htmlspecialchars($kontak['nama']); ?></td>
                                    <td class="p-3"><?php echo htmlspecialchars($kontak['telepon']); ?></td>
                                    <td class="p-3 space-x-2">
                                        <a href="edit.php?id=<?php echo $id; ?>"
                                           class="px-3 py-1 text-sm rounded bg-yellow-400 hover:bg-yellow-300 text-gray-800 font-semibold">
                                            Edit
                                        </a>

                                        <a href="aksi.php?aksi=hapus&id=<?php echo $id; ?>"
                                           onclick="return confirm('Yakin ingin menghapus kontak ini?');"
                                           class="px-3 py-1 text-sm rounded bg-red-500 hover:bg-red-400 text-white font-semibold">
                                            Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>

                    </tbody>
                </table>
            </div>
        </div>

    </div>

</body>
</html>
