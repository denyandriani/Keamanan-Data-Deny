<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username']);
    $p = $_POST['password'];
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :u LIMIT 1");
    $stmt->execute([':u'=>$u]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    // if ($user && password_verify($p, $user['password'])) {
    if ($user && $user['password']) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id'=>$user['id'],'username'=>$user['username'],'role'=>$user['role']];
        header('Location: index.php'); exit;
    } else $err = "Login gagal. Periksa kembali username atau password.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login — Secure App</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #e3f2fd, #bbdefb);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .login-card {
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      padding: 40px;
      width: 100%;
      max-width: 380px;
      text-align: center;
      transition: 0.3s;
    }
    .login-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 35px rgba(0,0,0,0.15);
    }
    .login-card h3 {
      font-weight: 600;
      margin-bottom: 25px;
      color: #1976d2;
    }
    .form-control {
      border-radius: 12px;
      margin-bottom: 15px;
      padding: 10px 14px;
    }
    .btn-primary {
      border-radius: 30px;
      font-weight: 500;
      padding: 10px 20px;
      width: 100%;
    }
    .error-msg {
      color: #d32f2f;
      margin-bottom: 10px;
      font-size: 0.9rem;
    }
    footer {
      text-align: center;
      margin-top: 20px;
      color: #777;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>

<div class="login-card">
  <h3>🔐 Login</h3>
  <?php if (isset($err)): ?>
    <p class="error-msg"><?= htmlspecialchars($err) ?></p>
  <?php endif; ?>

  <form method="post" autocomplete="off">
    <input type="text" name="username" class="form-control" placeholder="Username" required>
    <input type="password" name="password" class="form-control" placeholder="Password" required>
    <button class="btn btn-primary" type="submit">Masuk</button>
  </form>

  <footer>
    <p>&copy; <?= date('Y') ?> Secure App — Demo Broken Access Control</p>
  </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
