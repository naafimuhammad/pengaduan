<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Pengaduan</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/@lucide/web"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #050505;
            --card: #121212;
            --border: rgba(255, 255, 255, 0.1);
            --accent: #ffffff;
            --text-dim: #a1a1aa;
        }

        * { box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background-color: var(--bg); color: white; margin: 0; padding: 0; min-height: 100vh; }

        /* Navbar */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 5%;
            border-bottom: 1px solid var(--border);
            background: rgba(10, 10, 10, 0.8);
            backdrop-filter: blur(10px);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-links a {
            color: var(--text-dim);
            text-decoration: none;
            margin-left: 1.5rem;
            font-size: 0.9rem;
            transition: 0.3s;
            font-weight: 500;
        }

        .nav-links a:hover { color: var(--accent); }
        .logout { color: #f87171 !important; }

        .container { max-width: 1100px; margin: 2rem auto; padding: 0 20px; }

        /* Header & Filter */
        .header-flex {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 20px;
        }

        h2 { font-weight: 700; font-size: 1.8rem; margin: 0; letter-spacing: -1px; }

        .filter-box select {
            background: var(--card);
            color: white;
            border: 1px solid var(--border);
            padding: 8px 15px;
            border-radius: 8px;
            outline: none;
        }

        .btn-filter {
            background: var(--accent);
            color: black;
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        /* Stats Bento Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 2.5rem;
        }

        .stat-card {
            background: var(--card);
            border: 1px solid var(--border);
            padding: 1.5rem;
            border-radius: 20px;
            text-align: center;
            transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .stat-card:hover { transform: translateY(-5px); border-color: rgba(255,255,255,0.3); }
        .stat-card h4 { margin: 0; font-size: 0.8rem; color: var(--text-dim); text-transform: uppercase; }
        .stat-card p { margin: 10px 0 0; font-size: 2.5rem; font-weight: 800; }

        /* Chart Area */
        .chart-container {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 2rem;
            margin-bottom: 2.5rem;
        }

        /* Table Design */
        .table-wrapper {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
        }

        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { background: rgba(255,255,255,0.03); padding: 15px 20px; font-size: 0.85rem; color: var(--text-dim); }
        td { padding: 18px 20px; border-bottom: 1px solid var(--border); font-size: 0.95rem; }
        
        tr:last-child td { border: none; }
        tr:hover td { background: rgba(255,255,255,0.01); }

        .status-pill {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        img.thumbnail {
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
            object-fit: cover;
        }
        img.thumbnail:hover { opacity: 0.7; }

        /* Modal */
        #modalGambar {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.95); justify-content: center; align-items: center;
            z-index: 1000; backdrop-filter: blur(5px);
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

    </style>
</head>
<body>

<nav>
    <div style="font-weight: 800; font-size: 1.2rem; letter-spacing: -1px;">REPORT.HUB</div>
    <div class="nav-links">
        <a href="/petugas-data">Data Petugas</a>
        <a href="/print" target="_blank">Export PDF</a>
        <a href="/logout" class="logout">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="header-flex">
        <h2>Dashboard Admin</h2>
        
        <form class="filter-box" method="GET" action="/admin">
            <select name="bulan">
                <option value="">Semua Bulan</option>
                @for($i=1;$i<=12;$i++)
                <option value="{{ $i }}" {{ $bulan==$i?'selected':'' }}>Bulan {{ $i }}</option>
                @endfor
            </select>
            <button class="btn-filter">Filter</button>
        </form>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <h4>Belum</h4>
            <p style="color: #f87171">{{ $belum }}</p>
        </div>
        <div class="stat-card">
            <h4>Proses</h4>
            <p style="color: #fbbf24">{{ $proses }}</p>
        </div>
        <div class="stat-card">
            <h4>Selesai</h4>
            <p style="color: #34d399">{{ $selesai }}</p>
        </div>
        <div class="stat-card">
            <h4>Ditolak</h4>
            <p style="color: #71717a">{{ $tolak }}</p>
        </div>
    </div>

    <div class="chart-container">
        <canvas id="chart"></canvas>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>LAPORAN</th>
                    <th>FOTO</th>
                    <th>STATUS</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $d)
                <tr>
                    <td>{{ $d->isi_laporan }}</td>
                    <td>
                        @if($d->foto)
                        <img src="/foto/{{ $d->foto }}" width="60" height="60" class="thumbnail" onclick="lihatGambar(this.src)">
                        @else
                        <span style="color: var(--text-dim)">-</span>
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
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div id="modalGambar" onclick="tutupGambar()">
    <img id="gambarBesar" style="max-width:85%; max-height:85%; border-radius: 12px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);">
</div>

<script>
// CHART.JS CONFIGURATION
const ctx = document.getElementById('chart');
Chart.defaults.color = '#a1a1aa';
Chart.defaults.font.family = 'Inter';

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Belum','Proses','Selesai','Ditolak'],
        datasets: [{
            label: 'Jumlah Pengaduan',
            data: [{{ $belum }}, {{ $proses }}, {{ $selesai }}, {{ $tolak }}],
            backgroundColor: [
                'rgba(248, 113, 113, 0.8)', 
                'rgba(251, 191, 36, 0.8)', 
                'rgba(52, 211, 153, 0.8)', 
                'rgba(113, 113, 122, 0.8)'
            ],
            borderRadius: 8,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: 'rgba(255, 255, 255, 0.05)' }
            },
            x: {
                grid: { display: false }
            }
        }
    }
});

// MODAL FUNCTIONS
function lihatGambar(src){
    document.getElementById("modalGambar").style.display = "flex";
    document.getElementById("gambarBesar").src = src;
}
function tutupGambar(){
    document.getElementById("modalGambar").style.display = "none";
}
</script>

</body>
</html>