<?php

$root = __DIR__;
$exclude = ['.', '..', 'index.php', '.git', 'node_modules', 'assets'];

$meta = [
    'sqlinjection' => ['title'=>'SQL Injection','desc'=>'Latihan eksploitasi SQL Injection sederhana.'],
    'xss' => ['title'=>'XSS (Cross-Site Scripting)','desc'=>'Latihan serangan XSS dan cara mitigasinya.','entry'=>'login.php'],
    'upload-vul' => ['title'=>'Upload Vulnerability','desc'=>'Latihan keamanan dalam file upload.'],
    'broken-access-control' => ['title'=>'Broken Access Control','desc'=>'Latihan mengamankan hak akses antar user.'],
];

$items = [];
foreach (scandir($root) as $entry) {
    if (in_array($entry, $exclude)) continue;
    if (is_dir($root . DIRECTORY_SEPARATOR . $entry)) $items[] = $entry;
}
sort($items, SORT_NATURAL | SORT_FLAG_CASE);

function build_href($folder, $meta_item = []) {
    if (!empty($meta_item['entry'])) return htmlspecialchars($folder . '/' . ltrim($meta_item['entry'],'/'));
    return htmlspecialchars($folder . '/');
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Portal Keamanan Web</title>

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');
    :root {
      --primary: #66bb6a;        /* hijau lembut */
      --primary-dark: #388e3c;   /* hijau tua */
      --bg: linear-gradient(135deg, #e8f5e9, #c8e6c9); /* latar belakang hijau muda */
      --card-bg: #ffffff;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background: var(--bg);
      color: #333;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    header {
      text-align: center;
      padding: 50px 20px;
      background: rgba(255,255,255,0.6);
      backdrop-filter: blur(8px);
      border-bottom: 1px solid rgba(0,0,0,0.1);
    }

    header img {
      width: 90px;
      animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
    }

    header h1 {
      font-size: 2rem;
      font-weight: 600;
      margin-top: 15px;
      color: var(--primary-dark);
    }

    header p {
      font-size: 1rem;
      opacity: 0.8;
      color: #2e7d32;
    }

    main {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 25px;
      padding: 50px;
      flex: 1;
    }

    .card {
      background: var(--card-bg);
      color: #333;
      border-radius: 20px;
      padding: 25px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.1);
      text-align: center;
      transition: all 0.3s ease;
    }

    .card:hover {
      transform: translateY(-10px);
      box-shadow: 0 10px 25px rgba(56, 142, 60, 0.25);
    }

    .card h3 {
      color: var(--primary);
      margin-bottom: 10px;
    }

    .card p {
      margin-bottom: 20px;
      color: #555;
    }

    .btn {
      display: inline-block;
      padding: 10px 20px;
      background: var(--primary);
      color: #fff;
      border-radius: 25px;
      text-decoration: none;
      transition: background 0.3s ease, transform 0.2s ease;
      font-weight: 500;
    }

    .btn:hover {
      background: var(--primary-dark);
      transform: scale(1.05);
    }

    footer {
      text-align: center;
      padding: 15px;
      background: rgba(255,255,255,0.3);
      font-size: 0.9rem;
      color: var(--primary-dark);
    }

    .notice {
      grid-column: 1 / -1;
      text-align: center;
      font-size: 1.1rem;
      color: #2e7d32;
    }
  </style>
</head>
<body>

  <header>
    <img src="assets/brain-icon.png" alt="Brain Icon" onerror="this.src='https://cdn-icons-png.flaticon.com/512/1995/1995524.png'">
    <h1>Portal Keamanan Web</h1>
    <p>Kumpulan latihan keamanan aplikasi web berbasis PHP</p>
  </header>

  <main>
    <?php if(count($items) === 0): ?>
      <div class="notice">Tidak ada folder praktikum ditemukan.</div>
    <?php endif; ?>

    <?php foreach($items as $folder):
        $defaultTitle = ucwords(str_replace(['-','_'],' ',$folder));
        $title = $meta[$folder]['title'] ?? $defaultTitle;
        $desc  = $meta[$folder]['desc']  ?? 'Buka praktikum ' . $title . '.';
        $href  = build_href($folder, $meta[$folder] ?? []);
    ?>
      <article class="card">
        <h3><?= htmlspecialchars($title) ?></h3>
        <p><?= htmlspecialchars($desc) ?></p>
        <a class="btn" href="<?= $href ?>">Buka Praktikum</a>
      </article>
    <?php endforeach; ?>
  </main>

  <footer>
    &copy; <?= date('Y') ?> Portal Keamanan Web — Praktikum Keamanan Web
  </footer>

</body>
</html>
