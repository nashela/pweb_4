<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $judul    = $_POST['judul'];
    $isi      = $_POST['isi'];
    $tanggal  = $_POST['tanggal'];
    $username = $_POST['username'];

    $folder   = "uploads/";
    $namaFile = basename($_FILES['gambar']['name']);
    $path     = $folder . $namaFile;

    if (move_uploaded_file($_FILES['gambar']['tmp_name'], $path)) {
        mysqli_query($conn, "
            INSERT INTO article (judul, isi, tanggal, username, gambar)
            VALUES ('$judul', '$isi', '$tanggal', '$username', '$namaFile')
        ");
    }

    header("Location: article.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    $q = mysqli_query($conn, "SELECT gambar FROM article WHERE id='$id'");
    $data = mysqli_fetch_assoc($q);

    if (file_exists("uploads/" . $data['gambar'])) {
        unlink("uploads/" . $data['gambar']);
    }

    mysqli_query($conn, "DELETE FROM article WHERE id='$id'");
    header("Location: article.php");
    exit;
}

$editMode = false;
if (isset($_GET['edit'])) {
    $editMode = true;
    $idEdit = $_GET['edit'];

    $q = mysqli_query($conn, "SELECT * FROM article WHERE id='$idEdit'");
    $editData = mysqli_fetch_assoc($q);
}

if (isset($_POST['update'])) {
    $id        = $_POST['id'];
    $judul     = $_POST['judul'];
    $isi       = $_POST['isi'];
    $tanggal   = $_POST['tanggal'];
    $username  = $_POST['username'];
    $fotoLama  = $_POST['fotoLama'];

    if ($_FILES['gambar']['error'] === 0) {
        $folder   = "uploads/";
        $namaFile = basename($_FILES['gambar']['name']);
        $path     = $folder . $namaFile;

        move_uploaded_file($_FILES['gambar']['tmp_name'], $path);

        if (file_exists("uploads/$fotoLama")) {
            unlink("uploads/$fotoLama");
        }
    } else {
        $namaFile = $fotoLama;
    }

    mysqli_query($conn, "
        UPDATE article SET
            judul    = '$judul',
            isi      = '$isi',
            tanggal  = '$tanggal',
            username = '$username',
            gambar   = '$namaFile'
        WHERE id = '$id'
    ");

    header("Location: article.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Gallery Admin</title>
      <link rel="icon" href="https://dinus.ac.id/wp-content/uploads/2023/11/LogoUdinus.png" />

    <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
      background: #f4f6f9;
    }

    .admin-layout {
      display: flex;
      min-height: 100vh;
    }

    .admin-sidebar {
      width: 230px;
      background: #1f2937;
      color: #fff;
      padding: 20px;
    }

    .admin-title {
      text-align: center;
      margin-bottom: 30px;
      font-size: 18px;
      font-weight: bold;
    }

    .admin-menu {
      list-style: none;
    }

    .admin-menu li {
      margin-bottom: 12px;
    }

    .admin-menu a {
      display: block;
      padding: 10px 14px;
      color: #cbd5e1;
      text-decoration: none;
      border-radius: 8px;
      transition: 0.3s;
    }

    .admin-menu a:hover,
    .admin-menu a.active {
      background: #2563eb;
      color: #fff;
    }

    .logout {
      background: #dc2626;
      color: #fff !important;
    }

    .admin-content {
      flex: 1;
      padding: 30px;
    }

    h2 {
      margin-bottom: 20px;
    }

    .form-table {
      width: 100%;
      max-width: 600px;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0,0,0,.1);
      margin-bottom: 15px;
      overflow: hidden;
    }

    .form-table td {
      padding: 12px;
    }

    .form-table input {
      width: 100%;
      padding: 8px;
    }

    .button {
      display: inline-block;
      padding: 10px 18px;
      background: #2563eb;
      color: #fff;
      border: none;
      border-radius: 8px;
      text-decoration: none;
      cursor: pointer;
      transition: 0.3s;
    }

    .button:hover {
      background: #1e40af;
    }

    .data-table {
      width: 100%;
      margin-top: 30px;
      background: #fff;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 10px rgba(0,0,0,.1);
      border-collapse: collapse;
    }

    .data-table th {
      background: #2563eb;
      color: #fff;
      padding: 12px;
    }

    .data-table td {
      padding: 12px;
      text-align: center;
    }

    .data-table tr:nth-child(even) {
      background: #f8fafc;
    }

    .action-btn {
      display: inline-block;
      padding: 6px 12px;
      background: #10b981;
      color: #fff;
      border-radius: 6px;
      text-decoration: none;
      font-size: 14px;
    }

    .action-btn.danger {
      background: #dc2626;
    }

    .action-btn:hover {
      opacity: 0.85;
    }

    </style>
</head>

<body>

<div class="admin-layout">

    <!-- SIDEBAR -->
    <aside class="admin-sidebar">
        <h3 class="admin-title">Admin Panel</h3>
        <ul class="admin-menu">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="article.php" class="active">Articles</a></li>
            <li><a href="gallery.php">Gallery</a></li>
            <li><a href="users.php">Users</a></li>
            <li><a href="index.php" class="logout">Logout</a></li>
        </ul>
    </aside>

    <!-- CONTENT -->
    <main class="admin-content">
        <h2><?= $editMode ? "Edit Gallery" : "Tambah Gallery" ?></h2>

        <!-- FORM -->
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $editMode ? $editData['id'] : '' ?>">
            <input type="hidden" name="fotoLama" value="<?= $editMode ? $editData['gambar'] : '' ?>">

            <table class="form-table">
                <tr>
                    <td>Judul</td>
                    <td>
                        <input type="text" name="judul" required
                            value="<?= $editMode ? $editData['judul'] : '' ?>">
                    </td>
                </tr>

                <tr>
                    <td>Isi</td>
                    <td>
                        <textarea name="isi" rows="5" required><?= $editMode ? $editData['isi'] : '' ?></textarea>
                    </td>
                </tr>

                <tr>
                    <td>Tanggal</td>
                    <td>
                        <input type="date" name="tanggal" required
                            value="<?= $editMode ? $editData['tanggal'] : '' ?>">
                    </td>
                </tr>

                <tr>
                    <td>Username</td>
                    <td>
                        <input type="text" name="username" required
                            value="<?= $editMode ? $editData['username'] : '' ?>">
                    </td>
                </tr>

                <tr>
                    <td>Gambar</td>
                    <td>
                        <?php if ($editMode): ?>
                            <img src="uploads/<?= $editData['gambar'] ?>" width="120"><br>
                        <?php endif; ?>
                        <input type="file" name="gambar" <?= $editMode ? '' : 'required' ?>>
                    </td>
                </tr>
            </table>

            <button class="button" type="submit" name="<?= $editMode ? 'update' : 'simpan' ?>">
                <?= $editMode ? "Update" : "Simpan" ?>
            </button>
        </form>

        <br><hr>

        <!-- TABEL DATA -->
        <table class="data-table">
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Isi</th>
                <th>Tanggal</th>
                <th>Username</th>
                <th>Gambar</th>
                <th>Aksi</th>
            </tr>

            <?php
            $no = 1;
            $query = mysqli_query($conn, "SELECT * FROM article ORDER BY id DESC");
            while ($a = mysqli_fetch_assoc($query)):
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $a['judul'] ?></td>
                <td><?= substr($a['isi'], 0, 50) ?>...</td>
                <td><?= $a['tanggal'] ?></td>
                <td><?= $a['username'] ?></td>
                <td><img src="uploads/<?= $a['gambar'] ?>" width="80"></td>
                <td>
                    <a class="action-btn" href="article.php?edit=<?= $a['id'] ?>">Edit</a>
                    <a class="action-btn danger"
                    href="article.php?hapus=<?= $a['id'] ?>"
                    onclick="return confirm('Yakin hapus artikel?')">
                    Hapus
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>

        </table>
    </main>

</div>
</body>
</html>
