<?php
session_start();
include 'db.php';

// =============================================
// PROTEKSI HALAMAN: Hanya admin yang boleh akses
// =============================================
if (!isset($_SESSION['nama']) || $_SESSION['nama'] !== 'admin') {
    // Jika bukan admin, langsung redirect ke dashboard
    header("Location: dashboard.php");
    exit;
}

// Ambil ID dari parameter URL dan sanitasi
$id = intval($_GET['id'] ?? 0);

// Jika ID tidak valid (0 atau tidak ada), redirect ke dashboard
if ($id <= 0) {
    header("Location: dashboard.php");
    exit;
}

// Ambil data pengguna berdasarkan ID
$query = "SELECT * FROM users WHERE id = $id";
$result = mysqli_query($conn, $query);

// Jika user dengan ID tersebut tidak ditemukan, redirect ke dashboard
if (!$result || mysqli_num_rows($result) == 0) {
    header("Location: dashboard.php");
    exit;
}

$user = mysqli_fetch_assoc($result);
$pesan = "";
$error = "";

// =============================================
// PROSES UPDATE DATA (saat form disubmit)
// =============================================
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_baru     = trim($_POST['nama']);
    $password_baru = trim($_POST['password']);

    if (empty($nama_baru)) {
        $error = "Nama tidak boleh kosong!";
    } else {
        if (!empty($password_baru)) {
            // Jika password diisi, enkripsi ulang dengan password_hash()
            $password_hash = password_hash($password_baru, PASSWORD_DEFAULT);
            $query_update = "UPDATE users SET nama = '$nama_baru', password = '$password_hash' WHERE id = $id";
        } else {
            // Jika password dikosongkan, hanya update nama saja
            $query_update = "UPDATE users SET nama = '$nama_baru' WHERE id = $id";
        }

        if (mysqli_query($conn, $query_update)) {
            // Redirect ke dashboard setelah berhasil update
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Gagal memperbarui data: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Pengguna</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0f2f5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        header {
            background: #4f46e5;
            color: white;
            padding: 16px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        header h1 { font-size: 20px; }
        header a {
            color: white;
            text-decoration: none;
            background: rgba(255,255,255,0.2);
            padding: 7px 16px;
            border-radius: 6px;
            font-size: 14px;
        }
        header a:hover { background: rgba(255,255,255,0.35); }

        .container {
            max-width: 500px;
            margin: 50px auto;
            padding: 0 20px;
            width: 100%;
        }
        .card {
            background: white;
            border-radius: 12px;
            padding: 36px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        }
        .card h2 {
            font-size: 20px;
            color: #333;
            margin-bottom: 24px;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 12px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
            color: #555;
            font-weight: 500;
        }
        .hint {
            font-size: 12px;
            color: #9ca3af;
            margin-bottom: 4px;
            font-style: italic;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 18px;
            transition: border 0.2s;
        }
        input:focus {
            outline: none;
            border-color: #4f46e5;
        }
        .btn-group {
            display: flex;
            gap: 12px;
            margin-top: 8px;
        }
        .btn-simpan {
            flex: 1;
            padding: 11px;
            background: #4f46e5;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-simpan:hover { background: #3730a3; }
        .btn-batal {
            flex: 1;
            padding: 11px;
            background: #f3f4f6;
            color: #555;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
            text-decoration: none;
            text-align: center;
            transition: background 0.2s;
        }
        .btn-batal:hover { background: #e5e7eb; }
        .alert-error {
            background: #fee2e2;
            color: #b91c1c;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 16px;
        }
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 16px;
        }
        .user-id-badge {
            background: #f3f4f6;
            color: #6b7280;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-left: 8px;
        }
    </style>
</head>
<body>

<header>
    <h1>✏️ Edit Data Pengguna</h1>
    <a href="dashboard.php">← Kembali ke Dashboard</a>
</header>

<div class="container">
    <div class="card">
        <h2>Edit Data <span class="user-id-badge">ID: <?= $user['id'] ?></span></h2>

        <?php if ($error): ?>
            <div class="alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($pesan): ?>
            <div class="alert-success">✅ <?= htmlspecialchars($pesan) ?></div>
        <?php endif; ?>

        <!-- Form menggunakan method POST, action ke halaman ini sendiri -->
        <form method="POST" action="edit.php?id=<?= $id ?>">

            <!-- Nama: diisi dengan nilai lama dari database -->
            <label>Nama Pengguna</label>
            <input type="text"
                   name="nama"
                   value="<?= htmlspecialchars($user['nama']) ?>"
                   required
                   placeholder="Masukkan nama baru">

            <!-- Password: kosong by default, hanya diupdate jika diisi -->
            <label>Password Baru</label>
            <div class="hint">Kosongkan jika tidak ingin mengubah password</div>
            <input type="password"
                   name="password"
                   placeholder="Isi untuk mengubah password">

            <div class="btn-group">
                <a class="btn-batal" href="dashboard.php">Batal</a>
                <button class="btn-simpan" type="submit">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>