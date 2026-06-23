<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Admin — ApotekOWI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Sora:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-base: #080e1a;
            --bg-surface: #0e1829;
            --bg-card: #111f35;
            --border: #1e3050;
            --text: #e8f0fe;
            --muted: #7a9bbf;
            --teal: #06b6d4;
            --danger: #fb7185;
        }

        * { box-sizing: border-box; }

        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            padding: 24px;
            color: var(--text);
            background:
                radial-gradient(circle at 15% 15%, rgba(6, 182, 212, .12), transparent 30%),
                radial-gradient(circle at 85% 80%, rgba(59, 130, 246, .11), transparent 32%),
                var(--bg-base);
            font-family: 'Sora', sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            padding: 36px;
            background: rgba(17, 31, 53, .96);
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow: 0 28px 80px rgba(0, 0, 0, .35);
        }

        .brand { display: flex; align-items: center; gap: 12px; margin-bottom: 30px; }
        .brand-mark {
            display: grid; place-items: center; width: 42px; height: 42px;
            color: #fff; background: linear-gradient(135deg, #06b6d4, #0e7490);
            border-radius: 11px; box-shadow: 0 0 22px rgba(6, 182, 212, .28);
            font-size: 18px; font-weight: 700;
        }
        .brand-name { margin: 0; font-size: 17px; font-weight: 700; }
        .brand-name span { color: var(--teal); }
        .eyebrow { margin: 3px 0 0; color: var(--muted); font: 11px 'JetBrains Mono', monospace; }
        h1 { margin: 0 0 8px; font-size: 23px; letter-spacing: -.5px; }
        .intro { margin: 0 0 26px; color: var(--muted); font-size: 13px; line-height: 1.65; }
        label { display: block; margin: 0 0 8px; color: #bfd0e8; font-size: 12px; font-weight: 600; }
        .field { margin-bottom: 18px; }
        input {
            width: 100%; padding: 12px 13px; color: var(--text); outline: none;
            background: var(--bg-surface); border: 1px solid var(--border); border-radius: 9px;
            font: 13px 'Sora', sans-serif; transition: border-color .15s, box-shadow .15s;
        }
        input:focus { border-color: var(--teal); box-shadow: 0 0 0 3px rgba(6, 182, 212, .12); }
        .remember { display: flex; align-items: center; gap: 8px; margin: 2px 0 22px; color: var(--muted); font-size: 12px; }
        .remember input { width: 15px; height: 15px; accent-color: var(--teal); }
        button {
            width: 100%; padding: 12px 16px; cursor: pointer; color: #04222a;
            background: var(--teal); border: 0; border-radius: 9px; font: 700 13px 'Sora', sans-serif;
            transition: filter .15s, transform .15s;
        }
        button:hover { filter: brightness(1.08); transform: translateY(-1px); }
        .message { margin: 0 0 20px; padding: 11px 12px; border-radius: 8px; font-size: 12px; line-height: 1.5; }
        .message.error { color: #fecdd3; background: rgba(244, 63, 94, .1); border-left: 3px solid var(--danger); }
        .message.status { color: #99f6e4; background: rgba(6, 182, 212, .1); border-left: 3px solid var(--teal); }
        .demo {
            margin-top: 25px; padding: 13px 14px; color: var(--muted); background: rgba(8, 14, 26, .55);
            border: 1px dashed #294568; border-radius: 9px; font: 11px/1.7 'JetBrains Mono', monospace;
        }
        .demo strong { color: #bdebf4; font-weight: 600; }
        @media (max-width: 480px) { .login-card { padding: 28px 22px; } }
    </style>
</head>

<body>
    <main class="login-card">
        <div class="brand">
            <div class="brand-mark">+</div>
            <div>
                <p class="brand-name">Apotek<span>OWI</span></p>
                <p class="eyebrow">SISTEM PREDIKSI STOK</p>
            </div>
        </div>

        <h1>Masuk sebagai admin</h1>
        <p class="intro">Gunakan akun administrator untuk mengelola stok, transaksi, dan prediksi kebutuhan obat.</p>

        @if (session('status'))
            <p class="message status">{{ session('status') }}</p>
        @endif

        @if ($errors->any())
            <p class="message error">{{ $errors->first() }}</p>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" autocomplete="current-password" required>
            </div>
            <label class="remember" for="remember">
                <input id="remember" type="checkbox" name="remember" value="1">
                Ingat saya di perangkat ini
            </label>
            <button type="submit">Masuk ke dashboard</button>
        </form>

        <div class="demo">
            <strong>Akun demo</strong><br>
            Email: admin@apotekowi.test<br>
            Password: admin12345
        </div>
    </main>
</body>

</html>
