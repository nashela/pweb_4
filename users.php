<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    mysqli_query($conn, "
        INSERT INTO user (username, password)
        VALUES ('$username', '$password')
    ");

    header("Location: users.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    mysqli_query($conn, "DELETE FROM user WHERE id='$id'");
    header("Location: users.php");
    exit;
}

$editMode = false;
if (isset($_GET['edit'])) {
    $editMode = true;
    $idEdit   = $_GET['edit'];

    $q        = mysqli_query($conn, "SELECT * FROM user WHERE id='$idEdit'");
    $editData = mysqli_fetch_assoc($q);
}

if (isset($_POST['update'])) {
    $id       = $_POST['id'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    mysqli_query($conn, "
        UPDATE user SET
            username='$username',
            password='$password'
        WHERE id='$id'
    ");

    header("Location: users.php");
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
            <li><a href="article.php">Articles</a></li>
            <li><a href="gallery.php">Gallery</a></li>
            <li><a href="users.php" class="active">Users</a></li>
            <li><a href="index.php" class="logout">Logout</a></li>
        </ul>
    </aside>

    <!-- CONTENT -->
    <main class="admin-content">
    <h2><?= $editMode ? "Edit User" : "Tambah User" ?></h2>

    <!-- FORM -->
    <form method="POST">
    <input type="hidden" name="id" value="<?= $editMode ? $editData['id'] : '' ?>">

    <table class="form-table">
    <tr>
    <td>Username</td>
    <td>
    <input type="text" name="username" required
    value="<?= $editMode ? $editData['username'] : '' ?>">
    </td>
    </tr>

    <tr>
    <td>Password</td>
    <td>
    <input type="text" name="password" required
    value="<?= $editMode ? $editData['password'] : '' ?>">
    </td>
    </tr>
    </table>

    <br>
    <button class="button" type="submit" name="<?= $editMode ? 'update' : 'simpan' ?>">
    <?= $editMode ? "Update" : "Simpan" ?>
    </button>

    <?php if ($editMode): ?>
    <a href="users.php" class="button">Batal</a>
    <?php endif; ?>
    </form>

    <!-- TABLE -->
    <table class="data-table">
        <tr>
            <th>No</th>
            <th>ID</th>
            <th>Username</th>
            <th>Password</th>
            <th>Aksi</th>
        </tr>

    <?php
        $no=1;
        $q=mysqli_query($conn,"SELECT * FROM user ORDER BY id DESC");
        while($u=mysqli_fetch_assoc($q)):
    ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $u['id'] ?></td>
        <td><?= $u['username'] ?></td>
        <td><?= $u['password'] ?></td>
    <td>
    <a class="action-btn edit" href="users.php?edit=<?= $u['id'] ?>">Edit</a>
    <a class="action-btn danger"
    href="users.php?hapus=<?= $u['id'] ?>"
    onclick="return confirm('Yakin hapus user ini?')">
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
