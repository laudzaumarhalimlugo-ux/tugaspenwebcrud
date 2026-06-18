<?php
require_once 'db.php';

// ─── AUTO CREATE TABLE ───────────────────────────────────────
$conn->query("CREATE TABLE IF NOT EXISTS projects (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nama        VARCHAR(100)  NOT NULL,
    deskripsi   TEXT          NOT NULL,
    teknologi   VARCHAR(200)  NOT NULL,
    link_github VARCHAR(255)  DEFAULT '',
    created_at  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
)");

$check = $conn->query("SELECT COUNT(*) as c FROM projects")->fetch_assoc();
if ($check['c'] == 0) {
    $conn->query("INSERT INTO projects (nama, deskripsi, teknologi, link_github) VALUES
        ('Sudoku Solver','Backtracking + constraint propagation + MRV heuristik untuk puzzle 9x9','Python, Algorithm','https://github.com'),
        ('Floyd-Warshall APSP','All-Pairs Shortest Path dengan rekonstruksi jalur dan deteksi negative cycle','Python, Graph Theory','https://github.com'),
        ('Student Academic Guide','Aplikasi mobile panduan akademik mahasiswa multi-screen','React Native, Expo SDK 54','https://github.com'),
        ('Laudza Agent','Voice Intelligence Agent berbasis Speech Recognition dan AI backend','PHP, JavaScript, AI','https://github.com')
    ");
}

// ─── CRUD ────────────────────────────────────────────────────
$msg = null;
$edit_data = null;

if (isset($_POST['action']) && $_POST['action'] === 'create') {
    $nama = $conn->real_escape_string(trim($_POST['nama']));
    $desk = $conn->real_escape_string(trim($_POST['deskripsi']));
    $tek  = $conn->real_escape_string(trim($_POST['teknologi']));
    $link = $conn->real_escape_string(trim($_POST['link_github']));
    if ($nama && $desk && $tek) {
        $conn->query("INSERT INTO projects (nama,deskripsi,teknologi,link_github) VALUES ('$nama','$desk','$tek','$link')");
        $msg = ['ok', 'Proyek berhasil ditambahkan!'];
    } else {
        $msg = ['err', 'Nama, deskripsi, dan teknologi wajib diisi.'];
    }
}

if (isset($_POST['action']) && $_POST['action'] === 'update') {
    $id   = (int)$_POST['id'];
    $nama = $conn->real_escape_string(trim($_POST['nama']));
    $desk = $conn->real_escape_string(trim($_POST['deskripsi']));
    $tek  = $conn->real_escape_string(trim($_POST['teknologi']));
    $link = $conn->real_escape_string(trim($_POST['link_github']));
    $conn->query("UPDATE projects SET nama='$nama',deskripsi='$desk',teknologi='$tek',link_github='$link' WHERE id=$id");
    $msg = ['ok', 'Proyek berhasil diperbarui!'];
}

if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM projects WHERE id=".(int)$_GET['delete']);
    $msg = ['ok', 'Proyek berhasil dihapus.'];
}

if (isset($_GET['edit'])) {
    $r = $conn->query("SELECT * FROM projects WHERE id=".(int)$_GET['edit']);
    if ($r && $r->num_rows) $edit_data = $r->fetch_assoc();
}

$projects = [];
$r = $conn->query("SELECT * FROM projects ORDER BY created_at DESC");
while ($row = $r->fetch_assoc()) $projects[] = $row;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laudza Umar Halim Lugo — Portofolio</title>
<link href="https://fonts.googleapis.com/css2?family=Share+Tech+Mono&family=Orbitron:wght@400;700;900&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --bg:#050709;--sur:#0b0f14;--card:#0f1520;--bdr:#1a2535;
  --neon:#00ffe7;--neon2:#bf00ff;--neon3:#ff6b35;--gold:#ffd700;
  --txt:#c8d8e8;--mute:#4a6070;--danger:#ff3e5e;--ok:#00e676;
  --fd:'Orbitron',monospace;--fm:'Share Tech Mono',monospace;--fb:'Inter',sans-serif;
}
html{scroll-behavior:smooth}
body{background:var(--bg);color:var(--txt);font-family:var(--fb);min-height:100vh;overflow-x:hidden}
body::before{content:'';position:fixed;inset:0;
  background-image:linear-gradient(rgba(0,255,231,.025) 1px,transparent 1px),
    linear-gradient(90deg,rgba(0,255,231,.025) 1px,transparent 1px);
  background-size:48px 48px;pointer-events:none;z-index:0}
body::after{content:'';position:fixed;inset:0;
  background:repeating-linear-gradient(0deg,transparent,transparent 2px,rgba(0,0,0,.1) 2px,rgba(0,0,0,.1) 4px);
  pointer-events:none;z-index:1}
.page{position:relative;z-index:2}

/* NAV */
nav{position:sticky;top:0;z-index:200;background:rgba(5,7,9,.94);
  backdrop-filter:blur(14px);border-bottom:1px solid var(--bdr);
  padding:0 clamp(20px,5vw,80px);display:flex;align-items:center;
  justify-content:space-between;height:64px}
.nav-brand{font-family:var(--fd);font-size:16px;font-weight:900;letter-spacing:2px;
  color:var(--neon);text-shadow:0 0 14px rgba(0,255,231,.55);text-decoration:none}
.nav-links{display:flex;gap:28px;list-style:none}
.nav-links a{font-family:var(--fm);font-size:11px;letter-spacing:2px;
  color:var(--mute);text-decoration:none;text-transform:uppercase;transition:color .2s}
.nav-links a:hover{color:var(--neon)}

/* HERO */
.hero{min-height:100vh;display:flex;flex-direction:column;align-items:center;
  justify-content:center;text-align:center;padding:80px clamp(20px,5vw,80px);position:relative}
.hero-eye{font-family:var(--fm);font-size:11px;letter-spacing:5px;color:var(--neon);
  text-transform:uppercase;margin-bottom:28px;opacity:.7}

/* ── FOTO PROFIL ── */
.foto-wrap{position:relative;width:160px;height:160px;margin:0 auto 32px}
.foto-wrap::before{
  content:'';position:absolute;inset:-4px;
  background:linear-gradient(135deg,var(--neon),var(--neon2),var(--neon3));
  border-radius:50%;animation:spin-border 4s linear infinite;z-index:0}
.foto-wrap::after{
  content:'';position:absolute;inset:-8px;
  border:1px solid rgba(0,255,231,.2);border-radius:50%;z-index:0}
@keyframes spin-border{0%{filter:hue-rotate(0deg)}100%{filter:hue-rotate(360deg)}}
.foto-profil{
  /* ══════════════════════════════════════════════
     GANTI src="" DENGAN PATH FOTO KAMU
     Contoh: src="foto.jpg"
             src="img/laudza.png"
             src="https://link-foto-kamu.com/foto.jpg"
  ══════════════════════════════════════════════ */
  width:152px;height:152px;
  border-radius:50%;
  object-fit:cover;
  object-position:center top;
  position:relative;z-index:1;
  border:3px solid var(--bg);
  display:block;margin:4px auto 0;
}
/* Placeholder jika foto belum dipasang */
.foto-placeholder{
  width:152px;height:152px;border-radius:50%;
  background:var(--card);border:3px solid var(--bg);
  display:flex;flex-direction:column;align-items:center;justify-content:center;
  position:relative;z-index:1;margin:4px auto 0;
  font-family:var(--fm);font-size:10px;letter-spacing:1px;color:var(--mute);
  text-align:center;line-height:1.6}

.hero-name{font-family:var(--fd);font-size:clamp(28px,6vw,60px);font-weight:900;
  line-height:1.1;background:linear-gradient(135deg,#fff 0%,var(--neon) 55%,var(--neon2) 100%);
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
  margin-bottom:6px;animation:glitch 6s ease-in-out infinite}
@keyframes glitch{
  0%,100%{text-shadow:0 0 22px rgba(0,255,231,.45)}
  25%{text-shadow:-2px 0 var(--neon2),2px 0 var(--neon3)}
  75%{text-shadow:2px 0 var(--neon2),-2px 0 var(--neon3)}}
.hero-role{font-family:var(--fm);font-size:clamp(12px,2vw,16px);color:var(--mute);
  letter-spacing:3px;margin-bottom:28px}
.hero-role span{color:var(--neon3)}
.hero-desc{max-width:520px;font-size:15px;line-height:1.85;opacity:.8;margin-bottom:40px}
.neon-line{width:100px;height:2px;
  background:linear-gradient(90deg,transparent,var(--neon),transparent);
  margin:0 auto 40px}
.stats{display:flex;gap:40px;flex-wrap:wrap;justify-content:center;margin-bottom:44px}
.stat-num{font-family:var(--fd);font-size:36px;font-weight:700;color:var(--neon);
  text-shadow:0 0 18px rgba(0,255,231,.4);display:block}
.stat-lbl{font-family:var(--fm);font-size:10px;letter-spacing:3px;
  color:var(--mute);text-transform:uppercase;margin-top:4px}
.btns{display:flex;gap:14px;flex-wrap:wrap;justify-content:center}
.btn{font-family:var(--fm);font-size:12px;letter-spacing:2px;text-transform:uppercase;
  padding:13px 30px;border:none;cursor:pointer;text-decoration:none;
  display:inline-flex;align-items:center;gap:8px;transition:all .25s;
  clip-path:polygon(0 0,calc(100% - 10px) 0,100% 10px,100% 100%,10px 100%,0 calc(100% - 10px))}
.btn-p{background:var(--neon);color:#000;font-weight:700}
.btn-p:hover{background:#fff;box-shadow:0 0 22px rgba(0,255,231,.55);transform:translateY(-2px)}
.btn-g{background:transparent;color:var(--neon);border:1px solid var(--neon)}
.btn-g:hover{background:rgba(0,255,231,.08);box-shadow:0 0 14px rgba(0,255,231,.3);transform:translateY(-2px)}
.scroll-hint{position:absolute;bottom:28px;left:50%;transform:translateX(-50%);
  font-family:var(--fm);font-size:10px;letter-spacing:3px;color:var(--mute);
  text-transform:uppercase;display:flex;flex-direction:column;align-items:center;gap:8px;
  animation:bounce 2s ease-in-out infinite}
@keyframes bounce{0%,100%{transform:translateX(-50%) translateY(0)}50%{transform:translateX(-50%) translateY(6px)}}
.scroll-arrow{width:1px;height:28px;background:linear-gradient(var(--neon),transparent)}

/* SECTION */
section{padding:clamp(56px,7vw,110px) clamp(20px,7vw,110px)}
.sec-eye{font-family:var(--fm);font-size:10px;letter-spacing:4px;color:var(--neon);
  text-transform:uppercase;margin-bottom:10px;display:block;opacity:.7}
.sec-title{font-family:var(--fd);font-size:clamp(26px,3.5vw,40px);font-weight:700;
  color:#fff;letter-spacing:-.5px;margin-bottom:48px}
.sec-title span{color:var(--neon)}

/* ABOUT */
#about{background:var(--sur)}
.about-grid{display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:start}
@media(max-width:768px){.about-grid{grid-template-columns:1fr}}
.about-text p{font-size:15px;line-height:1.9;opacity:.85;margin-bottom:14px}
.skills{display:flex;flex-wrap:wrap;gap:9px;margin-top:20px}
.sk{font-family:var(--fm);font-size:11px;letter-spacing:1px;padding:5px 13px;border:1px solid;
  clip-path:polygon(0 0,calc(100% - 6px) 0,100% 6px,100% 100%,6px 100%,0 calc(100% - 6px))}
.sk.a{border-color:var(--neon);color:var(--neon)}
.sk.b{border-color:var(--gold);color:var(--gold)}
.sk.c{border-color:var(--neon2);color:var(--neon2)}
.sk.d{border-color:var(--neon3);color:var(--neon3)}
.info-list{display:flex;flex-direction:column;gap:12px}
.info-row{display:flex;gap:14px;padding:14px;background:var(--card);border:1px solid var(--bdr);align-items:flex-start}
.info-lbl{font-family:var(--fm);font-size:10px;letter-spacing:2px;color:var(--neon);
  text-transform:uppercase;min-width:96px;opacity:.7}
.info-val{font-size:13px}

/* PROJECTS */
#projects{background:var(--bg)}
.proj-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:22px}
.proj-card{background:var(--card);border:1px solid var(--bdr);padding:26px;position:relative;
  clip-path:polygon(0 0,calc(100% - 16px) 0,100% 16px,100% 100%,16px 100%,0 calc(100% - 16px));
  transition:border-color .25s,transform .25s}
.proj-card:hover{border-color:rgba(0,255,231,.3);transform:translateY(-4px)}
.proj-card::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;
  background:linear-gradient(90deg,var(--neon),var(--neon2));opacity:0;transition:opacity .25s}
.proj-card:hover::before{opacity:1}
.proj-id{font-family:var(--fm);font-size:10px;color:var(--neon);letter-spacing:3px;opacity:.5;margin-bottom:10px}
.proj-name{font-family:var(--fd);font-size:15px;font-weight:700;color:#fff;margin-bottom:9px}
.proj-desc{font-size:13px;line-height:1.7;color:var(--mute);margin-bottom:14px}
.proj-tech{display:flex;flex-wrap:wrap;gap:5px;margin-bottom:18px}
.tbadge{font-family:var(--fm);font-size:10px;letter-spacing:1px;padding:3px 9px;
  background:rgba(0,255,231,.06);border:1px solid rgba(0,255,231,.2);color:var(--neon)}
.proj-acts{display:flex;gap:7px;align-items:center;flex-wrap:wrap}
.ab{font-family:var(--fm);font-size:10px;letter-spacing:1px;padding:6px 13px;
  border:none;cursor:pointer;text-decoration:none;display:inline-flex;transition:all .2s;
  clip-path:polygon(0 0,calc(100% - 6px) 0,100% 6px,100% 100%,6px 100%,0 calc(100% - 6px))}
.ab-edit{background:rgba(191,0,255,.12);color:var(--neon2);border:1px solid rgba(191,0,255,.3)}
.ab-edit:hover{background:rgba(191,0,255,.28)}
.ab-del{background:rgba(255,62,94,.08);color:var(--danger);border:1px solid rgba(255,62,94,.3)}
.ab-del:hover{background:rgba(255,62,94,.22)}
.ab-gh{background:rgba(0,255,231,.07);color:var(--neon);border:1px solid rgba(0,255,231,.2)}
.ab-gh:hover{background:rgba(0,255,231,.17)}

/* CRUD FORM */
#crud{background:var(--sur)}
.form-wrap{max-width:700px}
.form-panel{background:var(--card);border:1px solid var(--bdr);padding:38px;position:relative;
  clip-path:polygon(0 0,calc(100% - 20px) 0,100% 20px,100% 100%,20px 100%,0 calc(100% - 20px))}
.form-panel::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;
  background:linear-gradient(90deg,var(--neon),var(--neon2),var(--neon3))}
.form-head{font-family:var(--fd);font-size:17px;font-weight:700;color:#fff;margin-bottom:30px}
.form-head span{color:var(--neon)}
.fgrid{display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-bottom:18px}
@media(max-width:560px){.fgrid{grid-template-columns:1fr}}
.fg{display:flex;flex-direction:column;gap:7px}
.fg.full{grid-column:1/-1}
.flbl{font-family:var(--fm);font-size:10px;letter-spacing:2px;color:var(--neon);
  text-transform:uppercase;opacity:.7}
.finp,.ftxt{background:var(--sur);border:1px solid var(--bdr);color:var(--txt);
  font-family:var(--fm);font-size:13px;padding:11px 15px;outline:none;
  transition:border-color .2s,box-shadow .2s;resize:vertical;width:100%}
.finp:focus,.ftxt:focus{border-color:rgba(0,255,231,.4);box-shadow:0 0 0 3px rgba(0,255,231,.07)}
.form-acts{display:flex;gap:12px;margin-top:24px;flex-wrap:wrap}
.alert{padding:13px 18px;font-family:var(--fm);font-size:12px;letter-spacing:1px;
  margin-bottom:22px;border-left:3px solid;max-width:700px}
.alert-ok{background:rgba(0,230,118,.08);border-color:var(--ok);color:var(--ok)}
.alert-err{background:rgba(255,62,94,.08);border-color:var(--danger);color:var(--danger)}

/* FOOTER */
footer{background:var(--sur);border-top:1px solid var(--bdr);
  padding:36px clamp(20px,7vw,110px);display:flex;align-items:center;
  justify-content:space-between;flex-wrap:wrap;gap:14px}
.foot-brand{font-family:var(--fd);font-size:13px;font-weight:700;color:var(--neon);letter-spacing:3px}
.foot-copy{font-family:var(--fm);font-size:11px;color:var(--mute);letter-spacing:1px}
</style>
</head>
<body>
<div class="page">

<!-- NAV -->
<nav>
  <a class="nav-brand" href="#">LAUDZA.DEV</a>
  <ul class="nav-links">
    <li><a href="#about">Tentang</a></li>
    <li><a href="#projects">Proyek</a></li>
    <li><a href="#crud">Kelola</a></li>
  </ul>
</nav>

<!-- HERO -->
<section class="hero">
  <span class="hero-eye">// Portofolio Digital</span>

  <!-- ══════════════════════════════════════════
       FOTO PROFIL
       Cara pasang: ganti src="" dengan nama file foto kamu
       Contoh: src="foto.jpg"  (taruh foto.jpg di folder yang sama)
               src="img/laudza.jpg"
       ══════════════════════════════════════════ -->
  <div class="foto-wrap">
    <img
      class="foto-profil"
      src="laudzapengabdianbukittinggi.png"
      alt="Foto Laudza Umar Halim Lugo"
      onerror="this.style.display='none';this.nextElementSibling.style.display='flex'"
    >
    <div class="foto-placeholder" style="display:none">
      📷<br>Pasang<br>Foto di sini
    </div>
  </div>

  <h1 class="hero-name">LAUDZA UMAR<br>HALIM LUGO</h1>
  <p class="hero-role">Mahasiswa <span>Teknik Informatika</span> · UIR</p>
  <p class="hero-desc">Membangun solusi algoritmik dan aplikasi yang efisien. Passionate dalam machine learning, mobile development, dan analisis algoritma.</p>
  <div class="neon-line"></div>
  <div class="stats">
    <div><span class="stat-num"><?= count($projects) ?></span><span class="stat-lbl">Proyek</span></div>
    <div><span class="stat-num">6+</span><span class="stat-lbl">Matakuliah</span></div>
    <div><span class="stat-num">3</span><span class="stat-lbl">Tahun Belajar</span></div>
  </div>
  <div class="btns">
    <a class="btn btn-p" href="#projects">Lihat Proyek</a>
    <a class="btn btn-g" href="#about">Tentang Saya</a>
  </div>
  <div class="scroll-hint"><span>Scroll</span><div class="scroll-arrow"></div></div>
</section>

<!-- ABOUT -->
<section id="about">
  <span class="sec-eye">// 01 · Tentang</span>
  <h2 class="sec-title">Siapa <span>Saya?</span></h2>
  <div class="about-grid">
    <div class="about-text">
      <p>Saya adalah mahasiswa Teknik Informatika Universitas Islam Riau yang memiliki minat besar dalam pengembangan perangkat lunak, algoritma, dan kecerdasan buatan.</p>
      <p>Dengan latar belakang proyek yang beragam — mulai dari algoritma pencarian graf, machine learning, hingga aplikasi mobile React Native dan Voice AI Agent — saya terus belajar dan berkembang di berbagai bidang teknologi.</p>
      <div class="skills">
        <span class="sk a">Python</span><span class="sk b">JavaScript</span>
        <span class="sk c">PHP</span><span class="sk d">Machine Learning</span>
        <span class="sk b">React Native</span><span class="sk a">Algorithm</span>
        <span class="sk c">MySQL</span><span class="sk d">Arduino</span>
      </div>
    </div>
    <div class="info-list">
      <div class="info-row"><span class="info-lbl">Nama</span><span class="info-val">Laudza Umar Halim Lugo</span></div>
      <div class="info-row"><span class="info-lbl">Universitas</span><span class="info-val">Universitas Islam Riau</span></div>
      <div class="info-row"><span class="info-lbl">Jurusan</span><span class="info-val">Teknik Informatika</span></div>
      <div class="info-row"><span class="info-lbl">Lokasi</span><span class="info-val">Pekanbaru, Riau</span></div>
      <div class="info-row"><span class="info-lbl">Fokus</span><span class="info-val">Algoritma, ML, Mobile Dev, AI</span></div>
    </div>
  </div>
</section>

<!-- PROJECTS -->
<section id="projects">
  <span class="sec-eye">// 02 · Proyek</span>
  <h2 class="sec-title">Hasil <span>Karya</span></h2>

  <?php if ($msg && isset($_GET['delete'])): ?>
  <div class="alert alert-<?= $msg[0]==='ok'?'ok':'err' ?>">&gt; <?= htmlspecialchars($msg[1]) ?></div>
  <?php endif; ?>

  <div class="proj-grid">
    <?php if (empty($projects)): ?>
    <p style="color:var(--mute);font-family:var(--fm);font-size:13px;">Belum ada proyek.</p>
    <?php else: ?>
    <?php foreach ($projects as $i => $p): ?>
    <div class="proj-card">
      <div class="proj-id">PROJ_<?= str_pad($i+1,3,'0',STR_PAD_LEFT) ?></div>
      <h3 class="proj-name"><?= htmlspecialchars($p['nama']) ?></h3>
      <p class="proj-desc"><?= htmlspecialchars($p['deskripsi']) ?></p>
      <div class="proj-tech">
        <?php foreach (explode(',', $p['teknologi']) as $t): ?>
        <span class="tbadge"><?= htmlspecialchars(trim($t)) ?></span>
        <?php endforeach; ?>
      </div>
      <div class="proj-acts">
        <?php if ($p['link_github']): ?>
        <a class="ab ab-gh" href="<?= htmlspecialchars($p['link_github']) ?>" target="_blank">GitHub</a>
        <?php endif; ?>
        <a class="ab ab-edit" href="?edit=<?= $p['id'] ?>#crud">Edit</a>
        <a class="ab ab-del" href="?delete=<?= $p['id'] ?>#projects"
           onclick="return confirm('Hapus proyek ini?')">Hapus</a>
      </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
  </div>
</section>

<!-- CRUD FORM -->
<section id="crud">
  <span class="sec-eye">// 03 · Kelola</span>
  <h2 class="sec-title"><?= $edit_data ? 'Edit' : 'Tambah' ?> <span>Proyek</span></h2>

  <?php if ($msg && !isset($_GET['delete'])): ?>
  <div class="alert alert-<?= $msg[0]==='ok'?'ok':'err' ?>">&gt; <?= htmlspecialchars($msg[1]) ?></div>
  <?php endif; ?>

  <div class="form-wrap">
    <div class="form-panel">
      <p class="form-head">
        <?= $edit_data
          ? '// <span>EDIT</span> DATA PROYEK #'.$edit_data['id']
          : '// <span>INPUT</span> DATA PROYEK BARU' ?>
      </p>
      <form method="POST" action="<?= $edit_data ? '?edit='.$edit_data['id'] : '' ?>#crud">
        <input type="hidden" name="action" value="<?= $edit_data ? 'update' : 'create' ?>">
        <?php if ($edit_data): ?>
        <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
        <?php endif; ?>
        <div class="fgrid">
          <div class="fg">
            <label class="flbl" for="nama">Nama Proyek *</label>
            <input class="finp" type="text" id="nama" name="nama"
              placeholder="ex: Laudza Agent"
              value="<?= $edit_data ? htmlspecialchars($edit_data['nama']) : '' ?>" required>
          </div>
          <div class="fg">
            <label class="flbl" for="tek">Teknologi *</label>
            <input class="finp" type="text" id="tek" name="teknologi"
              placeholder="ex: PHP, JavaScript"
              value="<?= $edit_data ? htmlspecialchars($edit_data['teknologi']) : '' ?>" required>
          </div>
          <div class="fg full">
            <label class="flbl" for="desk">Deskripsi *</label>
            <textarea class="ftxt" id="desk" name="deskripsi" rows="4"
              placeholder="Jelaskan proyek secara singkat..." required><?= $edit_data ? htmlspecialchars($edit_data['deskripsi']) : '' ?></textarea>
          </div>
          <div class="fg full">
            <label class="flbl" for="link">Link GitHub</label>
            <input class="finp" type="url" id="link" name="link_github"
              placeholder="https://github.com/username/repo"
              value="<?= $edit_data ? htmlspecialchars($edit_data['link_github']) : '' ?>">
          </div>
        </div>
        <div class="form-acts">
          <button class="btn btn-p" type="submit"><?= $edit_data ? '💾 Simpan' : '+ Tambah' ?></button>
          <?php if ($edit_data): ?>
          <a class="btn btn-g" href="#crud">✕ Batal</a>
          <?php endif; ?>
        </div>
      </form>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <span class="foot-brand">LAUDZA.DEV</span>
  <span class="foot-copy">© 2025 · Laudza Umar Halim Lugo · Teknik Informatika UIR · Pekanbaru</span>
</footer>

</div>
</body>
</html>     