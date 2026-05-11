<?php
session_start();

// Validasi session: Cegah akses jika belum login
if (!isset($_SESSION['nama'])) {
    header("Location: index.php");
    exit();
}

// Koneksi database
include 'db.php';

$nama_session = $_SESSION['nama'];

// =============================================
// MODIFIKASI: Logika hapus - hanya untuk admin
// =============================================
if (isset($_GET['hapus']) && $nama_session === 'admin') {
    $id_hapus = intval($_GET['hapus']);
    mysqli_query($conn, "DELETE FROM users WHERE id = $id_hapus");
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>

<h2>Selamat Datang di Dashboard</h2>
<p>Halo, <?php echo htmlspecialchars($_SESSION['nama']); ?>!</p>

<?php
// =============================================
// MODIFIKASI: Cek session apakah admin atau bukan
// =============================================
if ($nama_session === 'admin') {
    // Tampilkan tabel manajemen pengguna untuk admin
    echo "<h3>Manajemen Data Pengguna</h3>";
    $result = mysqli_query($conn, "SELECT id, nama FROM users");
    echo "<table border='1' cellpadding='8' cellspacing='0'>";
    echo "<tr><th>ID</th><th>Nama</th><th>Aksi</th></tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
        echo "<td>
                <a href='edit.php?id=" . $row['id'] . "'>Edit</a> |
                <a href='dashboard.php?hapus=" . $row['id'] . "'
                   onclick=\"return confirm('Yakin hapus?')\">Hapus</a>
              </td>";
        echo "</tr>";
    }
    echo "</table>";
}
// Jika bukan admin, tidak ada tabel yang ditampilkan
?>

<br>
<a href="logout.php"><button>Logout</button></a>

</body>
</html>
