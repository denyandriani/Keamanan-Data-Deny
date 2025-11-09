<?php
// safe/create.php
require_once __DIR__ . '/../config.php';
if (empty($_SESSION['user'])) header('Location: ../login.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!check_csrf($_POST['csrf'] ?? '')) { http_response_code(400); exit('CSRF fail'); }
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    if ($title === '') { $err = "Title required"; }
    if (empty($err)) {
        $uuid = uuid4();
        $token = token_generate();
        $hash = token_hash($token);
        $stmt = $pdo->prepare("INSERT INTO items_safe (uuid, token_hash, token_expires_at, user_id, title, content)
                               VALUES (:uuid, :th, NULL, :uid, :t, :c)");
        $stmt->execute([
            ':uuid'=>$uuid, ':th'=>$hash, ':uid'=>$_SESSION['user']['id'],
            ':t'=>$title, ':c'=>$content
        ]);
        echo "<!doctype html><html lang='id'><head><meta charset='utf-8'><title>Item Created</title>
        <style>
          body { font-family: Poppins, sans-serif; background: #0f2027; background: linear-gradient(135deg,#2c5364,#203a43,#0f2027); color:#fff; text-align:center; padding:40px; }
          .box { background:rgba(255,255,255,0.1); padding:30px; border-radius:15px; display:inline-block; box-shadow:0 5px 20px rgba(0,0,0,0.3); }
          pre { background:#222; padding:10px; border-radius:10px; color:#00ff99; overflow-x:auto; }
          a { color:#00bfff; text-decoration:none; }
          a:hover { text-decoration:underline; }
        </style></head><body>
        <div class='box'>
          <h2>✅ Item Created Successfully</h2>
          <p><b>UUID:</b> ".htmlspecialchars($uuid)."</p>
          <p><b>ACCESS TOKEN (save this now):</b></p>
          <pre>".htmlspecialchars($token)."</pre>
          <p><a href='list.php'>⬅ Back to List</a></p>
        </div></body></html>";
        exit;
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Create SAFE Item</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #141e30, #243b55);
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      margin: 0;
    }
    .container {
      background: rgba(255,255,255,0.1);
      padding: 40px;
      border-radius: 15px;
      width: 450px;
      box-shadow: 0 5px 25px rgba(0,0,0,0.4);
      backdrop-filter: blur(8px);
    }
    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #00bfff;
    }
    input, textarea {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 8px;
      margin-bottom: 15px;
      font-size: 14px;
      background: rgba(255,255,255,0.2);
      color: #fff;
      outline: none;
      transition: 0.3s;
    }
    input:focus, textarea:focus {
      background: rgba(255,255,255,0.3);
    }
    button {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 25px;
      background: #00bfff;
      color: white;
      font-weight: bold;
      font-size: 15px;
      cursor: pointer;
      transition: 0.3s;
    }
    button:hover {
      background: #0099cc;
      transform: scale(1.03);
    }
    p {
      text-align: center;
      margin-top: 15px;
    }
    a {
      color: #00bfff;
      text-decoration: none;
    }
    a:hover { text-decoration: underline; }
    .error {
      color: #ff7070;
      background: rgba(255,255,255,0.1);
      padding: 10px;
      border-radius: 8px;
      margin-bottom: 15px;
      text-align: center;
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>🛡️ Create SAFE Item</h2>
    <?php if (!empty($err)) echo "<div class='error'>".htmlspecialchars($err)."</div>"; ?>
    <form method="post">
      <input name="title" placeholder="Masukkan judul..." value="<?=htmlspecialchars($_POST['title'] ?? '')?>">
      <textarea name="content" rows="6" placeholder="Tulis isi konten..."><?=htmlspecialchars($_POST['content'] ?? '')?></textarea>
      <input type="hidden" name="csrf" value="<?=csrf_token()?>">
      <button>Buat Item</button>
    </form>
    <p><a href="list.php">⬅ Kembali ke List</a></p>
  </div>

</body>
</html>
