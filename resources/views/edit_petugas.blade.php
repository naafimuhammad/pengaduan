<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Petugas | Admin</title>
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
        body { background-color: var(--bg); color: white; margin: 0; display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 20px; }

        .edit-container {
            width: 100%;
            max-width: 600px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 28px;
            padding: 2.5rem;
            animation: slideIn 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        h2 { font-weight: 800; font-size: 1.5rem; margin: 0; letter-spacing: -0.03em; }

        .back-link {
            color: var(--text-dim);
            text-decoration: none;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: 0.3s;
        }

        .back-link:hover { color: white; }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .full-width { grid-column: span 2; }

        .input-group { margin-bottom: 1.5rem; }

        .input-group label {
            display: block;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 8px;
            color: var(--text-dim);
        }

        input, select {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border);
            border-radius: 12px;
            color: white;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        input:focus, select:focus {
            outline: none;
            border-color: var(--accent);
            background: rgba(255, 255, 255, 0.07);
            box-shadow: 0 0 0 4px rgba(255, 255, 255, 0.03);
        }

        select option { background: #1a1a1a; color: white; }

        button {
            width: 100%;
            padding: 14px;
            background: var(--accent);
            color: black;
            border: none;
            border-radius: 12px;
            font-weight: 800;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 1rem;
            transition: 0.4s cubic-bezier(0.23, 1, 0.32, 1);
        }

        button:hover {
            transform: translateY(-2px);
            filter: brightness(0.9);
            box-shadow: 0 10px 20px rgba(0,0,0,0.4);
        }

        /* Responsive */
        @media (max-width: 480px) {
            .form-grid { grid-template-columns: 1fr; }
            .full-width { grid-column: span 1; }
        }
    </style>
</head>
<body>

<div class="edit-container">
    <div class="header">
        <h2>Edit Data Petugas</h2>
        <a href="/petugas-data" class="back-link">
            <i data-lucide="arrow-left" style="width:16px"></i> Kembali
        </a>
    </div>

    <form method="POST" action="/petugas-update/{{ $data->id }}">
        @csrf

        <div class="form-grid">
            <div class="input-group full-width">
                <label>Nomor Induk Karyawan (NIK)</label>
                <input type="text" name="nik" value="{{ $data->nik }}" placeholder="NIK Petugas" required>
            </div>

            <div class="input-group full-width">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" value="{{ $data->nama }}" placeholder="Nama Lengkap" required>
            </div>

            <div class="input-group">
                <label>Username</label>
                <input type="text" name="username" value="{{ $data->username }}" placeholder="Username" required>
            </div>

            <div class="input-group">
                <label>Nomor Telepon</label>
                <input type="text" name="telp" value="{{ $data->telp }}" placeholder="08xxxxxxxx" required>
            </div>

            <div class="input-group full-width">
                <label>Level Akses</label>
                <select name="level">
                    <option value="petugas" {{ $data->level == 'petugas' ? 'selected' : '' }}>Petugas</option>
                    <option value="admin" {{ $data->level == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>
        </div>

        <button type="submit">Update Data</button>
    </form>
</div>

<script>
    // Inisialisasi Lucide Icons
    lucide.createIcons();
</script>

</body>
</html>