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
    </style>
</head>

<body>

<div class="admin-layout">

    <!-- SIDEBAR -->
    <aside class="admin-sidebar">
        <h3 class="admin-title">Admin Panel</h3>
        <ul class="admin-menu">
            <li><a href="dashboard.php" class="active">Dashboard</a></li>
            <li><a href="article.php">Articles</a></li>
            <li><a href="gallery.php">Gallery</a></li>
            <li><a href="users.php">Users</a></li>
            <li><a href="index.php" class="logout">Logout</a></li>
        </ul>
    </aside>
</div>
</body>
</html>
