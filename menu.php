<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Navigasi Sistem Mahasiswa</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      background-color: #f1f5f9;
      color: #0f172a;
    }

    .navbar {
      background-color: #0f172a;
      color: #ffffff;
      padding: 0 24px;
      box-shadow: 0 4px 12px rgba(15, 23, 42, 0.12);
    }

    .nav-container {
      max-width: 1040px;
      margin: 0 auto;
      min-height: 64px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      flex-wrap: wrap;
    }

    .nav-brand {
      font-size: 1.1rem;
      font-weight: 700;
      color: #ffffff;
      text-decoration: none;
      letter-spacing: 0.3px;
    }

    .nav-menu {
      list-style: none;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .nav-link {
      display: inline-block;
      padding: 8px 16px;
      border-radius: 8px;
      text-decoration: none;
      font-size: 0.95rem;
      font-weight: 500;
      color: #cbd5e1;
      transition: background-color 0.2s, color 0.2s;
    }

    .nav-link:hover {
      background-color: #1e293b;
      color: #ffffff;
    }

    .nav-link.active {
      background-color: #2563eb;
      color: #ffffff;
      font-weight: 600;
    }

    @media (max-width: 600px) {
      .nav-container {
        padding: 12px 0;
        flex-direction: column;
        align-items: stretch;
      }

      .nav-brand {
        text-align: center;
      }

      .nav-menu {
        justify-content: center;
        flex-wrap: wrap;
      }
    }
  </style>
</head>
<body>
  <header class="navbar">
    <nav class="nav-container" aria-label="Navigasi Utama">
      <a href="dashboard.php" class="nav-brand">Portal Mahasiswa</a>
      <ul class="nav-menu">
        <li><a href="dashboard.php" class="nav-link">Dashboard</a></li>
        <li><a href="mahasiswa.php" class="nav-link active" aria-current="page">Form Mahasiswa</a></li>
        <li><a href="contact.php" class="nav-link">Contact</a></li>
      </ul>
    </nav>
  </header>
</body>
</html>