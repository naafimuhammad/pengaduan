<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Petugas Dashboard | Pengaduan</title>
    <script src="https://unpkg.com/@lucide/web"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #050505;
            --card: #121212;
            --border: rgba(255, 255, 255, 0.1);
            --accent: #ffffff;
            --text-dim: #a1a1aa;
            --chat-user: #262626;
            --chat-me: #ffffff;
        }

        * { box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background-color: var(--bg); color: white; margin: 0; padding: 0; min-height: 100vh; }

        /* Navbar */
        nav {
            display: flex; justify-content: space-between; align-items: center;
            padding: 1rem 5%; border-bottom: 1px solid var(--border);
            background: rgba(10, 10, 10, 0.8); backdrop-filter: blur(10px);
            position: sticky; top: 0; z-index: 100;
        }

        .logout-btn { color: #f87171; text-decoration: none; font-weight: 600; font-size: 0.9rem; }

        .container { max-width: 1300px; margin: 2rem auto; padding: 0 20px; }
        h2 { font-weight: 800; letter-spacing: -1px; margin-bottom: 2rem; }

        /* Table Style */
        .table-wrapper {
            background: var(--card); border: 1px solid var(--border);
            border-radius: 20px; overflow: hidden;
        }

        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { background: rgba(255,255,255,0.03); padding: 15px 20px; font-size: 0.75rem; color: var(--text-dim); text-transform: uppercase; }
        td { padding: 20px; border-bottom: 1px solid var(--border); vertical-align: top; }

        /* Chat System */
        .chat-container { width: 320px; }
        .chat-box {
            height: 250px; overflow-y: auto; padding: 12px;
            background: #0a0a0a; border-radius: 12px;
            border: 1px solid var(--border); scroll-behavior: smooth;
        }

        /* Bubble Chat */
        .msg { margin-bottom: 12px; max-width: 85%; }
        .msg-me { margin-left: auto; text-align: right; }
        .msg-user { margin-right: auto; text-align: left; }

        .bubble {
            display: inline-block; padding: 8px 12px; border-radius: 12px;
            font-size: 0.85rem; line-height: 1.4;
        }
        .msg-me .bubble { background: var(--chat-me); color: black; border-bottom-right-radius: 2px; }
        .msg-user .bubble { background: var(--chat-user); color: white; border-bottom-left-radius: 2px; }
        
        .msg small { display: block; font-size: 0.7rem; color: var(--text-dim); margin-top: 4px; }

        /* Chat Input */
        .chat-form { display: flex; gap: 8px; margin-top: 10px; }
        .chat-form input {
            flex: 1; background: #1a1a1a; border: 1px solid var(--border);
            border-radius: 8px; padding: 8px 12px; color: white; font-size: 0.85rem;
        }
        .chat-form button {
            background: var(--accent); border: none; border-radius: 8px;
            padding: 0 12px; cursor: pointer; font-weight: 700;
        }

        /* Action Buttons */
        .action-links { display: flex; flex-direction: column; gap: 8px; }
        .btn-action {
            text-decoration: none; padding: 8px 12px; border-radius: 8px;
            font-size: 0.8rem; font-weight: 700; text-align: center; transition: 0.3s;
        }
        .btn-proses { background: rgba(251,191,36,0.1); color: #fbbf24; }
        .btn-selesai { background: rgba(52,211,153,0.1); color: #34d399; }
        .btn-tolak { background: rgba(248,113,113,0.1); color: #f87171; }
        .btn-action:hover { filter: brightness(1.2); transform: translateX(3px); }

        /* Status Pills */
        .status-pill {
            padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 700;
        }

        /* Modal Gambar */
        #modalGambar {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.95); justify-content: center; align-items: center;
            z-index: 1000; backdrop-filter: blur(5px);
        }

        /* Scrollbar Custom */
        .chat-box::-webkit-scrollbar { width: 4px; }
        .chat-box::-webkit-scrollbar-thumb { background: var(--border); border-radius: 10px; }
    </style>
</head>
<body>

<nav>
    <div style="font-weight: 800; font-size: 1.1rem;">PETUGAS.PANEL</div>
    <a href="/logout" class="logout-btn">Logout</a>
</nav>

<div class="container">
    <h2>Dashboard Petugas</h2>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Laporan</th>
                    <th>Foto</th>
                    <th>Status</th>
                    <th>Interaksi Chat</th>
                    <th>Aksi Cepat</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $d)
                <tr>
                    <td style="max-width: 250px; font-size: 0.9rem; line-height: 1.6;">{{ $d->isi_laporan }}</td>

                    <td>
                        @if($d->foto)
                        <img src="/foto/{{ $d->foto }}" width="80" height="80" 
                             style="object-fit: cover; border-radius: 12px; cursor: pointer; border: 1px solid var(--border);"
                             onclick="lihatGambar(this.src)">
                        @endif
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

                    <td>
                        <div class="chat-container">
                            @php
                                $tanggapan = DB::table('tanggapan')
                                    ->where('pengaduan_id',$d->id)
                                    ->get();
                            @endphp

                            <div class="chat-box">
                                @foreach($tanggapan as $t)
                                    @if($t->petugas_id == session('id'))
                                        <div class="msg msg-me">
                                            <div class="bubble">{{ $t->isi_tanggapan }}</div>
                                            <small>Anda</small>
                                        </div>
                                    @else
                                        <div class="msg msg-user">
                                            <div class="bubble">{{ $t->isi_tanggapan }}</div>
                                            <small>Pelapor</small>
                                        </div>
                                    @endif
                                @endforeach
                            </div>

                            <form class="chat-form" method="POST" action="/tanggapan/{{ $d->id }}">
                                @csrf
                                <input type="text" name="isi" placeholder="Balas laporan..." required>
                                <button type="submit"><i data-lucide="send" style="width:16px; height:16px;"></i></button>
                            </form>
                        </div>
                    </td>

                    <td>
                        <div class="action-links">
                            <a href="/proses/{{ $d->id }}" class="btn-action btn-proses">Proses</a>
                            <a href="/selesai/{{ $d->id }}" class="btn-action btn-selesai">Selesai</a>
                            <a href="/tolak/{{ $d->id }}" class="btn-action btn-tolak">Tolak</a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div id="modalGambar" onclick="tutupGambar()">
    <span style="color:white; font-size:40px; position:absolute; top:20px; right:40px; cursor:pointer;">&times;</span>
    <img id="gambarBesar">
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

    // Auto scroll chat ke paling bawah
    window.onload = function() {
        document.querySelectorAll('.chat-box').forEach(box => {
            box.scrollTop = box.scrollHeight;
        });
    }
</script>

</body>
</html>