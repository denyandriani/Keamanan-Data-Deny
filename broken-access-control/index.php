<?php
require 'config.php';
if (empty($_SESSION['user'])) header('Location: login.php');
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard — <?= htmlspecialchars($user['username']) ?></title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Google Font & Custom Style -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #f0f4ff, #e8f0fe);
      min-height: 100vh;
    }
    .container {
      margin-top: 60px;
    }
    .dashboard-header {
      text-align: center;
      margin-bottom: 40px;
    }
    .dashboard-header h1 {
      font-weight: 600;
      color: #333;
    }
    .card {
      border-radius: 16px;
      transition: transform 0.3s, box-shadow 0.3s;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    .btn-custom {
      border-radius: 30px;
      padding: 10px 20px;
      font-weight: 500;
    }
    footer {
      text-align: center;
      margin-top: 50px;
      color: #777;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="dashboard-header">
    <h1>Selamat Datang, <?= htmlspecialchars($user['username']) ?> 👋</h1>
    <p class="text-muted">Pilih area yang ingin kamu jelajahi</p>
  </div>

  <div class="row justify-content-center g-4">
    <!-- Card 1: VULNERABLE -->
    <div class="col-md-5">
      <div class="card border-danger">
        <div class="card-body text-center">
          <h3 class="card-title text-danger">⚠️ VULNERABLE AREA</h3>
          <p class="card-text">Contoh Broken Access Control (IDOR) — tanpa validasi ownership.</p>
          <a href="vuln/list.php" class="btn btn-outline-danger btn-custom">Masuk ke Area VULN</a>
        </div>
      </div>
    </div>

    <!-- Card 2: SAFE -->
    <div class="col-md-5">
      <div class="card border-success">
        <div class="card-body text-center">
          <h3 class="card-title text-success">✅ SAFE AREA</h3>
          <p class="card-text">Versi aman dengan UUID + Token + Ownership Check.</p>
          <a href="safe/list.php" class="btn btn-success btn-custom">Masuk ke Area SAFE</a>
        </div>
      </div>
    </div>
  </div>

  <footer class="mt-4">
    <a href="logout.php" class="btn btn-outline-secondary btn-sm">Logout</a>
    <p class="mt-3">&copy; <?= date('Y') ?> Secure App Demo — by <strong>Team Security</strong></p>
  </footer>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
