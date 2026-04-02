<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User | Layanan Pengaduan</title>
    <script src="https://unpkg.com/@lucide/web"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #050505;
            --card: #121212;
            --border: rgba(255, 255, 255, 0.1);
            --accent: #ffffff;
            --text-dim: #a1a1aa;
            --chat-me: #ffffff;
            --chat-them: #262626;
        }

        * { box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background-color: var(--bg); color: white; margin: 0; padding: 0; min-height: 100vh; }

        /* Navigation */
        nav {
            display: flex; justify-content: space-between; align-items: center;
            padding: 1.2rem 5%; border-bottom: 1px solid var(--border);
            background: rgba(10, 10, 10, 0.8); backdrop-filter: blur(10px);
            position: sticky; top: 0; z-index: 100;
        }
        .logout-link { color: #f87171; text-decoration: none; font-size: 0.9rem; font-weight: 600; }

        .container { max-width: 1200px; margin: 2.5rem auto; padding: 0 20px; }

        /* Form Pengaduan */
        .report-form-card {
            background: var(--card); border: 1px solid var(--border);
            border-radius: 24px; padding: 2.5rem; margin-bottom: 3rem;
            animation: fadeIn 0.6s ease-out;
        }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        h3 { font-weight: 800; letter-spacing: -0.03em; margin-top: 0; margin-bottom: 1.5rem; }

        textarea {
            width: 100%; min-height: 120px; background: rgba(255,255,255,0.03);
            border: 1px solid var(--border); border-radius: 12px;
            padding: 15px; color: white; font-size: 1rem; resize: vertical; transition: 0.3s;
        }
        textarea:focus { outline: none; border-color: var(--accent); background: rgba(255,255,255,0.06); }

        .file-input-wrapper { margin: 1.5rem 0; }
        .file-input-wrapper label { display: block; font-size: 0.75rem; font-weight: 600; color: var(--text-dim); text-transform: uppercase; margin-bottom: 8px; }

        .btn-send {
            background: var(--accent); color: black; border: none;
            padding: 12px 30px; border-radius: 10px; font-weight: 800;
            cursor: pointer; transition: 0.3s; display: flex; align-items: center; gap: 8px;
        }
        .btn-send:hover { transform: translateY(-2px); filter: brightness(0.9); }

        /* Riwayat Tabel */
        .table-wrapper {
            background: var(--card); border: 1px solid var(--border);
            border-radius: 20px; overflow: hidden;
        }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { background: rgba(255,255,255,0.03); padding: 15px 20px; font-size: 0.75rem; color: var(--text-dim); text-transform: uppercase; }
        td { padding: 20px; border-bottom: 1px solid var(--border); vertical-align: top; }

        .status-pill { padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 700; }

        /* Chat System User */
        .chat-box {
            height: 220px; overflow-y: auto; padding: 12px;
            background: #0a0a0a; border-radius: 12px; border: 1px solid var(--border);
        }
        .msg { margin-bottom: 12px; max-width: 85%; }
        .msg-me { margin-left: auto; text-align: right; }
        .msg-them { margin-right: auto; text-align: left; }

        .bubble { display: inline-block; padding: 8px 12px; border-radius: 12px; font-size: 0.85rem; }
        .msg-me .bubble { background: var(--chat-me); color: black; border-bottom-right-radius: 2px; }
        .msg-them .bubble { background: var(--chat-them); color: white; border-bottom-left-radius: 2px; }
        .msg small { display: block; font-size: 0.7rem; color: var(--text-dim); margin-top: 4px; }

        .chat-form { display: flex; gap: 8px; margin-top: 10px; }
        .chat-form input {
            flex: 1; background: #1a1a1a; border: 1px solid var(--border);
            border-radius: 8px; padding: 8px 12px; color: white; font-size: 0.85rem;
        }
        .chat-form button { background: var(--accent); border: none; border-radius: 8px; padding: 0 12px; cursor: pointer; }

        /* Modal */
        #modalGambar {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.95); justify-content: center; align-items: center; z-index: 1000;
        }
    </style>
</head>
<body>

<nav>
    <div style="font-weight: 800; font-size: 1.1rem; letter-spacing: -1px;">USER.PORTAL</div>
    <a href="/logout" class="logout-link">Keluar Akun</a>
</nav>

<div class="container">
    <div class="report-form-card">
        <h3>Kirim Laporan Pengaduan</h3>
        <form method="POST" action="/kirim" enctype="multipart/form-data">
            @csrf
            <textarea name="isi" placeholder="Ceritakan detail pengaduan atau keluhan Anda di sini..." required></textarea>
            
            <div class="file-input-wrapper">
                <label>Lampiran Foto (Opsional)</label>
                <input type="file" name="foto" style="font-size: 0.8rem; color: var(--text-dim);">
            </div>

            <button type="submit" class="btn-send">
                <i data-lucide="send" style="width:18px"></i> Kirim Laporan
            </button>
        </form>
    </div>

    <h3>Riwayat Pengaduan Anda</h3>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th style="width: 25%">Laporan</th>
                    <th>Foto</th>
                    <th>Diskusi / Chat</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $d)
                <tr>
                    <td style="font-size: 0.9rem; line-height: 1.5;">{{ $d->isi_laporan }}</td>
                    
                    <td>
                        @if($d->foto)
                        <img src="/foto/{{ $d->foto }}" width="70" height="70" 
                             style="object-fit: cover; border-radius: 10px; cursor: pointer; border: 1px solid var(--border);"
                             onclick="lihatGambar(this.src)">
                        @endif
                    </td>

                    <td style="width: 320px;">
                        @php
                            $tanggapan = DB::table('tanggapan')->where('pengaduan_id',$d->id)->get();
                        @endphp
                        
                        <div class="chat-box">
                            @foreach($tanggapan as $t)
                                @if($t->petugas_id == session('id'))
                                    <div class="msg msg-me">
                                        <div class="bubble">{{ $t->isi_tanggapan }}</div>
                                        <small>Anda</small>
                                    </div>
                                @else
                                    <div class="msg msg-them">
                                        <div class="bubble">{{ $t->isi_tanggapan }}</div>
                                        <small>Petugas</small>
                                    </div>
                                @endif
                            @endforeach
                        </div>

                        <form class="chat-form" method="POST" action="/balas/{{ $d->id }}">
                            @csrf
                            <input type="text" name="isi" placeholder="Tulis balasan..." required>
                            <button type="submit"><i data-lucide="message-square" style="width:16px; color:black"></i></button>
                        </form>
                    </td>

                    <td>
                        @if($d->status == '0')
                            <span class="status-pill" style="background:rgba(248,113,113,0.1); color:#f87171">Belum</span>
                        @elseif($d->status == 'proses')
                            <span class="status-pill" style="background:rgba(251,191,36,0.1); color:#fbbf24">Proses</span>
                        @elseif($d->status == 'tolak')
                            <span class="status-pill" style="background:rgba(113,113,122,0.1); color:#71717a">Ditolak</span>
                        @else
                            <span class="status-pill" style="background:rgba(52,211,153,0.1); color:#34d399">Selesai</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div id="modalGambar" onclick="tutupGambar()">
    <span style="color:white; font-size:40px; position:absolute; top:20px; right:40px; cursor:pointer;">&times;</span>
    <img id="gambarBesar" style="max-width:90%; max-height:90%; border-radius:12px;">
</div>

<script>
    lucide.createIcons();

    function lihatGambar(src){
        document.getElementById("modalGambar").style.display = "flex";
        document.getElementById("gambarBesar").src = src;
    }

    function tutupGambar(){
        document.getElementById("modalGambar").style.display = "none";
    }

    window.onload = function() {
        document.querySelectorAll('.chat-box').forEach(box => {
            box.scrollTop = box.scrollHeight;
        });
    }
</script>

</body>
</html>