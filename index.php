<?php
// ============================================================
//  index.php  —  Presentation Layer (Ana Sayfa)
//  N-Katmanlı Mimari: UI → BL → DAL → Stored Procedure → DB
// ============================================================
require_once __DIR__ . '/bl/BusinessLayer.php';

$uyeBL   = new UyeBL();
$dersBL  = new DersBL();
$odesBL  = new OdemeBL();
$uyelBL  = new UyelikBL();

// ── POST işlemleri (BL üzerinden) ──
$mesaj = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $islem = $_POST['islem'] ?? '';
    if ($islem === 'uye_ekle') {
        $r = $uyeBL->ekle($_POST);
        $mesaj = $r['mesaj'];
    } elseif ($islem === 'uye_sil') {
        $r = $uyeBL->sil($_POST['id']);
        $mesaj = $r['mesaj'];
    } elseif ($islem === 'odeme_ekle') {
        $r = $odesBL->ekle($_POST);
        $mesaj = $r['mesaj'];
    } elseif ($islem === 'odeme_sil') {
        $r = $odesBL->sil($_POST['id']);
        $mesaj = $r['mesaj'];
    } elseif ($islem === 'ders_sil') {
        $r = $dersBL->sil($_POST['id']);
        $mesaj = $r['mesaj'];
    }
}

$aktifSayfa = $_GET['sayfa'] ?? 'uyeler';
$araFiltre  = $_GET['ara']   ?? '';

// Verileri çek
$uyeler   = $araFiltre ? $uyeBL->ara($araFiltre) : $uyeBL->hepsiniGetir();
$dersler  = $dersBL->hepsiniGetir();
$odemeler = $odesBL->hepsiniGetir();
$uyelikler= $uyelBL->hepsiniGetir();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FitLife Spor Salonu Yönetim Sistemi</title>
<style>
  :root {
    --primary: #00838f; --primary-dark: #005662; --primary-light: #e0f7fa;
    --accent: #f9a825; --danger: #e53935; --success: #43a047;
    --bg: #f4f6f9; --card: #fff; --text: #2c3e50; --muted: #78909c;
    --border: #e0e0e0; --radius: 10px;
  }
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: 'Segoe UI', sans-serif; background: var(--bg); color: var(--text); }

  /* NAV */
  .navbar {
    background: var(--primary-dark); color: #fff;
    display: flex; align-items: center; padding: 0 24px; height: 60px;
    box-shadow: 0 2px 8px rgba(0,0,0,.2);
  }
  .navbar .logo { font-size: 20px; font-weight: 700; letter-spacing: 1px; margin-right: 40px; }
  .navbar a {
    color: rgba(255,255,255,.75); text-decoration: none;
    padding: 8px 16px; border-radius: 6px; font-size: 14px; transition: .2s;
  }
  .navbar a:hover, .navbar a.active { background: rgba(255,255,255,.15); color: #fff; }

  /* LAYOUT */
  .container { max-width: 1200px; margin: 28px auto; padding: 0 20px; }
  .page { display: none; }
  .page.active { display: block; }

  /* CARDS */
  .card {
    background: var(--card); border-radius: var(--radius);
    box-shadow: 0 2px 8px rgba(0,0,0,.07); padding: 24px; margin-bottom: 24px;
  }
  .card-header {
    display: flex; justify-content: space-between; align-items: center;
    margin-bottom: 18px; padding-bottom: 14px; border-bottom: 1px solid var(--border);
  }
  .card-title { font-size: 17px; font-weight: 600; color: var(--primary-dark); }

  /* ALERT */
  .alert {
    padding: 12px 18px; border-radius: 8px; margin-bottom: 20px;
    background: var(--primary-light); color: var(--primary-dark); border-left: 4px solid var(--primary);
    font-size: 14px;
  }

  /* TABLE */
  table { width: 100%; border-collapse: collapse; font-size: 14px; }
  th { background: var(--primary-light); color: var(--primary-dark); padding: 11px 14px; text-align: left; }
  td { padding: 10px 14px; border-bottom: 1px solid var(--border); }
  tr:hover td { background: #f9fafb; }

  /* FORM */
  .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px; }
  .form-group label { display: block; font-size: 12px; font-weight: 600; color: var(--muted); margin-bottom: 5px; }
  .form-group input, .form-group select {
    width: 100%; padding: 9px 12px; border: 1px solid var(--border);
    border-radius: 7px; font-size: 14px; outline: none; transition: .2s;
  }
  .form-group input:focus, .form-group select:focus { border-color: var(--primary); }

  /* BUTTONS */
  .btn {
    padding: 9px 18px; border: none; border-radius: 7px;
    font-size: 14px; font-weight: 600; cursor: pointer; transition: .2s;
  }
  .btn-primary { background: var(--primary); color: #fff; }
  .btn-primary:hover { background: var(--primary-dark); }
  .btn-danger  { background: var(--danger); color: #fff; font-size: 12px; padding: 5px 12px; }
  .btn-danger:hover { opacity: .85; }
  .btn-sm { padding: 5px 12px; font-size: 12px; }

  /* BADGES */
  .badge {
    display: inline-block; padding: 3px 10px; border-radius: 20px;
    font-size: 11px; font-weight: 600;
  }
  .badge-aktif  { background: #e8f5e9; color: #2e7d32; }
  .badge-pasif  { background: #ffebee; color: #c62828; }
  .badge-dolu   { background: #fff3e0; color: #e65100; }

  /* SEARCH */
  .search-bar {
    display: flex; gap: 10px; margin-bottom: 16px;
  }
  .search-bar input {
    flex: 1; padding: 9px 14px; border: 1px solid var(--border);
    border-radius: 7px; font-size: 14px; outline: none;
  }
  .search-bar input:focus { border-color: var(--primary); }

  /* STATS */
  .stats { display: grid; grid-template-columns: repeat(4,1fr); gap: 16px; margin-bottom: 24px; }
  .stat-card {
    background: var(--card); border-radius: var(--radius);
    padding: 20px; text-align: center;
    box-shadow: 0 2px 8px rgba(0,0,0,.07);
    border-top: 4px solid var(--primary);
  }
  .stat-card .num  { font-size: 32px; font-weight: 700; color: var(--primary); }
  .stat-card .lbl  { font-size: 13px; color: var(--muted); margin-top: 4px; }

  /* ARCH INFO */
  .arch-box {
    background: #f0f4ff; border-left: 4px solid #3f51b5;
    border-radius: 8px; padding: 14px 18px; margin-bottom: 20px; font-size: 13px;
  }
  .arch-box strong { color: #3f51b5; }

  @media(max-width:700px) {
    .stats { grid-template-columns: repeat(2,1fr); }
    .form-grid { grid-template-columns: 1fr; }
    .navbar .logo { font-size: 15px; }
  }
</style>
</head>
<body>

<!-- ── NAVİGASYON ── -->
<nav class="navbar">
  <div class="logo">🏋️ FitLife</div>
  <a href="?sayfa=panel"    class="<?= $aktifSayfa==='panel'    ?'active':'' ?>">Panel</a>
  <a href="?sayfa=uyeler"   class="<?= $aktifSayfa==='uyeler'   ?'active':'' ?>">Üyeler</a>
  <a href="?sayfa=dersler"  class="<?= $aktifSayfa==='dersler'  ?'active':'' ?>">Dersler</a>
  <a href="?sayfa=uyelikler"class="<?= $aktifSayfa==='uyelikler'?'active':'' ?>">Üyelikler</a>
  <a href="?sayfa=odemeler" class="<?= $aktifSayfa==='odemeler' ?'active':'' ?>">Ödemeler</a>
</nav>

<div class="container">

<?php if ($mesaj): ?>
  <div class="alert"><?= htmlspecialchars($mesaj) ?></div>
<?php endif; ?>

<!-- ══════════════ PANEL ══════════════ -->
<?php if ($aktifSayfa === 'panel'): ?>
<div class="arch-box">
  <strong>N-Katmanlı Mimari:</strong>
  UI (index.php) → Business Layer (bl/) → Data Access Layer (dal/) → Stored Procedure → MySQL
</div>
<div class="stats">
  <div class="stat-card">
    <div class="num"><?= count($uyeler) ?></div>
    <div class="lbl">Toplam Üye</div>
  </div>
  <div class="stat-card">
    <div class="num"><?= count($dersler) ?></div>
    <div class="lbl">Aktif Ders</div>
  </div>
  <div class="stat-card">
    <div class="num"><?= count($uyelikler) ?></div>
    <div class="lbl">Üyelik</div>
  </div>
  <div class="stat-card">
    <div class="num"><?= count($odemeler) ?></div>
    <div class="lbl">Ödeme Kaydı</div>
  </div>
</div>

<!-- Son üyeler -->
<div class="card">
  <div class="card-header">
    <span class="card-title">Son Eklenen Üyeler</span>
  </div>
  <table>
    <tr><th>Ad Soyad</th><th>Telefon</th><th>Mail</th><th>Durum</th></tr>
    <?php foreach(array_slice($uyeler,0,5) as $u): ?>
    <tr>
      <td><?= htmlspecialchars($u['Ad'].' '.$u['Soyad']) ?></td>
      <td><?= htmlspecialchars($u['Telefon']) ?></td>
      <td><?= htmlspecialchars($u['Mail']) ?></td>
      <td>
        <?php $d = $uyeBL->aktifMi($u['ID']); ?>
        <span class="badge badge-<?= strtolower($d) ?>"><?= $d ?></span>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
</div>

<!-- Son ödemeler -->
<div class="card">
  <div class="card-header"><span class="card-title">Son Ödemeler</span></div>
  <table>
    <tr><th>Üye</th><th>Tarih</th><th>Tutar</th><th>Tür</th></tr>
    <?php foreach(array_slice($odemeler,0,5) as $o): ?>
    <tr>
      <td><?= htmlspecialchars($o['Üye']) ?></td>
      <td><?= htmlspecialchars($o['Tarih']) ?></td>
      <td><?= number_format($o['Tutar'],2) ?> ₺</td>
      <td><?= htmlspecialchars($o['Tür']) ?></td>
    </tr>
    <?php endforeach; ?>
  </table>
</div>

<!-- ══════════════ ÜYELER ══════════════ -->
<?php elseif ($aktifSayfa === 'uyeler'): ?>
<div class="card">
  <div class="card-header"><span class="card-title">Üye Ekle</span></div>
  <form method="POST">
    <input type="hidden" name="islem" value="uye_ekle">
    <div class="form-grid">
      <div class="form-group"><label>Ad</label><input name="ad" required></div>
      <div class="form-group"><label>Soyad</label><input name="soyad" required></div>
      <div class="form-group"><label>Telefon</label><input name="tel" required></div>
      <div class="form-group"><label>E-Posta</label><input name="mail" type="email" required></div>
      <div class="form-group"><label>Doğum Tarihi</label><input name="dogum" type="date" required></div>
      <div class="form-group"><label>Adres</label><input name="adres" required></div>
    </div>
    <br>
    <button class="btn btn-primary" type="submit">Üye Ekle</button>
  </form>
</div>

<div class="card">
  <div class="card-header"><span class="card-title">Üye Listesi</span></div>
  <form method="GET" class="search-bar">
    <input type="hidden" name="sayfa" value="uyeler">
    <input name="ara" placeholder="Ad, soyad veya telefon ile ara..." value="<?= htmlspecialchars($araFiltre) ?>">
    <button class="btn btn-primary btn-sm" type="submit">Ara</button>
    <?php if($araFiltre): ?><a href="?sayfa=uyeler" class="btn btn-primary btn-sm">Temizle</a><?php endif; ?>
  </form>
  <table>
    <tr><th>ID</th><th>Ad</th><th>Soyad</th><th>Telefon</th><th>Mail</th><th>Durum</th><th>İşlem</th></tr>
    <?php foreach($uyeler as $u): ?>
    <tr>
      <td style="font-size:11px;color:var(--muted)"><?= substr($u['ID'],0,8) ?>...</td>
      <td><?= htmlspecialchars($u['Ad']) ?></td>
      <td><?= htmlspecialchars($u['Soyad']) ?></td>
      <td><?= htmlspecialchars($u['Telefon']) ?></td>
      <td><?= htmlspecialchars($u['Mail']) ?></td>
      <td>
        <?php $d = $uyeBL->aktifMi($u['ID']); ?>
        <span class="badge badge-<?= strtolower($d) ?>"><?= $d ?></span>
      </td>
      <td>
        <form method="POST" onsubmit="return confirm('Üye silinsin mi?')">
          <input type="hidden" name="islem" value="uye_sil">
          <input type="hidden" name="id" value="<?= $u['ID'] ?>">
          <input type="hidden" name="sayfa_don" value="uyeler">
          <button class="btn btn-danger" type="submit">Sil</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
</div>

<!-- ══════════════ DERSLER ══════════════ -->
<?php elseif ($aktifSayfa === 'dersler'): ?>
<div class="card">
  <div class="card-header"><span class="card-title">Ders Listesi</span></div>
  <table>
    <tr><th>Ders Adı</th><th>Antrenör</th><th>Gün</th><th>Saat</th><th>Kapasite</th><th>Doluluk</th><th>İşlem</th></tr>
    <?php foreach($dersler as $d):
      $oran = $dersBL->doluluk($d['ders_id']);
    ?>
    <tr>
      <td><?= htmlspecialchars($d['ders_ad']) ?></td>
      <td><?= htmlspecialchars($d['antrenor_ad'].' '.$d['antrenor_soyad']) ?></td>
      <td><?= htmlspecialchars($d['gun']) ?></td>
      <td><?= htmlspecialchars($d['saat']) ?></td>
      <td><?= $d['kapasite'] ?></td>
      <td>
        <span class="badge <?= $oran>=100?'badge-dolu':($oran>=70?'badge-pasif':'badge-aktif') ?>">
          %<?= $oran ?>
        </span>
      </td>
      <td>
        <form method="POST" onsubmit="return confirm('Ders silinsin mi?')">
          <input type="hidden" name="islem" value="ders_sil">
          <input type="hidden" name="id" value="<?= $d['ders_id'] ?>">
          <button class="btn btn-danger" type="submit">Sil</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
</div>

<!-- ══════════════ ÜYELİKLER ══════════════ -->
<?php elseif ($aktifSayfa === 'uyelikler'): ?>
<div class="card">
  <div class="card-header"><span class="card-title">Üyelik Listesi</span></div>
  <table>
    <tr><th>Üye</th><th>Paket</th><th>Başlangıç</th><th>Bitiş</th><th>Durum</th><th>İşlem</th></tr>
    <?php foreach($uyelikler as $u): ?>
    <tr>
      <td><?= htmlspecialchars($u['uye_ad'].' '.$u['uye_soyad']) ?></td>
      <td><?= htmlspecialchars($u['paket_ad']) ?></td>
      <td><?= $u['baslangic'] ?></td>
      <td><?= $u['bitis'] ?></td>
      <td><span class="badge badge-<?= strtolower($u['durum']) ?>"><?= $u['durum'] ?></span></td>
      <td>
        <form method="POST" onsubmit="return confirm('Üyelik silinsin mi?')">
          <input type="hidden" name="islem" value="uyelik_sil">
          <input type="hidden" name="id" value="<?= $u['uyelik_id'] ?>">
          <button class="btn btn-danger" type="submit">Sil</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
</div>

<!-- ══════════════ ÖDEMELER ══════════════ -->
<?php elseif ($aktifSayfa === 'odemeler'): ?>
<div class="card">
  <div class="card-header"><span class="card-title">Ödeme Ekle</span></div>
  <form method="POST">
    <input type="hidden" name="islem" value="odeme_ekle">
    <div class="form-grid">
      <div class="form-group">
        <label>Üye</label>
        <select name="uye_id" required>
          <option value="">Seçiniz...</option>
          <?php foreach($uyeler as $u): ?>
          <option value="<?= $u['ID'] ?>"><?= htmlspecialchars($u['Ad'].' '.$u['Soyad']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label>Tutar (₺)</label><input name="tutar" type="number" step="0.01" min="1" required></div>
      <div class="form-group">
        <label>Ödeme Türü</label>
        <select name="tur" required>
          <option>Nakit</option>
          <option>Kredi Kartı</option>
          <option>Banka Transferi</option>
        </select>
      </div>
      <div class="form-group"><label>Açıklama</label><input name="aciklama" value=""></div>
    </div>
    <br>
    <button class="btn btn-primary" type="submit">Ödeme Kaydet</button>
  </form>
</div>

<div class="card">
  <div class="card-header"><span class="card-title">Ödeme Listesi</span></div>
  <table>
    <tr><th>Üye</th><th>Tarih</th><th>Tutar</th><th>Tür</th><th>Açıklama</th><th>İşlem</th></tr>
    <?php foreach($odemeler as $o): ?>
    <tr>
      <td><?= htmlspecialchars($o['Üye']) ?></td>
      <td><?= htmlspecialchars($o['Tarih']) ?></td>
      <td><?= number_format($o['Tutar'],2) ?> ₺</td>
      <td><?= htmlspecialchars($o['Tür']) ?></td>
      <td><?= htmlspecialchars($o['Açıklama']) ?></td>
      <td>
        <form method="POST" onsubmit="return confirm('Ödeme silinsin mi?')">
          <input type="hidden" name="islem" value="odeme_sil">
          <input type="hidden" name="id" value="<?= $o['odeme_id'] ?>">
          <button class="btn btn-danger" type="submit">Sil</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
</div>

<?php endif; ?>
</div><!-- /container -->
</body>
</html>
