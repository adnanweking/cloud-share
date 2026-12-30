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
    <link rel="icon" type="image/png" href="data:image/png;base64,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">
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
