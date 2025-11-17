<?php
session_start();

$aksi = isset($_REQUEST['aksi']) ? $_REQUEST['aksi'] : '';

function isValidPhoneNumber($telepon) {
    $telepon = preg_replace('/[\s\-\(\)\+]/i', '', $telepon);
    return preg_match('/^(\+62|0)[0-9]{9,12}$/', $telepon);
}

switch ($aksi) {
    
    case 'tambah':
        $nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
        $telepon = isset($_POST['telepon']) ? trim($_POST['telepon']) : '';

        if (empty($nama) || empty($telepon)) {
            $_SESSION['error'] = 'Nama dan Telepon wajib diisi!';
        } 
        elseif (strlen($nama) < 3) {
            $_SESSION['error'] = 'Nama minimal harus 3 karakter!';
        }
        elseif (!isValidPhoneNumber($telepon)) {
            $_SESSION['error'] = 'Nomor telepon tidak valid! Gunakan format 0812345678 atau +6212345678';
        } 
        else {
            $kontakBaru = [
                'nama' => $nama,
                'telepon' => $telepon
            ];
            
            $_SESSION['kontak'][] = $kontakBaru;
        }

        header('Location: index.php');
        exit;

    case 'hapus':
        $id = isset($_GET['id']) ? (int)$_GET['id'] : null;

        if ($id !== null && isset($_SESSION['kontak'][$id])) {
            unset($_SESSION['kontak'][$id]);
        }

        header('Location: index.php');
        exit;

    case 'edit':
        $id = isset($_POST['id']) ? (int)$_POST['id'] : null;
        $nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
        $telepon = isset($_POST['telepon']) ? trim($_POST['telepon']) : '';

        if (empty($nama) || empty($telepon)) {
            $_SESSION['error_edit'] = 'Nama dan Telepon wajib diisi!';
            header('Location: edit.php?id=' . $id);
            exit;
        }
        elseif (strlen($nama) < 3) {
            $_SESSION['error_edit'] = 'Nama minimal harus 3 karakter!';
            header('Location: edit.php?id=' . $id);
            exit;
        }
        elseif (!isValidPhoneNumber($telepon)) {
            $_SESSION['error_edit'] = 'Nomor telepon tidak valid! Gunakan format 0812345678 atau +6212345678';
            header('Location: edit.php?id=' . $id);
            exit;
        }

        if ($id !== null && isset($_SESSION['kontak'][$id])) {
            $_SESSION['kontak'][$id] = [
                'nama' => $nama,
                'telepon' => $telepon
            ];
        }

        header('Location: index.php');
        exit;

    default:
        header('Location: index.php');
        exit;
}
?>