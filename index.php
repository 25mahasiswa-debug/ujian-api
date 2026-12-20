<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

function out($data, $code = 200) {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
set_exception_handler(function ($e) {
    out(['error' => 'Kesalahan server: ' . $e->getMessage()], 500);
});

require __DIR__ . '/config.php';

function need_login() {
    if (empty($_SESSION['user_id'])) out(['error' => 'Harus login'], 401);
}
function need_fields($in, $fields) {
    foreach ($fields as $f) {
        if (!isset($in[$f]) || $in[$f] === '') out(['error' => "Field $f wajib diisi"], 400);
    }
}

$method = $_SERVER['REQUEST_METHOD'];
$parts = array_values(array_filter(explode('/', $_SERVER['PATH_INFO'] ?? '')));
$r = $parts[0] ?? '';
$in = json_decode(file_get_contents('php://input'), true) ?? [];

// POST /login
if ($r === 'login' && $method === 'POST') {
    need_fields($in, ['username', 'password']);
    $st = $db->prepare('SELECT id, password FROM users WHERE username = ?');
    $st->bind_param('s', $in['username']);
    $st->execute();
    $u = $st->get_result()->fetch_assoc();
    if (!$u || !password_verify($in['password'], $u['password'])) {
        out(['error' => 'Username atau password salah'], 401);
    }
    $_SESSION['user_id'] = $u['id'];
    out(['pesan' => 'Login berhasil']);
}

// POST /register (bebas jika belum ada user, selanjutnya harus login)
if ($r === 'register' && $method === 'POST') {
    $n = $db->query('SELECT COUNT(*) AS c FROM users')->fetch_assoc()['c'];
    if ($n > 0) need_login();
    need_fields($in, ['username', 'password']);
    $hash = password_hash($in['password'], PASSWORD_DEFAULT);
    $st = $db->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
    $st->bind_param('ss', $in['username'], $hash);
    $st->execute();
    out(['pesan' => 'User dibuat'], 201);
}

// /menu
if ($r === 'menu') {
    need_login();
    $id = $parts[1] ?? null;

    if ($method === 'GET') {
        $sql = isset($_GET['semua']) ? 'SELECT * FROM menu' : 'SELECT * FROM menu WHERE aktif = 1';
        out($db->query($sql)->fetch_all(MYSQLI_ASSOC));
    }
    if ($method === 'POST') {
        need_fields($in, ['nama', 'kategori', 'harga']);
        $k = (int)($in['alergi_kacang'] ?? 0);
        $u = (int)($in['alergi_udang'] ?? 0);
        $t = (int)($in['alergi_telur'] ?? 0);
        $s = (int)($in['alergi_susu'] ?? 0);
        $st = $db->prepare('INSERT INTO menu (nama, kategori, harga, alergi_kacang, alergi_udang, alergi_telur, alergi_susu) VALUES (?,?,?,?,?,?,?)');
        $st->bind_param('ssiiiii', $in['nama'], $in['kategori'], $in['harga'], $k, $u, $t, $s);
        $st->execute();
        out(['pesan' => 'Menu ditambahkan', 'id' => $db->insert_id], 201);
    }
    if ($method === 'PUT' && $id) {
        $allowed = ['nama' => 's', 'kategori' => 's', 'harga' => 'i', 'alergi_kacang' => 'i',
                    'alergi_udang' => 'i', 'alergi_telur' => 'i', 'alergi_susu' => 'i', 'aktif' => 'i'];
        $set = []; $types = ''; $vals = [];
        foreach ($allowed as $f => $ty) {
            if (array_key_exists($f, $in)) { $set[] = "$f = ?"; $types .= $ty; $vals[] = $in[$f]; }
        }
        if (!$set) out(['error' => 'Tidak ada data yang diubah'], 400);
        $types .= 'i'; $vals[] = (int)$id;
        $st = $db->prepare('UPDATE menu SET ' . implode(', ', $set) . ' WHERE id = ?');
        $st->bind_param($types, ...$vals);
        $st->execute();
        out(['pesan' => 'Menu diperbarui']);
    }
}

// POST /pesanan
if ($r === 'pesanan' && $method === 'POST' && !isset($parts[1])) {
    need_login();
    need_fields($in, ['nama_pemesan', 'no_hp', 'tanggal_acara', 'menu_id', 'porsi', 'alamat']);
    $st = $db->prepare('SELECT aktif FROM menu WHERE id = ?');
    $st->bind_param('i', $in['menu_id']);
    $st->execute();
    $m = $st->get_result()->fetch_assoc();
    if (!$m) out(['error' => 'Menu tidak ditemukan'], 404);
    if (!$m['aktif']) out(['error' => 'Menu sudah tidak dijual'], 400);
    $st = $db->prepare('INSERT INTO pesanan (nama_pemesan, no_hp, tanggal_acara, menu_id, porsi, alamat) VALUES (?,?,?,?,?,?)');
    $st->bind_param('sssiis', $in['nama_pemesan'], $in['no_hp'], $in['tanggal_acara'], $in['menu_id'], $in['porsi'], $in['alamat']);
    $st->execute();
    out(['pesan' => 'Pesanan dibuat', 'id' => $db->insert_id], 201);
}

// GET /antrean (tanggal acara terdekat, tanpa dikirim/batal)
if ($r === 'antrean' && $method === 'GET') {
    need_login();
    $sql = "SELECT p.*, m.nama AS nama_menu FROM pesanan p
            JOIN menu m ON m.id = p.menu_id
            WHERE p.status IN ('baru','dimasak')
            ORDER BY p.tanggal_acara ASC, p.id ASC";
    out($db->query($sql)->fetch_all(MYSQLI_ASSOC));
}

// PUT /pesanan/{id}/status
if ($r === 'pesanan' && $method === 'PUT' && ($parts[2] ?? '') === 'status') {
    need_login();
    $status = $in['status'] ?? '';
    if (!in_array($status, ['baru', 'dimasak', 'dikirim', 'batal'])) {
        out(['error' => 'Status tidak valid'], 400);
    }
    $st = $db->prepare('UPDATE pesanan SET status = ? WHERE id = ?');
    $st->bind_param('si', $status, $parts[1]);
    $st->execute();
    out(['pesan' => 'Status diperbarui']);
}

// POST /ai/saran-menu
if ($r === 'ai' && ($parts[1] ?? '') === 'saran-menu' && $method === 'POST') {
    need_login();
    need_fields($in, ['cerita']);
    $cerita = $in['cerita'];

    // Saring alergen lewat kode, bukan lewat AI
    $kata = ['kacang' => 'alergi_kacang', 'udang' => 'alergi_udang',
             'telur' => 'alergi_telur', 'susu' => 'alergi_susu'];
    $sql = 'SELECT id, nama, kategori, harga FROM menu WHERE aktif = 1';
    $hindari = [];
    foreach ($kata as $k => $kolom) {
        if (stripos($cerita, $k) !== false) {
            $hindari[] = $k;
            $sql .= " AND $kolom = 0";
        }
    }
    $aman = $db->query($sql)->fetch_all(MYSQLI_ASSOC);

    $saran = null;
    $galat = null;
    if ($aman) {
        $daftar = implode("\n", array_map(
            fn($m) => "- {$m['nama']} ({$m['kategori']}, Rp{$m['harga']})", $aman));
        $payload = json_encode([
            'model' => OMNIROUTE_MODEL,
            'messages' => [
                ['role' => 'system', 'content' => 'Kamu asisten katering. Jawab singkat dalam bahasa Indonesia. Sarankan menu HANYA dari daftar yang diberikan, jangan menambah menu lain.'],
                ['role' => 'user', 'content' => "Cerita pelanggan: $cerita\n\nMenu yang boleh disarankan:\n$daftar"],
            ],
        ]);
        $ch = curl_init(OMNIROUTE_URL);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Authorization: Bearer ' . OMNIROUTE_KEY],
            CURLOPT_POSTFIELDS => $payload,
        ]);
        $res = curl_exec($ch);
        $galat = curl_error($ch) ?: null;
        curl_close($ch);
        $j = json_decode($res, true);
        $saran = $j['choices'][0]['message']['content'] ?? null;
        if ($saran === null && !$galat) {
            $galat = $j['error']['message'] ?? 'Jawaban AI tidak sesuai format';
        }
    }

    out([
        'alergi_terdeteksi' => $hindari,
        'menu_aman' => $aman,
        'saran' => $saran,
        'galat_ai' => $galat,
        'catatan' => 'Petugas tetap memeriksa sebelum pesanan diproses'
    ]);
}

out(['error' => 'Endpoint tidak ditemukan'], 404);