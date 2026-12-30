<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$username = htmlspecialchars($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CloudShare - Local File Manager</title>
        <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'] },
                    colors: {
                        brand: {
                            50:'#eef2ff',100:'#e0e7ff',200:'#c7d2fe',300:'#a5b4fc',400:'#818cf8',
                            500:'#6366f1',600:'#4f46e5',700:'#4338ca',800:'#3730a3',900:'#312e81'
                        },
                        surface: { 50:'#f8fafc',100:'#f1f5f9',200:'#e2e8f0' },
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
        .bg-mesh {
            background-color: #f0f2f8;
            background-image:
                radial-gradient(at 20% 20%, rgba(99,102,241,.08) 0, transparent 50%),
                radial-gradient(at 80% 10%, rgba(168,85,247,.07) 0, transparent 50%),
                radial-gradient(at 50% 80%, rgba(59,130,246,.06) 0, transparent 50%);
        }
        .glass {
            background: rgba(255,255,255,.72);
            backdrop-filter: blur(16px) saturate(180%);
            -webkit-backdrop-filter: blur(16px) saturate(180%);
        }
        .glass-strong {
            background: rgba(255,255,255,.88);
            backdrop-filter: blur(24px) saturate(200%);
            -webkit-backdrop-filter: blur(24px) saturate(200%);
        }
        .drop-zone {
            transition: all .25s cubic-bezier(.4,0,.2,1);
            background: repeating-linear-gradient(-45deg, transparent, transparent 10px, rgba(99,102,241,.02) 10px, rgba(99,102,241,.02) 20px);
        }
        .drop-zone:hover, .drop-zone.dragover {
            border-color: #818cf8;
            background: rgba(99,102,241,.04);
            box-shadow: 0 0 0 4px rgba(99,102,241,.08), inset 0 0 30px rgba(99,102,241,.03);
            transform: translateY(-1px);
        }
        .drop-zone.dragover { transform: scale(1.005); }

        /* Stat card accent top line */
        .stat-card { position: relative; overflow: hidden; }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            border-radius: 999px 999px 0 0;
        }
        .stat-card:nth-child(1)::before { background: linear-gradient(90deg,#6366f1,#818cf8); }
        .stat-card:nth-child(2)::before { background: linear-gradient(90deg,#8b5cf6,#a78bfa); }
        .stat-card:nth-child(3)::before { background: linear-gradient(90deg,#3b82f6,#60a5fa); }

        /* Animated progress */
        .progress-track { background: linear-gradient(90deg,#e2e8f0 0%,#f1f5f9 50%,#e2e8f0 100%); }
        .progress-fill {
            background: linear-gradient(90deg,#6366f1 0%,#818cf8 40%,#a78bfa 70%,#818cf8 100%);
            background-size: 200% 100%;
            animation: shimmer 2s linear infinite;
            transition: width .8s cubic-bezier(.4,0,.2,1);
        }
        @keyframes shimmer { 0%{background-position:200% 0} 100%{background-position:-200% 0} }

        /* Toast */
        .toast { animation: toastIn .35s cubic-bezier(.21,1.02,.73,1), toastOut .3s ease 2.7s forwards; }
        @keyframes toastIn { from{transform:translateY(16px) scale(.95);opacity:0} to{transform:translateY(0) scale(1);opacity:1} }
        @keyframes toastOut { to{transform:translateY(-8px) scale(.97);opacity:0} }

        /* File row */
        .file-row { transition: all .2s ease; }
        .file-row:hover { background: rgba(99,102,241,.03); }
        .file-row:hover .file-thumb { transform: scale(1.05); box-shadow: 0 4px 12px rgba(0,0,0,.08); }
        .file-thumb { transition: all .2s ease; }

        /* Modal */
        .modal-backdrop { animation: fadeBg .2s ease; }
        .modal-panel { animation: modalPop .25s cubic-bezier(.21,1.02,.73,1); }
        @keyframes fadeBg { from{opacity:0} to{opacity:1} }
        @keyframes modalPop { from{opacity:0;transform:scale(.95) translateY(8px)} to{opacity:1;transform:scale(1) translateY(0)} }

        /* Upload btn glow */
        .upload-glow {
            transition: all .2s ease;
            box-shadow: 0 1px 2px rgba(99,102,241,.3);
        }
        .upload-glow:hover:not(:disabled) {
            box-shadow: 0 4px 20px rgba(99,102,241,.35);
            transform: translateY(-1px);
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #c7d2fe; border-radius: 99px; }
        ::-webkit-scrollbar-thumb:hover { background: #a5b4fc; }

        /* Empty state float */
        .empty-float { animation: float 3s ease-in-out infinite; }
        @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-8px)} }

        /* Input focus */
        .input-focus { transition: all .2s ease; }
        .input-focus:focus { border-color: #818cf8; box-shadow: 0 0 0 3px rgba(99,102,241,.12); }

        /* Stagger animation for file items */
        .file-row { animation: fadeSlideUp .3s ease backwards; }
        @keyframes fadeSlideUp { from{opacity:0;transform:translateY(8px)} to{opacity:1;transform:translateY(0)} }
    </style>
    <link rel="stylesheet" href="assets/premium.css">
    <meta name="theme-color" content="#6366f1">
</head>
<body class="dash-page bg-mesh min-h-screen antialiased">

<!-- NAVBAR -->
<nav class="glass-strong sticky top-0 z-40 border-b border-white/60">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3.5 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="CloudShare" class="cs-logo h-9 w-auto">
            <div>
                <p class="text-[10px] text-gray-400 font-medium tracking-wide">LOCAL FILE MANAGER</p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <div class="flex items-center gap-2 px-3 py-1.5 bg-gray-50 rounded-full border border-gray-100">
                <div class="w-6 h-6 rounded-full bg-gradient-to-br from-brand-400 to-brand-600 flex items-center justify-center">
                    <span class="text-[10px] font-bold text-white"><?= strtoupper(substr($username, 0, 1)) ?></span>
                </div>
                <span class="text-xs font-semibold text-gray-600 hidden sm:block"><?= $username ?></span>
            </div>
            <button type="button" id="theme-toggle" aria-label="Ganti mode gelap/terang" title="Mode gelap/terang" style="position:static;width:38px;height:38px;font-size:16px">🌙</button>
            <a href="logout.php" class="flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-red-400 hover:text-red-600 hover:bg-red-50 rounded-full transition-all border border-transparent hover:border-red-100">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                <span class="hidden sm:block">Logout</span>
            </a>
        </div>
    </div>
</nav>

<div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 space-y-5">

    <!-- STAT CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="stat-card glass-strong rounded-2xl p-5 border border-white/60 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-widest">Total File</p>
                <div class="w-8 h-8 rounded-lg bg-brand-50 flex items-center justify-center">
                    <i data-lucide="files" class="w-4 h-4 text-brand-500"></i>
                </div>
            </div>
            <p class="text-3xl font-extrabold text-gray-900 tracking-tight" id="stat-total">0</p>
        </div>
        <div class="stat-card glass-strong rounded-2xl p-5 border border-white/60 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-widest">Terpakai</p>
                <div class="w-8 h-8 rounded-lg bg-purple-50 flex items-center justify-center">
                    <i data-lucide="hard-drive" class="w-4 h-4 text-purple-500"></i>
                </div>
            </div>
            <p class="text-3xl font-extrabold text-gray-900 tracking-tight" id="stat-used">0 KB</p>
        </div>
        <div onclick="openLimitModal()" class="stat-card glass-strong rounded-2xl p-5 border border-white/60 shadow-sm cursor-pointer hover:shadow-md hover:border-blue-100 transition-all group" title="Klik untuk ubah kapasitas">
            <div class="flex items-center justify-between mb-3">
                <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-widest">Kapasitas</p>
                <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center group-hover:bg-blue-100 transition-colors">
                    <i data-lucide="settings" class="w-4 h-4 text-blue-500"></i>
                </div>
            </div>
            <div class="flex items-end gap-2">
                <p class="text-3xl font-extrabold text-gray-900 tracking-tight" id="stat-cap">500 MB</p>
                <i data-lucide="pencil" class="w-3.5 h-3.5 text-gray-300 mb-1 group-hover:text-blue-400 transition-colors"></i>
            </div>
        </div>
    </div>

    <!-- PROGRESS BAR -->
    <div class="glass-strong rounded-2xl p-5 border border-white/60 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <div class="flex items-center gap-2">
                <i data-lucide="activity" class="w-4 h-4 text-brand-400"></i>
                <span class="text-sm font-semibold text-gray-600">Penggunaan Penyimpanan</span>
            </div>
            <span class="text-sm font-bold text-brand-600 tabular-nums" id="stat-pct">0%</span>
        </div>
        <div class="w-full h-2.5 progress-track rounded-full overflow-hidden">
            <div class="progress-fill h-full rounded-full" id="progress-bar" style="width:0%"></div>
        </div>
    </div>

    <!-- UPLOAD AREA — Dark Modern -->
    <div class="upload-panel rounded-3xl overflow-hidden">
        <div class="px-6 pt-6 pb-4 flex items-start justify-between gap-3 flex-wrap">
            <div class="flex items-center gap-3">
                <div class="upload-badge"><i data-lucide="moon" class="w-5 h-5"></i></div>
                <div>
                    <h2 class="text-base font-extrabold text-white leading-tight">Upload File</h2>
                    <p class="text-xs text-indigo-200/70">Tampilan elegan dengan warna gelap dan efek modern.</p>
                </div>
            </div>
            <span class="upload-tag">MODERN • ELEGANT • BOLD</span>
        </div>
        <div class="px-6 pb-6">
            <form id="upload-form" enctype="multipart/form-data">
              <div class="grid md:grid-cols-[1fr_190px] gap-4">
                <div id="drop-zone" class="drop-zone upload-drop text-center cursor-pointer">
                    <div class="empty-float mb-3">
                        <div class="upload-cloud-icon">
                            <i data-lucide="upload-cloud" class="w-9 h-9"></i>
                        </div>
                    </div>
                    <p class="text-white text-base font-bold mb-1">Drag &amp; Drop File di Sini</p>
                    <p class="text-indigo-200/70 text-xs">atau klik untuk memilih file</p>
                    <p class="text-indigo-200/40 text-[11px] mt-1">PDF, JPG, PNG, DOC, DOCX (Maks. 50MB)</p>
                    <span class="upload-pick-btn"><i data-lucide="folder-open" class="w-4 h-4"></i> Pilih File</span>
                    <input type="file" id="file-input" name="file" class="hidden">
                </div>
                <aside class="upload-supported">
                    <p class="text-[11px] font-bold text-indigo-100/90 mb-2.5">File yang Didukung</p>
                    <ul class="space-y-2 text-xs text-indigo-100/80">
                        <li><span class="ft ft-pdf">PDF</span> PDF</li>
                        <li><span class="ft ft-img">IMG</span> Gambar (JPG, PNG)</li>
                        <li><span class="ft ft-doc">DOC</span> Dokumen (DOC, DOCX)</li>
                        <li><span class="ft ft-vid">VID</span> Video (MP4, MOV)</li>
                        <li><span class="ft ft-zip">ZIP</span> Zip (ZIP, RAR)</li>
                    </ul>
                </aside>
              </div>

                <div id="file-preview" class="hidden mt-3 flex items-center justify-between bg-brand-50/60 border border-brand-100/50 rounded-xl px-4 py-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-8 h-8 rounded-lg bg-brand-100 flex items-center justify-center flex-shrink-0">
                            <i data-lucide="file" class="w-4 h-4 text-brand-500"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-gray-700 truncate" id="file-preview-name"></p>
                        </div>
                    </div>
                    <button type="button" id="cancel-btn" class="ml-3 w-7 h-7 rounded-lg flex items-center justify-center text-gray-400 hover:text-red-500 hover:bg-red-50 transition-all">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>

                <button type="submit" id="upload-btn" class="hidden mt-3 w-full upload-glow bg-gradient-to-r from-brand-500 to-brand-600 hover:from-brand-600 hover:to-brand-700 text-white font-bold py-3 rounded-xl text-sm tracking-wide">
                    Upload Sekarang
                </button>
            </form>
        </div>
    </div>

    <!-- FILE LIST -->
    <div class="glass-strong rounded-2xl border border-white/60 shadow-sm overflow-hidden">
        <div class="px-5 py-4 flex items-center justify-between border-b border-gray-100/80">
            <div class="flex items-center gap-2">
                <i data-lucide="folder-open" class="w-4 h-4 text-brand-400"></i>
                <h2 class="text-sm font-bold text-gray-700">File yang Diunggah</h2>
                <span id="file-count-badge" class="hidden ml-1 px-2 py-0.5 text-[10px] font-bold bg-brand-100 text-brand-600 rounded-full">0</span>
            </div>
            <button onclick="loadFiles()" class="flex items-center gap-1.5 text-xs font-semibold text-gray-400 hover:text-brand-500 transition-colors">
                <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i> Refresh
            </button>
        </div>
        <div id="file-list" class="divide-y divide-gray-50/80">
            <div class="p-10 text-center">
                <div class="w-10 h-10 mx-auto rounded-xl bg-gray-50 flex items-center justify-center mb-3 animate-pulse">
                    <i data-lucide="loader-2" class="w-5 h-5 text-gray-300 animate-spin"></i>
                </div>
                <p class="text-xs text-gray-400 font-medium">Memuat data...</p>
            </div>
        </div>
        <div id="empty-state" class="hidden p-10 text-center">
            <div class="empty-float mb-4">
                <div class="w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-gray-50 to-gray-100 flex items-center justify-center border border-gray-100">
                    <i data-lucide="inbox" class="w-7 h-7 text-gray-300"></i>
                </div>
            </div>
            <p class="text-sm font-semibold text-gray-400 mb-1">Belum ada file</p>
            <p class="text-xs text-gray-300">Upload file pertama Anda di atas</p>
        </div>
    </div>

    <!-- Footer -->
    <div class="text-center pb-4">
        <p class="text-[11px] text-gray-300 font-medium">CloudShare v1.0 &middot; PHP Native + MySQL</p>
    </div>
</div>

<!-- TOAST -->
<div id="toast-container" class="fixed bottom-5 right-5 z-50 space-y-2 pointer-events-none"></div>

<!-- DELETE MODAL -->
<div id="delete-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0 bg-black/30 backdrop-blur-sm" onclick="closeModal()"></div>
    <div class="modal-panel relative bg-white rounded-2xl p-6 w-full max-w-sm shadow-2xl border border-gray-100">
        <div class="flex items-start gap-4 mb-5">
            <div class="w-11 h-11 rounded-xl bg-red-50 flex items-center justify-center flex-shrink-0">
                <i data-lucide="trash-2" class="w-5 h-5 text-red-500"></i>
            </div>
            <div>
                <h3 class="font-bold text-gray-900 text-[15px]">Hapus File?</h3>
                <p class="text-xs text-gray-400 mt-0.5">Tindakan ini tidak dapat dibatalkan.</p>
            </div>
        </div>
        <div class="bg-gray-50 rounded-xl p-3 mb-5">
            <p class="text-xs text-gray-400 mb-1">File yang akan dihapus:</p>
            <p class="text-sm font-semibold text-gray-700 truncate" id="delete-filename"></p>
        </div>
        <div class="flex gap-2.5">
            <button onclick="closeModal()" class="flex-1 px-4 py-2.5 text-sm font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition-colors">Batal</button>
            <button onclick="confirmDelete()" class="flex-1 px-4 py-2.5 text-sm font-semibold text-white bg-red-500 hover:bg-red-600 rounded-xl transition-all shadow-lg shadow-red-500/20 hover:shadow-red-500/30">Hapus</button>
        </div>
    </div>
</div>

<!-- LIMIT MODAL -->
<div id="limit-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0 bg-black/30 backdrop-blur-sm" onclick="closeLimitModal()"></div>
    <div class="modal-panel relative bg-white rounded-2xl p-6 w-full max-w-sm shadow-2xl border border-gray-100">
        <div class="flex items-start gap-4 mb-5">
            <div class="w-11 h-11 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0">
                <i data-lucide="hard-drive" class="w-5 h-5 text-blue-500"></i>
            </div>
            <div>
                <h3 class="font-bold text-gray-900 text-[15px]">Ubah Kapasitas</h3>
                <p class="text-xs text-gray-400 mt-0.5">Atur batas penyimpanan akun Anda.</p>
            </div>
        </div>
        <div class="mb-4">
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Kapasitas Baru (MB)</label>
            <div class="flex gap-2">
                <div class="relative flex-1">
                    <input type="number" id="limit-input" min="1" max="102400" step="1"
                        class="input-focus w-full px-4 py-3 bg-gray-50/80 border border-gray-200 rounded-xl text-sm font-semibold text-gray-700 outline-none tabular-nums"
                        placeholder="500">
                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-gray-300">MB</span>
                </div>
            </div>
            <div class="flex gap-1.5 mt-2.5">
                <button onclick="setQuickLimit(100)" class="px-3 py-1 text-[11px] font-semibold bg-gray-100 hover:bg-brand-50 hover:text-brand-600 text-gray-500 rounded-lg transition-all">100 MB</button>
                <button onclick="setQuickLimit(256)" class="px-3 py-1 text-[11px] font-semibold bg-gray-100 hover:bg-brand-50 hover:text-brand-600 text-gray-500 rounded-lg transition-all">256 MB</button>
                <button onclick="setQuickLimit(512)" class="px-3 py-1 text-[11px] font-semibold bg-gray-100 hover:bg-brand-50 hover:text-brand-600 text-gray-500 rounded-lg transition-all">512 MB</button>
                <button onclick="setQuickLimit(1024)" class="px-3 py-1 text-[11px] font-semibold bg-gray-100 hover:bg-brand-50 hover:text-brand-600 text-gray-500 rounded-lg transition-all">1 GB</button>
                <button onclick="setQuickLimit(5120)" class="px-3 py-1 text-[11px] font-semibold bg-gray-100 hover:bg-brand-50 hover:text-brand-600 text-gray-500 rounded-lg transition-all">5 GB</button>
                <button onclick="setQuickLimit(10240)" class="px-3 py-1 text-[11px] font-semibold bg-gray-100 hover:bg-brand-50 hover:text-brand-600 text-gray-500 rounded-lg transition-all">10 GB</button>
            </div>
        </div>
        <div class="flex gap-2.5">
            <button onclick="closeLimitModal()" class="flex-1 px-4 py-2.5 text-sm font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition-colors">Batal</button>
            <button onclick="saveLimit()" id="save-limit-btn" class="flex-1 px-4 py-2.5 text-sm font-semibold text-white bg-blue-500 hover:bg-blue-600 rounded-xl transition-all shadow-lg shadow-blue-500/20 hover:shadow-blue-500/30">Simpan</button>
        </div>
    </div>
</div>

<script>
lucide.createIcons();

const ICONS = {
    image:  { color:'text-pink-500', bg:'bg-pink-50',  ring:'ring-pink-100', icon:'image' },
    pdf:    { color:'text-red-500',   bg:'bg-red-50',   ring:'ring-red-100',  icon:'file-text' },
    doc:    { color:'text-blue-500',  bg:'bg-blue-50',  ring:'ring-blue-100', icon:'file-text' },
    zip:    { color:'text-amber-500', bg:'bg-amber-50', ring:'ring-amber-100',icon:'archive' },
    video:  { color:'text-violet-500',bg:'bg-violet-50',ring:'ring-violet-100',icon:'film' },
    audio:  { color:'text-orange-500',bg:'bg-orange-50',ring:'ring-orange-100',icon:'music' },
    code:   { color:'text-teal-500',  bg:'bg-teal-50',  ring:'ring-teal-100', icon:'code-2' },
    generic:{ color:'text-gray-400',  bg:'bg-gray-50',  ring:'ring-gray-100', icon:'file' },
};

function getIcon(type) {
    const t = type.toLowerCase();
    if (['jpg','jpeg','png','gif','webp','svg','bmp','ico'].includes(t)) return ICONS.image;
    if (['pdf'].includes(t))   return ICONS.pdf;
    if (['doc','docx','txt','rtf','odt'].includes(t)) return ICONS.doc;
    if (['xls','xlsx','csv','ppt','pptx'].includes(t)) return ICONS.doc;
    if (['zip','rar','7z','tar','gz'].includes(t)) return ICONS.zip;
    if (['mp4','avi','mkv','mov','wmv','flv'].includes(t)) return ICONS.video;
    if (['mp3','wav','ogg','flac','aac'].includes(t)) return ICONS.audio;
    if (['php','html','css','js','json','xml','sql','py','java','c','cpp','rb','go'].includes(t)) return ICONS.code;
    return ICONS.generic;
}

let deleteId = null;

function showModal(id, name) {
    deleteId = id;
    document.getElementById('delete-filename').textContent = name;
    const m = document.getElementById('delete-modal');
    m.classList.remove('hidden');
    lucide.createIcons();
}

function closeModal() {
    deleteId = null;
    document.getElementById('delete-modal').classList.add('hidden');
}

// Limit Modal
function openLimitModal() {
    document.getElementById('limit-input').value = Math.round(capacityBytes / 1048576);
    document.getElementById('limit-modal').classList.remove('hidden');
    lucide.createIcons();
}

function closeLimitModal() {
    document.getElementById('limit-modal').classList.add('hidden');
}

function setQuickLimit(mb) {
    document.getElementById('limit-input').value = mb;
}

let capacityBytes = 524288000;

async function saveLimit() {
    const mb = parseInt(document.getElementById('limit-input').value);
    if (!mb || mb < 1) {
        showToast('error', 'Masukkan kapasitas yang valid.');
        return;
    }
    const btn = document.getElementById('save-limit-btn');
    btn.disabled = true;
    btn.textContent = 'Menyimpan...';
    try {
        const res = await fetch('api.php?action=set_limit', {
            method: 'POST',
            headers: {'Content-Type':'application/json'},
            body: JSON.stringify({limit: mb * 1048576})
        });
        const data = await res.json();
        showToast(data.status === 'success' ? 'success' : 'error', data.message);
        if (data.status === 'success') {
            closeLimitModal();
            loadStats();
        }
    } catch(e) {
        showToast('error', 'Gagal menyimpan kapasitas.');
    }
    btn.disabled = false;
    btn.textContent = 'Simpan';
}

async function confirmDelete() {
    if (!deleteId) return;
    try {
        const res = await fetch('delete.php', {
            method: 'POST',
            headers: {'Content-Type':'application/json'},
            body: JSON.stringify({id: deleteId})
        });
        const data = await res.json();
        showToast(data.status === 'success' ? 'success' : 'error', data.message);
        closeModal();
        loadFiles();
        loadStats();
    } catch(e) {
        showToast('error', 'Gagal menghapus file.');
    }
}

function showToast(type, msg) {
    const container = document.getElementById('toast-container');
    const bg = type === 'success' ? 'bg-emerald-500 shadow-emerald-500/30' : 'bg-red-500 shadow-red-500/30';
    const iconName = type === 'success' ? 'check-circle-2' : 'x-circle';
    const toast = document.createElement('div');
    toast.className = `toast pointer-events-auto flex items-center gap-2.5 ${bg} text-white pl-4 pr-5 py-3 rounded-xl shadow-xl text-sm font-semibold`;
    toast.innerHTML = `<i data-lucide="${iconName}" class="w-4.5 h-4.5 flex-shrink-0" style="width:18px;height:18px"></i>${msg}`;
    container.appendChild(toast);
    lucide.createIcons();
    setTimeout(() => toast.remove(), 3000);
}

async function loadStats() {
    try {
        const res = await fetch('api.php?action=stats');
        const d = await res.json();
        if (d.status === 'success') {
            document.getElementById('stat-total').textContent = d.total;
            document.getElementById('stat-used').textContent  = d.used;
            document.getElementById('stat-cap').textContent   = d.capacity;
            document.getElementById('stat-pct').textContent   = d.percentage + '%';
            document.getElementById('progress-bar').style.width = d.percentage + '%';
            capacityBytes = d.capacity_bytes;
        }
    } catch(e) {}
}

async function loadFiles() {
    const list = document.getElementById('file-list');
    const empty = document.getElementById('empty-state');
    const badge = document.getElementById('file-count-badge');
    try {
        const res = await fetch('api.php?action=list');
        const d = await res.json();
        if (d.status !== 'success' || d.files.length === 0) {
            list.innerHTML = '';
            empty.classList.remove('hidden');
            badge.classList.add('hidden');
            return;
        }
        empty.classList.add('hidden');
        badge.textContent = d.files.length;
        badge.classList.remove('hidden');
        list.innerHTML = d.files.map((f, i) => {
            const icon = getIcon(f.file_type);
            const date = new Date(f.uploaded_at).toLocaleDateString('id-ID', {day:'numeric',month:'short',year:'numeric'});
            const time = new Date(f.uploaded_at).toLocaleTimeString('id-ID', {hour:'2-digit',minute:'2-digit'});
            return `
            <div class="file-row flex items-center gap-4 px-5 py-3.5 group" style="animation-delay:${i*40}ms">
                <div class="file-thumb w-11 h-11 ${icon.bg} ring-1 ${icon.ring} rounded-xl flex items-center justify-center flex-shrink-0">
                    <i data-lucide="${icon.icon}" class="w-5 h-5 ${icon.color}"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-800 truncate leading-tight">${escapeHtml(f.file_name)}</p>
                    <div class="flex items-center gap-1.5 mt-1">
                        <span class="text-[11px] font-semibold text-gray-400">${f.file_size}</span>
                        <span class="text-gray-200">&middot;</span>
                        <span class="text-[11px] text-gray-300">${date}</span>
                        <span class="text-[11px] text-gray-300">${time}</span>
                    </div>
                </div>
                <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-all duration-200 translate-x-2 group-hover:translate-x-0">
                    <a href="download.php?id=${f.id}" class="w-9 h-9 flex items-center justify-center rounded-xl text-brand-400 hover:bg-brand-50 hover:text-brand-600 transition-all" title="Download">
                        <i data-lucide="download" class="w-4 h-4"></i>
                    </a>
                    <button onclick="showModal(${f.id},'${escapeHtml(f.file_name).replace(/'/g,"\\'")}')" class="w-9 h-9 flex items-center justify-center rounded-xl text-red-400 hover:bg-red-50 hover:text-red-500 transition-all" title="Hapus">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>`;
        }).join('');
        lucide.createIcons();
    } catch(e) {
        list.innerHTML = `
            <div class="p-8 text-center">
                <div class="w-10 h-10 mx-auto rounded-xl bg-red-50 flex items-center justify-center mb-3">
                    <i data-lucide="alert-triangle" class="w-5 h-5 text-red-400"></i>
                </div>
                <p class="text-sm font-semibold text-red-400">Gagal memuat data</p>
                <p class="text-xs text-gray-300 mt-1">Periksa koneksi database</p>
            </div>`;
        lucide.createIcons();
    }
}

function escapeHtml(t) {
    const d = document.createElement('div');
    d.textContent = t;
    return d.innerHTML;
}

// Drag & Drop
const dropZone   = document.getElementById('drop-zone');
const fileInput  = document.getElementById('file-input');
const filePreview= document.getElementById('file-preview');
const fileName   = document.getElementById('file-preview-name');
const uploadBtn  = document.getElementById('upload-btn');
const cancelBtn  = document.getElementById('cancel-btn');
const uploadForm = document.getElementById('upload-form');

dropZone.addEventListener('click', () => fileInput.click());
dropZone.addEventListener('dragover', e => { e.preventDefault(); dropZone.classList.add('dragover'); });
dropZone.addEventListener('dragleave', () => dropZone.classList.remove('dragover'));
dropZone.addEventListener('drop', e => {
    e.preventDefault();
    dropZone.classList.remove('dragover');
    if (e.dataTransfer.files.length) {
        fileInput.files = e.dataTransfer.files;
        showPreview(e.dataTransfer.files[0]);
    }
});

fileInput.addEventListener('change', () => {
    if (fileInput.files.length) showPreview(fileInput.files[0]);
});

cancelBtn.addEventListener('click', () => {
    fileInput.value = '';
    filePreview.classList.add('hidden');
    uploadBtn.classList.add('hidden');
});

function showPreview(file) {
    fileName.textContent = file.name + '  (' + formatBytes(file.size) + ')';
    filePreview.classList.remove('hidden');
    uploadBtn.classList.remove('hidden');
}

function formatBytes(b) {
    if (b >= 1073741824) return (b/1073741824).toFixed(2) + ' GB';
    if (b >= 1048576)    return (b/1048576).toFixed(2) + ' MB';
    if (b >= 1024)       return (b/1024).toFixed(2) + ' KB';
    return b + ' B';
}

uploadForm.addEventListener('submit', async e => {
    e.preventDefault();
    if (!fileInput.files.length) return;
    const btn = uploadBtn;
    btn.disabled = true;
    btn.innerHTML = '<span class="inline-flex items-center gap-2"><svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg> Mengupload...</span>';
    const fd = new FormData();
    fd.append('file', fileInput.files[0]);
    try {
        const res = await fetch('upload.php', { method:'POST', body: fd });
        const data = await res.json();
        showToast(data.status === 'success' ? 'success' : 'error', data.message);
        if (data.status === 'success') {
            fileInput.value = '';
            filePreview.classList.add('hidden');
            uploadBtn.classList.add('hidden');
            loadFiles();
            loadStats();
        }
    } catch(e) {
        showToast('error', 'Terjadi kesalahan saat upload.');
    }
    btn.disabled = false;
    btn.innerHTML = 'Upload Sekarang';
});

// init
loadStats();
loadFiles();
</script>

<script>
(function(){var t=localStorage.getItem('cs-theme');if(t==='light')document.documentElement.classList.add('light');
var b=document.getElementById('theme-toggle');
function icon(){b.textContent=document.documentElement.classList.contains('light')?'☀️':'🌙';}
icon();b.addEventListener('click',function(){var l=document.documentElement.classList.toggle('light');localStorage.setItem('cs-theme',l?'light':'dark');icon();});})();
</script>
</body>
</html>
