<?php
session_start();
require_once 'koneksi.php';

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (empty($username) || empty($email) || empty($password) || empty($confirm)) {
        $error = 'Semua field harus diisi.';
    } elseif (strlen($username) < 3 || strlen($username) > 50) {
        $error = 'Username harus 3-50 karakter.';
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $error = 'Username hanya boleh huruf, angka, dan underscore.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $confirm) {
        $error = 'Konfirmasi password tidak cocok.';
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = 'Username atau email sudah terdaftar.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $ins = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $ins->bind_param("sss", $username, $email, $hashed);

            if ($ins->execute()) {
                $success = 'Registrasi berhasil! Mengalihkan ke login...';
            } else {
                $error = 'Gagal membuat akun. Coba lagi.';
            }
            $ins->close();
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - CloudShare</title>
        <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'] },
                    colors: {
                        brand: { 50:'#eef2ff',100:'#e0e7ff',200:'#c7d2fe',300:'#a5b4fc',400:'#818cf8',500:'#6366f1',600:'#4f46e5',700:'#4338ca',800:'#3730a3',900:'#312e81' }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
        .bg-mesh {
            background-color: #eef0f7;
            background-image:
                radial-gradient(at 10% 30%, rgba(99,102,241,.12) 0, transparent 50%),
                radial-gradient(at 90% 20%, rgba(168,85,247,.10) 0, transparent 50%),
                radial-gradient(at 50% 90%, rgba(59,130,246,.08) 0, transparent 50%);
        }
        .glass {
            background: rgba(255,255,255,.82);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
        }
        .input-focus { transition: all .2s ease; }
        .input-focus:focus { border-color: #818cf8; box-shadow: 0 0 0 3px rgba(99,102,241,.12); }
        .btn-glow { transition: all .2s ease; box-shadow: 0 1px 3px rgba(99,102,241,.3); }
        .btn-glow:hover:not(:disabled) { box-shadow: 0 4px 20px rgba(99,102,241,.4); transform: translateY(-1px); }
        .float-anim { animation: float 3s ease-in-out infinite; }
        @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-10px)} }
        .shake { animation: shake .4s ease; }
        @keyframes shake { 10%,90%{transform:translateX(-1px)} 20%,80%{transform:translateX(2px)} 30%,50%,70%{transform:translateX(-3px)} 40%,60%{transform:translateX(3px)} }
        .fade-success { animation: fadeIn .3s ease; }
        @keyframes fadeIn { from{opacity:0;transform:translateY(-4px)} to{opacity:1;transform:translateY(0)} }
    </style>
    <link rel="stylesheet" href="assets/premium.css">
    <meta name="theme-color" content="#6366f1">
</head>
<body class="auth-page bg-mesh min-h-screen flex items-center justify-center p-4 antialiased">

    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-20 -left-20 w-64 h-64 rounded-full bg-brand-200/20 blur-3xl float-anim"></div>
        <div class="absolute -bottom-20 -right-20 w-80 h-80 rounded-full bg-purple-200/20 blur-3xl float-anim" style="animation-delay:1s"></div>
        <div class="absolute top-1/3 left-1/4 w-40 h-40 rounded-full bg-blue-200/15 blur-2xl float-anim" style="animation-delay:2s"></div>
    </div>

    <div class="relative w-full max-w-md">
        <div class="text-center mb-8">
            <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="CloudShare" class="cs-logo mx-auto mb-3 w-64 max-w-full h-auto">
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Buat Akun Baru</h1>
            <p class="text-sm text-gray-400 mt-1 font-medium">Daftar untuk mulai mengelola file</p>
        </div>

        <div class="glass rounded-3xl p-8 border border-white/60 shadow-xl shadow-gray-200/50">

            <?php if ($error): ?>
            <div class="shake mb-5 flex items-center gap-2.5 bg-red-50 border border-red-100 text-red-600 text-sm font-semibold px-4 py-3 rounded-xl">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>

            <?php if ($success): ?>
            <div class="fade-success mb-5 flex items-center gap-2.5 bg-emerald-50 border border-emerald-100 text-emerald-600 text-sm font-semibold px-4 py-3 rounded-xl">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                <?= $success ?>
            </div>
            <script>setTimeout(()=>window.location='login.php',2000);</script>
            <?php endif; ?>

            <form method="POST" action="" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Username</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        </div>
                        <input type="text" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required autofocus
                            class="input-focus w-full pl-10 pr-4 py-3 bg-gray-50/80 border border-gray-200 rounded-xl text-sm font-medium text-gray-700 placeholder-gray-300 outline-none"
                            placeholder="Pilih username">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required
                            class="input-focus w-full pl-10 pr-4 py-3 bg-gray-50/80 border border-gray-200 rounded-xl text-sm font-medium text-gray-700 placeholder-gray-300 outline-none"
                            placeholder="nama@email.com">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                        </div>
                        <input type="password" name="password" id="password" required minlength="6"
                            class="input-focus w-full pl-10 pr-4 py-3 bg-gray-50/80 border border-gray-200 rounded-xl text-sm font-medium text-gray-700 placeholder-gray-300 outline-none"
                            placeholder="Minimal 6 karakter">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Konfirmasi Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <input type="password" name="confirm_password" id="confirm_password" required minlength="6"
                            class="input-focus w-full pl-10 pr-4 py-3 bg-gray-50/80 border border-gray-200 rounded-xl text-sm font-medium text-gray-700 placeholder-gray-300 outline-none"
                            placeholder="Ulangi password">
                    </div>
                </div>

                <button type="submit" class="btn-glow w-full bg-gradient-to-r from-brand-500 to-brand-600 hover:from-brand-600 hover:to-brand-700 text-white font-bold py-3 rounded-xl text-sm tracking-wide">
                    Buat Akun
                </button>
            </form>
        </div>

        <p class="text-center mt-5 text-sm text-gray-400 font-medium">
            Sudah punya akun?
            <a href="login.php" class="text-brand-500 hover:text-brand-700 font-bold transition-colors">Masuk</a>
        </p>
    </div>

<button type="button" id="theme-toggle" aria-label="Ganti mode gelap/terang" title="Mode gelap/terang">🌙</button>
<script>
(function(){var t=localStorage.getItem('cs-theme');if(t==='light')document.documentElement.classList.add('light');
var b=document.getElementById('theme-toggle');
function icon(){b.textContent=document.documentElement.classList.contains('light')?'☀️':'🌙';}
icon();b.addEventListener('click',function(){var l=document.documentElement.classList.toggle('light');localStorage.setItem('cs-theme',l?'light':'dark');icon();});})();
</script>
</body>
</html>
