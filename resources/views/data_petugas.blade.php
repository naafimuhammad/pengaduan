<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Petugas | Admin</title>
    <script src="https://unpkg.com/@lucide/web"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #050505;
            --card: #121212;
            --border: rgba(255, 255, 255, 0.1);
            --accent: #ffffff;
            --text-dim: #a1a1aa;
            --danger: #ef4444;
        }

        * { box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background-color: var(--bg); color: white; margin: 0; padding: 0; min-height: 100vh; }

        /* Navigation Bar */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.2rem 5%;
            border-bottom: 1px solid var(--border);
            background: rgba(10, 10, 10, 0.8);
            backdrop-filter: blur(10px);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-brand { font-weight: 800; font-size: 1.1rem; letter-spacing: -1px; }
        .back-link { color: var(--text-dim); text-decoration: none; font-size: 0.85rem; transition: 0.3s; }
        .back-link:hover { color: white; }

        .container { max-width: 1000px; margin: 3rem auto; padding: 0 20px; }

        /* Header Section */
        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        h2 { font-weight: 800; font-size: 1.8rem; margin: 0; letter-spacing: -1px; }

        .btn-add {
            background: var(--accent);
            color: black;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s cubic-bezier(0.23, 1, 0.32, 1);
        }

        .btn-add:hover { transform: translateY(-2px); filter: brightness(0.9); }

        /* Table Design */
        .table-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 24px;
            overflow: hidden;
            animation: slideUp 0.6s ease forwards;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { 
            background: rgba(255,255,255,0.02); 
            padding: 18px 24px; 
            font-size: 0.75rem; 
            color: var(--text-dim); 
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid var(--border);
        }
        
        td { padding: 20px 24px; border-bottom: 1px solid var(--border); font-size: 0.95rem; }
        tr:last-child td { border: none; }
        tr:hover td { background: rgba(255,255,255,0.015); }

        /* Action Buttons */
        .action-group { display: flex; gap: 15px; }
        
        .btn-edit { color: var(--accent); text-decoration: none; font-size: 0.85rem; font-weight: 600; transition: 0.3s; }
        .btn-edit:hover { opacity: 0.6; }

        .btn-delete { color: var(--danger); text-decoration: none; font-size: 0.85rem; font-weight: 600; transition: 0.3s; }
        .btn-delete:hover { opacity: 0.6; }

        /* Role Badge */
        .badge {
            background: rgba(255,255,255,0.05);
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 0.8rem;
            color: var(--text-dim);
            border: 1px solid var(--border);
        }
    </style>
</head>
<body>

<nav>
    <div class="nav-brand">REPORT.HUB</div>
    <a href="/admin" class="back-link"> Kembali ke Dashboard</a>
</nav>

<div class="container">
    <div class="header-section">
        <h2>Data Petugas</h2>
        <a href="/petugas-tambah" class="btn-add">
            <i data-lucide="plus" style="width:18px"></i>
            Tambah Petugas
        </a>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Level</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $d)
                <tr>
                    <td style="font-weight: 600;">{{ $d->nama }}</td>
                    <td style="color: var(--text-dim)">{{ $d->username }}</td>
                    <td>
                        <span class="badge">{{ $d->level }}</span>
                    </td>
                    <td>
                        <div class="action-group">
                            <a href="/petugas-edit/{{ $d->id }}" class="btn-edit">Edit</a>
                            <a href="/petugas-hapus/{{ $d->id }}" class="btn-delete" onclick="return confirm('Hapus petugas ini?')">Hapus</a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
    // Initialize icons
    lucide.createIcons();
</script>

</body>
</html>