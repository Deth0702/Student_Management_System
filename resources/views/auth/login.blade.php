<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | StudentHub</title>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family: Arial, sans-serif;
            min-height:100vh;
            background:linear-gradient(135deg,#111c36,#1e3a8a);
            display:flex;
            align-items:center;
            justify-content:center;
            padding:20px;
        }

        .login-card {
            width:100%;
            max-width:410px;
            background:white;
            border-radius:16px;
            padding:34px 30px;
            box-shadow:0 20px 50px rgba(0,0,0,.3);
        }

        .brand { text-align:center; font-size:26px; font-weight:bold; color:#111c36; margin-bottom:6px; }
        .brand i { color:#2563eb; margin-right:6px; }
        .subtitle { text-align:center; color:#64748b; font-size:13px; margin-bottom:26px; }

        .form-group { margin-bottom:18px; }
        label { display:block; font-size:13px; font-weight:bold; color:#1e293b; margin-bottom:8px; }

        input[type=email], input[type=password] {
            width:100%;
            padding:13px;
            border:1px solid #dbe2ea;
            border-radius:8px;
            font-size:14px;
            outline:none;
        }

        input:focus { border-color:#2563eb; box-shadow:0 0 0 3px rgba(37,99,235,.12); }

        .remember { display:flex; align-items:center; gap:8px; font-size:13px; color:#475569; margin-bottom:22px; }
        .remember input { width:auto; }

        .error {
            background:#fee2e2;
            color:#991b1b;
            padding:11px 14px;
            border-radius:8px;
            font-size:13px;
            margin-bottom:18px;
        }

        button {
            width:100%;
            padding:13px;
            border:none;
            border-radius:8px;
            background:#2563eb;
            color:white;
            font-size:14px;
            font-weight:bold;
            cursor:pointer;
        }

        button:hover { background:#1d4ed8; }
    </style>
</head>
<body>

<div class="login-card">

    <div class="brand"><i class="fas fa-graduation-cap"></i> StudentHub</div>
    <div class="subtitle">Sign in to manage your school</div>

    @if($errors->any())
        <div class="error">
            <i class="fas fa-exclamation-circle"></i>
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.attempt') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email"
                   value="{{ old('email') }}" required autofocus>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>

        <label class="remember">
            <input type="checkbox" name="remember" value="1">
            Remember me
        </label>

        <button type="submit">
            <i class="fas fa-right-to-bracket"></i> Login
        </button>
    </form>

</div>

</body>
</html>
