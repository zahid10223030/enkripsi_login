<?php
// decrypt_functions.php
// Kumpulan fungsi dekripsi / verifikasi (dipisah dari index.php)

// RC4 decrypt: menerima kunci & hex-string (hasil rc4() yang kita simpan)
function rc4_decrypt_hex($key, $hexstr) {
    if ($hexstr === '' || $hexstr === null) return false;
    $bin = @hex2bin($hexstr);
    if ($bin === false) return false;

    $s = range(0, 255);
    $j = 0;
    $keylen = strlen($key);
    for ($i = 0; $i < 256; $i++) {
        $j = ($j + $s[$i] + ord($key[$i % $keylen])) % 256;
        $tmp = $s[$i];
        $s[$i] = $s[$j];
        $s[$j] = $tmp;
    }

    $i = 0; $j = 0;
    $out = '';
    $binlen = strlen($bin);
    for ($y = 0; $y < $binlen; $y++) {
        $i = ($i + 1) % 256;
        $j = ($j + $s[$i]) % 256;
        $tmp = $s[$i];
        $s[$i] = $s[$j];
        $s[$j] = $tmp;
        $k = $s[($s[$i] + $s[$j]) % 256];
        $out .= chr(ord($bin[$y]) ^ $k);
    }
    return $out;
}

// Verifikasi kandidat untuk hash MD5 / SHA256
function verify_candidate_hash($candidate, $metode, $stored_hash) {
    if ($metode === 'md5') {
        return (md5($candidate) === $stored_hash);
    } elseif ($metode === 'sha256') {
        return (hash('sha256', $candidate) === $stored_hash);
    }
    return false;
}
?>
