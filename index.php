<?php
session_start();
include 'db.php';
include 'decrypt_functions.php';

// Pastikan user sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Ambil data session
$username = htmlspecialchars($_SESSION['username'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$encrypted = isset($_SESSION['password_encrypted']) ? $_SESSION['password_encrypted'] : '';
$metode_session = isset($_SESSION['metode']) ? strtolower($_SESSION['metode']) : '';

// Hasil proses dekripsi / verifikasi
$alert_html = '';
$decrypted_plain = null;
$verification_html = '';

// Proses form dekripsi/cek
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action === 'decrypt_rc4') {
        // Tekan tombol decrypt RC4 — gunakan kunci yang sama saat enkripsi
        $kunci = 'kunciRahasia'; // sesuaikan jika kamu mengubah kunci di register.php
        $dec = rc4_decrypt_hex($kunci, $encrypted);
        if ($dec === false) {
            $alert_html = "<div class='alert alert-danger'>Gagal mendekripsi RC4 (format data tidak valid).</div>";
        } else {
            $decrypted_plain = htmlspecialchars($dec, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $alert_html = "<div class='alert alert-success'>Dekripsi RC4 berhasil.</div>";
        }
    }

    if ($action === 'verify_candidate') {
        $candidate = isset($_POST['candidate']) ? $_POST['candidate'] : '';
        $pilih_metode = isset($_POST['pilih_metode']) ? strtolower($_POST['pilih_metode']) : $metode_session;

        if ($candidate === '') {
            $alert_html = "<div class='alert alert-warning'>Masukkan kandidat password untuk diverifikasi.</div>";
        } else {
            $ok = verify_candidate_hash($candidate, $pilih_metode, $encrypted);
            if ($ok) {
                $verification_html = "<div class='alert alert-success'>Tebakan cocok! Password asli kemungkinan: <strong>" . htmlspecialchars($candidate, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . "</strong></div>";
            } else {
                $verification_html = "<div class='alert alert-danger'>Tebakan tidak cocok.</div>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Enkripsi Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-lg border-0 rounded-4 p-4">
        <div class="d-flex justify-content-between align-items-start mb-3">
            <div>
                <h2 class="fw-bold text-primary">Selamat Datang, <?= $username; ?>!</h2>
                <p class="mb-0"><strong>Metode Enkripsi:</strong> <?= strtoupper(htmlspecialchars($metode_session, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')); ?></p>
            </div>
            <div>
                <a href="logout.php" class="btn btn-sm btn-danger">Logout</a>
            </div>
        </div>

        <hr>

        <div class="mb-4">
            <label class="form-label"><strong>Password Terenkripsi:</strong></label>
            <pre class="bg-dark text-light p-3 rounded"><?= htmlspecialchars($encrypted, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></pre>
        </div>

        <!-- Bagian dekripsi / verifikasi (termasuk 3 opsi) -->
        <div class="row g-3">
            <!-- Kolom RC4: dekripsi langsung -->
            <div class="col-md-6">
                <div class="card border-0 shadow-sm p-3 h-100">
                    <h5 class="mb-3">Dekripsi RC4 (jika metode RC4)</h5>
                    <p class="small text-muted">Jika password disimpan dengan RC4, klik tombol berikut untuk mendekripsi (kunci sama saat registrasi).</p>
                    <form method="POST">
                        <input type="hidden" name="action" value="decrypt_rc4">
                        <div class="d-grid">
                            <button type="submit" class="btn btn-outline-primary rounded-pill">Dekripsi RC4</button>
                        </div>
                    </form>
                    <?php if ($decrypted_plain !== null): ?>
                        <div class="mt-3">
                            <label class="form-label"><strong>Hasil Dekripsi:</strong></label>
                            <div class="card p-2"><strong><?= $decrypted_plain; ?></strong></div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Kolom MD5 / SHA256: verifikasi kandidat -->
            <div class="col-md-6">
                <div class="card border-0 shadow-sm p-3 h-100">
                    <h5 class="mb-3">Verifikasi MD5 / SHA-256</h5>
                    <p class="small text-muted">MD5 &amp; SHA-256 adalah one-way hash. Masukkan tebakan password untuk memeriksa kecocokan.</p>

                    <form method="POST">
                        <input type="hidden" name="action" value="verify_candidate">
                        <div class="mb-2">
                            <label class="form-label">Pilih Metode</label>
                            <select name="pilih_metode" class="form-select">
                                <option value="md5" <?= ($metode_session === 'md5') ? 'selected' : ''; ?>>MD5</option>
                                <option value="sha256" <?= ($metode_session === 'sha256') ? 'selected' : ''; ?>>SHA-256</option>
                                <option value="rc4" <?= ($metode_session === 'rc4') ? 'selected' : ''; ?>>RC4</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Masukkan Tebakan Password</label>
                            <input type="text" name="candidate" class="form-control" placeholder="Masukkan tebakan password">
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-outline-success rounded-pill">Cek Tebakan</button>
                        </div>
                    </form>

                    <?php
                    if ($verification_html !== '') {
                        echo "<div class='mt-3'>{$verification_html}</div>";
                    }
                    ?>
                </div>
            </div>
        </div>

        <?php
        if ($alert_html !== '') {
            echo "<div class='mt-4'>{$alert_html}</div>";
        }
        ?>

        <hr class="my-4">

        <p class="text-muted small mb-0">
            Catatan singkat:
            <ul>
                <li>RC4 dapat didekripsi jika kunci yang sama digunakan. Pada contoh ini kunci yang dipakai: <code>kunciRahasia</code>.</li>
                <li>MD5 &amp; SHA-256 adalah one-way hash — fitur di sini hanya memverifikasi tebakan, bukan mendekripsi otomatis.</li>
            </ul>
        </p>

        <!-- START: Brute-force Simulator (aman, estimasi saja) -->
        <div class="card border-0 shadow-sm p-3 mt-4">
          <h5 class="mb-3">Simulator Brute-Force (Aman — estimasi saja)</h5>
          <p class="small text-muted">
            Simulator ini <strong>tidak</strong> mencoba password apa pun. Ia hanya menghitung jumlah kombinasi (keyspace),
            entropi, dan perkiraan waktu untuk menebak password berdasarkan panjang, set karakter, dan kecepatan percobaan.
          </p>

          <form id="simForm" class="row g-3 align-items-end">
            <div class="col-md-3">
              <label class="form-label">Panjang password</label>
              <input type="number" id="pwlen" class="form-control" value="8" min="1" max="128">
            </div>

            <div class="col-md-3">
              <label class="form-label">Pilih charset</label>
              <select id="charset" class="form-select">
                <option value="10">Numeric (0-9)</option>
                <option value="26">Lowercase (a-z)</option>
                <option value="52">Lower+Upper (a-zA-Z)</option>
                <option value="62" selected>Alnum (a-zA-Z0-9)</option>
                <option value="95">Printable ASCII (32-126)</option>
                <option value="96">Custom — masukkan manual</option>
              </select>
            </div>

            <div class="col-md-3" id="customCharsetWrap" style="display:none;">
              <label class="form-label">Custom charset</label>
              <input type="text" id="customCharset" class="form-control" placeholder="Tuliskan karakter unik, mis. abcXYZ!@#">
              <div class="form-text">Gunakan hanya karakter unik — simulator menghitung ukuran charset dari input ini.</div>
            </div>

            <div class="col-md-3">
              <label class="form-label">Percobaan per detik (attempts/sec)</label>
              <input type="number" id="attempts" class="form-control" value="1000000" min="1">
              <div class="form-text">Contoh: 1000000 = 1 juta percobaan per detik.</div>
            </div>

            <div class="col-md-3">
              <label class="form-label">Asumsi target (% keyspace yang dicoba)</label>
              <select id="targetPct" class="form-select">
                <option value="50">50% (rata-rata)</option>
                <option value="100">100% (terburuk)</option>
                <option value="1">1% (hanya sebagian kecil)</option>
              </select>
            </div>

            <div class="col-md-3 d-grid">
              <button type="button" id="runSim" class="btn btn-outline-primary rounded-pill">Jalankan Simulasi</button>
            </div>
          </form>

          <div id="simResult" class="mt-4" style="display:none;">
            <h6>Hasil Estimasi</h6>
            <ul class="list-unstyled">
              <li><strong>Ukuran charset:</strong> <span id="resCharset"></span></li>
              <li><strong>Keyspace (jumlah kombinasi):</strong> <code id="resKeyspace"></code></li>
              <li><strong>Entropi (bits):</strong> <span id="resEntropy"></span> bits</li>
              <li><strong>Target percobaan:</strong> <span id="resTargetPct"></span>% → <code id="resTargetCount"></code> kombinasi</li>
              <li><strong>Waktu estimasi pada attempts/sec:</strong> <span id="resTimeHuman"></span></li>
            </ul>

            <div class="progress mt-2" style="height:18px;">
              <div id="resProgress" class="progress-bar" role="progressbar" style="width:0%">0%</div>
            </div>

            <div class="mt-3">
              <p class="small text-muted mb-0">
                Catatan: Ini hanya estimasi. Faktor lain (distributed cracking, GPU vs CPU, salt, hashing algorithm, dan rate limiting) sangat mempengaruhi waktu sebenarnya.
              </p>
            </div>
          </div>
        </div>
        <!-- END: Brute-force Simulator -->
    </div>
</div>

<script>
// Utility: format besar angka dengan pemisah
function fmtNumber(n) {
  return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

// Convert seconds to human readable
function secondsToHuman(s) {
  s = Number(s);
  if (!isFinite(s)) return "Tak terhingga";
  var units = [
    {u: "tahun", v: 60*60*24*365},
    {u: "hari", v: 60*60*24},
    {u: "jam", v: 60*60},
    {u: "menit", v: 60},
    {u: "detik", v: 1}
  ];
  var parts = [];
  for (var i=0;i<units.length;i++){
    var val = Math.floor(s/units[i].v);
    if (val>0) {
      parts.push(val + " " + units[i].u);
      s -= val*units[i].v;
    }
  }
  if (parts.length===0) return "0 detik";
  return parts.slice(0,3).join(", ");
}

document.getElementById('charset').addEventListener('change', function(){
  var v = this.value;
  document.getElementById('customCharsetWrap').style.display = (v==='96') ? 'block' : 'none';
});

document.getElementById('runSim').addEventListener('click', function(){
  var len = parseInt(document.getElementById('pwlen').value) || 1;
  var charsetVal = document.getElementById('charset').value;
  var attempts = parseFloat(document.getElementById('attempts').value) || 1;
  var targetPct = parseFloat(document.getElementById('targetPct').value) || 50;

  var charsetSize;
  var charsetDesc;
  if (charsetVal !== '96') {
    charsetSize = parseInt(charsetVal);
    switch(charsetSize) {
      case 10: charsetDesc = "Numeric (0-9)"; break;
      case 26: charsetDesc = "Lowercase (a-z)"; break;
      case 52: charsetDesc = "Lower+Upper (a-zA-Z)"; break;
      case 62: charsetDesc = "Alphanumeric (a-zA-Z0-9)"; break;
      case 95: charsetDesc = "Printable ASCII (32-126)"; break;
      default: charsetDesc = "Custom"; break;
    }
  } else {
    var custom = document.getElementById('customCharset').value || '';
    // count unique characters
    var uniq = Array.from(new Set(custom.split(''))).join('');
    charsetSize = uniq.length || 1;
    charsetDesc = "Custom (" + uniq + ")";
  }

  // keyspace = charsetSize ^ len (use BigInt for safety)
  var keyspace = BigInt(1);
  for (var i=0;i<len;i++){
    keyspace *= BigInt(charsetSize);
    if (keyspace > BigInt("1" + "0".repeat(100))) break;
  }

  // entropy = log2(keyspace) = len * log2(charsetSize)
  var entropy = Math.log2(charsetSize) * len;
  entropy = Math.round(entropy * 100) / 100;

  // target count
  var targetCountStr;
  try {
    var targetCount = Number(keyspace) * (targetPct/100);
    if (!isFinite(targetCount) || isNaN(targetCount)) throw "big";
    targetCountStr = fmtNumber(Math.floor(targetCount));
  } catch (e) {
    var approxLog10 = (Math.log10(charsetSize) * len);
    targetCountStr = "≈ 10^" + Math.round(approxLog10 * (targetPct/100)) + " (perkiraan)";
  }

  // time seconds = targetCount / attempts
  var timeSeconds;
  try {
    timeSeconds = Number(keyspace) * (targetPct/100) / attempts;
    if (!isFinite(timeSeconds) || isNaN(timeSeconds)) throw "big";
  } catch (e) {
    timeSeconds = Infinity;
  }

  // Progress percent (for visualization): assume attempts/sec * 1 second of work
  var perSec = attempts;
  var percentPerSecond;
  try {
    percentPerSecond = (perSec / Number(keyspace)) * 100;
    if (!isFinite(percentPerSecond) || isNaN(percentPerSecond)) percentPerSecond = 0;
  } catch (e) {
    percentPerSecond = 0;
  }
  if (percentPerSecond > 100) percentPerSecond = 100;

  // Render results
  document.getElementById('resCharset').textContent = charsetDesc + " (size=" + charsetSize + ")";
  var keyspaceStr;
  try {
    keyspaceStr = keyspace.toString();
    if (keyspaceStr.length > 100) keyspaceStr = keyspaceStr.slice(0,80) + "... (very large)";
  } catch (e) {
    keyspaceStr = "Sangat besar (lebih dari JS number limit)";
  }
  document.getElementById('resKeyspace').textContent = keyspaceStr;
  document.getElementById('resEntropy').textContent = entropy;
  document.getElementById('resTargetPct').textContent = targetPct;
  document.getElementById('resTargetCount').textContent = targetCountStr;
  document.getElementById('resTimeHuman').textContent = (timeSeconds===Infinity) ? "Sangat lama / tak terhingga" : secondsToHuman(timeSeconds);

  // progress visualization
  var prog = Math.min(100, Math.round(percentPerSecond * 100) / 100);
  document.getElementById('resProgress').style.width = prog + "%";
  document.getElementById('resProgress').textContent = prog + "% per detik (estimasi)";

  document.getElementById('simResult').style.display = 'block';
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
