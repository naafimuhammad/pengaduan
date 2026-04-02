<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Pengaduan Masyarakat</title>
    <script src="https://unpkg.com/@lucide/web"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-main: #0a0a0a;
            --accent: #ffffff;
            --glass: rgba(255, 255, 255, 0.03);
            --border: rgba(255, 255, 255, 0.1);
            --text-muted: #a1a1aa;
        }

        * {
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg-main);
            color: white;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 40px 20px;
        }

        .register-container {
            width: 100%;
            max-width: 500px;
            padding: 2.5rem;
            background: var(--glass);
            border: 1px solid var(--border);
            border-radius: 24px;
            backdrop-filter: blur(10px);
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        h2 {
            font-weight: 800;
            font-size: 2rem;
            margin-bottom: 0.5rem;
            letter-spacing: -0.05em;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .login-link {
            color: var(--accent);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            border-bottom: 1px solid var(--accent);
            padding-bottom: 2px;
        }

        .alert {
            padding: 12px;
            border-radius: 12px;
            font-size: 0.85rem;
            margin-bottom: 1.5rem;
            background: rgba(239, 68, 68, 0.1);
            color: #f87171;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .full-width { grid-column: span 2; }

        .input-group {
            margin-bottom: 1.2rem;
        }

        .input-group label {
            display: block;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 8px;
            color: var(--text-muted);
        }

        input, select {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border);
            border-radius: 12px;
            color: white;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        select option { background: #1a1a1a; color: white; }

        input:focus, select:focus {
            outline: none;
            border-color: var(--accent);
            background: rgba(255, 255, 255, 0.08);
        }

        #kodeAdmin {
            grid-column: span 2;
            padding: 15px;
            background: rgba(255, 255, 255, 0.02);
            border-radius: 12px;
            border: 1px dashed var(--border);
            animation: fadeIn 0.4s ease forwards;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        button {
            width: 100%;
            padding: 14px;
            background: var(--accent);
            color: black;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
            margin-top: 1rem;
        }

        button:hover {
            transform: translateY(-2px);
            filter: brightness(0.9);
        }

        .loaded .register-container {
            opacity: 1;
            transform: translateY(0);
        }

        /* Responsif untuk HP */
        @media (max-width: 480px) {
            .form-grid { grid-template-columns: 1fr; }
            .full-width { grid-column: span 1; }
        }
    </style>
</head>
<body onload="document.body.classList.add('loaded')">

<div class="register-container">
    <div class="header-section">
        <h2>Register</h2>
        <a href="/" class="login-link">Login</a>
    </div>

    @if(session('error'))
    <div class="alert">
        {{ session('error') }}
    </div>
    @endif

    <form method="POST" action="/register">
        @csrf

        <div class="form-grid">
            <div class="input-group full-width">
                <label>NIK</label>
                <input type="text" name="nik" placeholder="Contoh: 3201xxxxxxxx" required>
            </div>

            <div class="input-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" placeholder="Nama anda" required>
            </div>

            <div class="input-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Username" required>
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>

            <div class="input-group">
                <label>No. Telp</label>
                <input type="text" name="telp" placeholder="08xxxx" required>
            </div>

            <div class="input-group full-width">
                <label>Role / Level</label>
                <select name="level" id="role" onchange="cekRole()">
                    <option value="masyarakat">Masyarakat</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <div id="kodeAdmin" style="display:none;">
                <div class="input-group" style="margin-bottom: 0;">
                    <label>Kode Khusus Admin</label>
                    <input type="text" name="kode" placeholder="Masukkan kode otorisasi">
                </div>
            </div>
        </div>

        <button type="submit">Buat Akun Sekarang</button>
    </form>
</div>

<script>
function cekRole(){
    var role = document.getElementById("role").value;
    var kode = document.getElementById("kodeAdmin");

    if(role == "admin"){
        kode.style.display = "block";
    }else{
        kode.style.display = "none";
    }
}
</script>

</body>
</html>