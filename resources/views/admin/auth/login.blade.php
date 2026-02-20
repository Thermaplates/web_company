<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@700&family=Manrope:wght@400;500;600;700&display=swap');
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            min-height: 100vh;
            font-family: 'Manrope', sans-serif;
            background: radial-gradient(circle at 20% -10%, rgba(255, 255, 255, 0.12), transparent 35%), #080808;
            color: #f5f5f5;
            display: grid;
            place-items: center;
            padding: 1rem;
        }
        .card {
            width: min(460px, 100%);
            border: 1px solid #2a2a2a;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.03);
            padding: 1.4rem;
        }
        h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.1rem;
            margin-bottom: 0.3rem;
            text-transform: uppercase;
        }
        p { color: #a6a6a6; margin-bottom: 1rem; }
        .field { margin-bottom: 0.9rem; }
        .field label { display: block; margin-bottom: 0.28rem; font-weight: 600; font-size: 0.9rem; }
        .field input {
            width: 100%;
            background: #0d0d0d;
            border: 1px solid #393939;
            color: #fff;
            border-radius: 8px;
            padding: 0.62rem 0.66rem;
            font-family: inherit;
        }
        .btn {
            width: 100%;
            border: 1px solid #f2f2f2;
            border-radius: 999px;
            background: #f2f2f2;
            color: #111;
            padding: 0.65rem;
            font-weight: 700;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-top: 0.4rem;
        }
        .alert-error {
            margin-bottom: 1rem;
            border: 1px solid #7f3030;
            background: rgba(127, 48, 48, 0.2);
            border-radius: 10px;
            padding: 0.7rem 0.85rem;
            color: #ffd7d7;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Admin Login</h1>
        <p>Masuk untuk mengelola konten website.</p>

        @if($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.attempt') }}">
            @csrf
            <div class="field">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required>
            </div>
            <div class="field">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <div class="field">
                <label style="display:inline-flex; gap:0.5rem; align-items:center;">
                    <input type="checkbox" name="remember" value="1" style="width:auto;"> Remember me
                </label>
            </div>
            <button type="submit" class="btn">Masuk</button>
        </form>
    </div>
</body>
</html>

