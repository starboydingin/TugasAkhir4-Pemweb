<?php
session_start();

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

if ($id === null || !isset($_SESSION['kontak'][$id])) {
    header('Location: index.php');
    exit;
}

$kontak = $_SESSION['kontak'][$id];

$error = isset($_SESSION['error_edit']) ? $_SESSION['error_edit'] : '';
unset($_SESSION['error_edit']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kontak</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: linear-gradient(135deg, #a2f5a2, #4ade80);
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center px-4">

    <div class="w-full max-w-md">
        
        <h1 class="text-3xl font-bold text-center text-green-900 mb-6 drop-shadow-md">
            Edit Kontak
        </h1>

        <?php if ($error): ?>
            <div class="mb-4 bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-lg shadow">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <div class="bg-white/90 backdrop-blur-sm shadow-xl rounded-xl p-6 border border-green-200">

            <form action="aksi.php" method="POST">

                <input type="hidden" name="aksi" value="edit">
                <input type="hidden" name="id" value="<?php echo $id; ?>">

                <label for="nama" class="block mb-1 font-semibold text-green-900">Nama</label>
                <input 
                    type="text" 
                    id="nama" 
                    name="nama"
                    class="w-full px-4 py-2 mb-4 border border-green-300 rounded-lg focus:ring-2 focus:ring-green-400 focus:outline-none"
                    value="<?php echo htmlspecialchars($kontak['nama']); ?>" 
                    required
                >

                <label for="telepon" class="block mb-1 font-semibold text-green-900">Telepon</label>
                <input 
                    type="text" 
                    id="telepon" 
                    name="telepon"
                    class="w-full px-4 py-2 mb-6 border border-green-300 rounded-lg focus:ring-2 focus:ring-green-400 focus:outline-none"
                    value="<?php echo htmlspecialchars($kontak['telepon']); ?>" 
                    required
                >

                <div class="flex items-center justify-between">
                    <button 
                        type="submit" 
                        class="px-6 py-2 rounded-lg font-semibold text-white shadow-lg
                               bg-gradient-to-r from-green-600 to-green-500 
                               hover:from-green-500 hover:to-green-400 transition-all">
                        Update
                    </button>
                    
                    <a href="index.php" 
                        class="px-6 py-2 rounded-lg font-semibold shadow
                               bg-gray-300 hover:bg-gray-400 transition">
                        Batal
                    </a>
                </div>

            </form>

        </div>

    </div>

</body>
</html>
