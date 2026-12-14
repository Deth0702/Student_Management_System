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

        .password-wrap { position:relative; }
        .password-wrap input[type=password],
        .password-wrap input[type=text] {
            width:100%;
            padding:13px 46px 13px 13px;
            border:1px solid #dbe2ea;
            border-radius:8px;
            font-size:14px;
            outline:none;
        }
        .password-wrap input:focus { border-color:#2563eb; box-shadow:0 0 0 3px rgba(37,99,235,.12); }
        .toggle-password {
            position:absolute;
            top:50%;
            right:6px;
            transform:translateY(-50%);
            width:38px;
            height:38px;
            padding:0;
            border:none;
            background:transparent;
            color:#64748b;
            font-size:16px;
            cursor:pointer;
            border-radius:8px;
        }
        .toggle-password:hover { background:#f1f5f9; color:#1e293b; }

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

        button.submit-btn {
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

        button.submit-btn:hover { background:#1d4ed8; }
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
            <div class="password-wrap">
                <input type="password" id="password" name="password" required>

                <button type="button" class="toggle-password" id="togglePassword"
                        aria-label="Show password" title="Show / hide password">
                    <i class="fas fa-eye" id="togglePasswordIcon"></i>
                </button>
            </div>
        </div>

        <label class="remember">
            <input type="checkbox" name="remember" value="1">
            Remember me
        </label>

        <button type="submit" class="submit-btn">
            <i class="fas fa-right-to-bracket"></i> Login
        </button>
    </form>

</div>


<script>
    (function () {
        var input = document.getElementById('password');
        var button = document.getElementById('togglePassword');
        var icon = document.getElementById('togglePasswordIcon');

        button.addEventListener('click', function () {
            var show = input.type === 'password';

            input.type = show ? 'text' : 'password';
            icon.className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
            button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            input.focus();
        });
    })();
</script>

</body>
</html>
