<?php
session_start();
require_once 'koneksi.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Username dan password harus diisi.';
    } else {
        $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id']  = $user['id'];
                $_SESSION['username'] = $user['username'];
                header('Location: index.php');
                exit;
            } else {
                $error = 'Password salah.';
            }
        } else {
            $error = 'Username tidak ditemukan.';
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
    <title>Login - CloudShare</title>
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
        .input-focus {
            transition: all .2s ease;
        }
        .input-focus:focus {
            border-color: #818cf8;
            box-shadow: 0 0 0 3px rgba(99,102,241,.12);
        }
        .btn-glow {
            transition: all .2s ease;
            box-shadow: 0 1px 3px rgba(99,102,241,.3);
        }
        .btn-glow:hover:not(:disabled) {
            box-shadow: 0 4px 20px rgba(99,102,241,.4);
            transform: translateY(-1px);
        }
        .float-anim { animation: float 3s ease-in-out infinite; }
        @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-10px)} }
        .shake { animation: shake .4s ease; }
        @keyframes shake { 10%,90%{transform:translateX(-1px)} 20%,80%{transform:translateX(2px)} 30%,50%,70%{transform:translateX(-3px)} 40%,60%{transform:translateX(3px)} }
    </style>
    <link rel="stylesheet" href="assets/premium.css">
    <meta name="theme-color" content="#6366f1">
</head>
<body class="auth-page bg-mesh min-h-screen flex items-center justify-center p-4 antialiased">

    <!-- Decorative floating shapes -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-20 -left-20 w-64 h-64 rounded-full bg-brand-200/20 blur-3xl float-anim"></div>
        <div class="absolute -bottom-20 -right-20 w-80 h-80 rounded-full bg-purple-200/20 blur-3xl float-anim" style="animation-delay:1s"></div>
        <div class="absolute top-1/3 right-1/4 w-40 h-40 rounded-full bg-blue-200/15 blur-2xl float-anim" style="animation-delay:2s"></div>
    </div>

    <div class="relative w-full max-w-md">
        <!-- Logo -->
        <div class="text-center mb-8">
            <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="CloudShare" class="cs-logo float-anim mx-auto mb-2 w-72 max-w-full h-auto">
            <p class="text-sm text-gray-400 mt-1 font-medium">Masuk ke akun Anda</p>
        </div>

        <!-- Card -->
        <div class="glass rounded-3xl p-8 border border-white/60 shadow-xl shadow-gray-200/50">

            <?php if ($error): ?>
            <div class="shake mb-5 flex items-center gap-2.5 bg-red-50 border border-red-100 text-red-600 text-sm font-semibold px-4 py-3 rounded-xl">
                <svg class="w-4.5 h-4.5 flex-shrink-0" style="width:18px;height:18px" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>

            <form method="POST" action="" class="space-y-4">
                <!-- Username -->
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Username</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        </div>
                        <input type="text" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required autofocus
                            class="input-focus w-full pl-10 pr-4 py-3 bg-gray-50/80 border border-gray-200 rounded-xl text-sm font-medium text-gray-700 placeholder-gray-300 outline-none"
                            placeholder="Masukkan username">
                    </div>
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                        </div>
                        <input type="password" name="password" required id="password"
                            class="input-focus w-full pl-10 pr-11 py-3 bg-gray-50/80 border border-gray-200 rounded-xl text-sm font-medium text-gray-700 placeholder-gray-300 outline-none"
                            placeholder="Masukkan password">
                        <button type="button" onclick="togglePass()" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-300 hover:text-gray-500 transition-colors">
                            <svg id="eye-off" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                            <svg id="eye-on" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Submit -->
                <button type="submit" class="btn-glow w-full bg-gradient-to-r from-brand-500 to-brand-600 hover:from-brand-600 hover:to-brand-700 text-white font-bold py-3 rounded-xl text-sm tracking-wide">
                    Masuk
                </button>
            </form>
        </div>

        <!-- Register link -->
        <p class="text-center mt-5 text-sm text-gray-400 font-medium">
            Belum punya akun?
            <a href="register.php" class="text-brand-500 hover:text-brand-700 font-bold transition-colors">Daftar sekarang</a>
        </p>
    </div>

<script>
function togglePass() {
    const p = document.getElementById('password');
    const off = document.getElementById('eye-off');
    const on  = document.getElementById('eye-on');
    if (p.type === 'password') { p.type='text'; off.classList.add('hidden'); on.classList.remove('hidden'); }
    else { p.type='password'; off.classList.remove('hidden'); on.classList.add('hidden'); }
}
</script>

<button type="button" id="theme-toggle" aria-label="Ganti mode gelap/terang" title="Mode gelap/terang">🌙</button>
<script>
(function(){var t=localStorage.getItem('cs-theme');if(t==='light')document.documentElement.classList.add('light');
var b=document.getElementById('theme-toggle');
function icon(){b.textContent=document.documentElement.classList.contains('light')?'☀️':'🌙';}
icon();b.addEventListener('click',function(){var l=document.documentElement.classList.toggle('light');localStorage.setItem('cs-theme',l?'light':'dark');icon();});})();
</script>
</body>
</html>
