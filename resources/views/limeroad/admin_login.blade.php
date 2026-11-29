<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>অ্যাডমিন লগইন — MDX Fashion Control Center</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Hind+Siliguri:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --gold: #D4AF37;
            --gold-light: #F6E05E;
            --bg-dark: #0B0F19;
            --card-bg: rgba(17, 24, 39, 0.92);
            --border-color: rgba(212, 175, 55, 0.35);
        }
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', 'Hind Siliguri', -apple-system, sans-serif;
            -webkit-tap-highlight-color: transparent;
        }
        body {
            background: radial-gradient(circle at 50% 20%, #1F2937 0%, #0B0F19 80%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 16px;
            color: #F9FAFB;
        }
        .login-card {
            background: var(--card-bg);
            border: 1.5px solid var(--border-color);
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.6), 0 0 30px rgba(212, 175, 55, 0.15);
            width: 100%;
            max-width: 420px;
            padding: 32px 24px;
            backdrop-filter: blur(16px);
            text-align: center;
            animation: fadeInCard 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes fadeInCard {
            from { opacity: 0; transform: translateY(16px) scale(0.97); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .logo-wrap {
            width: 76px;
            height: 76px;
            margin: 0 auto 16px;
            border-radius: 50%;
            border: 2.5px solid var(--gold);
            padding: 3px;
            background: #111827;
            box-shadow: 0 4px 16px rgba(212, 175, 55, 0.35);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .logo-wrap img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
        }
        .brand-title {
            font-size: 22px;
            font-weight: 900;
            color: #FFFFFF;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }
        .brand-title span {
            color: var(--gold);
        }
        .security-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(212, 175, 55, 0.12);
            color: var(--gold);
            border: 1px solid rgba(212, 175, 55, 0.3);
            border-radius: 20px;
            padding: 4px 12px;
            font-size: 11.5px;
            font-weight: 700;
            margin-bottom: 22px;
        }
        .form-group {
            text-align: left;
            margin-bottom: 18px;
        }
        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #E5E7EB;
            margin-bottom: 7px;
        }
        .input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }
        .input-icon {
            position: absolute;
            left: 14px;
            color: #9CA3AF;
            font-size: 16px;
            pointer-events: none;
        }
        .form-input {
            width: 100%;
            height: 48px;
            background: #1E293B;
            border: 1.5px solid #374151;
            border-radius: 12px;
            padding: 0 44px 0 42px;
            color: #FFFFFF;
            font-size: 14px;
            font-weight: 600;
            outline: none;
            transition: all 0.2s;
        }
        .form-input:focus {
            border-color: var(--gold);
            background: #182234;
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.2);
        }
        .toggle-pwd-btn {
            position: absolute;
            right: 12px;
            background: none;
            border: none;
            color: #9CA3AF;
            font-size: 16px;
            cursor: pointer;
            padding: 6px;
        }
        .toggle-pwd-btn:hover {
            color: var(--gold);
        }
        .btn-submit {
            width: 100%;
            height: 48px;
            background: linear-gradient(135deg, #D4AF37 0%, #AA820A 100%);
            color: #111827;
            font-size: 15px;
            font-weight: 800;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(212, 175, 55, 0.4);
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 6px;
        }
        .btn-submit:hover, .btn-submit:active {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(212, 175, 55, 0.55);
            background: linear-gradient(135deg, #E2BC44 0%, #B88E10 100%);
        }
        .alert-box {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.4);
            color: #FCA5A5;
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 12.5px;
            font-weight: 600;
            margin-bottom: 18px;
            text-align: left;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .alert-success {
            background: rgba(16, 185, 129, 0.15);
            border: 1px solid rgba(16, 185, 129, 0.4);
            color: #6EE7B7;
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 12.5px;
            font-weight: 600;
            margin-bottom: 18px;
            text-align: left;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .cred-hint {
            background: rgba(255, 255, 255, 0.04);
            border: 1px dashed rgba(212, 175, 55, 0.25);
            border-radius: 10px;
            padding: 10px 12px;
            margin-top: 18px;
            font-size: 12px;
            color: #9CA3AF;
            line-height: 1.5;
        }
        .cred-hint b {
            color: var(--gold);
        }
        .back-link {
            display: inline-block;
            margin-top: 16px;
            font-size: 12.5px;
            color: #9CA3AF;
            text-decoration: none;
            transition: color 0.2s;
        }
        .back-link:hover {
            color: #FFFFFF;
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="logo-wrap">
            <img src="{{ asset('images/logo.png') }}" alt="MDX Fashion">
        </div>
        <h1 class="brand-title">MDX <span>Fashion</span></h1>
        <div class="security-badge">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            <span>সুরক্ষিত অ্যাডমিন প্যানেল</span>
        </div>

        @if(session('status'))
            <div class="alert-success">
                <span>✓</span>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="alert-box">
                <span>⚠️</span>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if($errors->has('login'))
            <div class="alert-box">
                <span>✕</span>
                <span>{{ $errors->first('login') }}</span>
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label" for="username">অ্যাডমিন ইউজারনেম</label>
                <div class="input-wrap">
                    <span class="input-icon">👤</span>
                    <input type="text" id="username" name="username" class="form-input" placeholder="admin12345" value="{{ old('username', 'admin12345') }}" required autocomplete="username" autofocus>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">অ্যাডমিন পাসওয়ার্ড</label>
                <div class="input-wrap">
                    <span class="input-icon">🔒</span>
                    <input type="password" id="password" name="password" class="form-input" placeholder="পাসওয়ার্ড দিন" required autocomplete="current-password">
                    <button type="button" class="toggle-pwd-btn" onclick="togglePasswordVisibility()" aria-label="Toggle Password">
                        <span id="pwdEyeIcon">👁️</span>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-submit">
                <span>ড্যাশবোর্ডে লগইন করুন</span>
                <span>→</span>
            </button>
        </form>

        <div class="cred-hint">
            <div>অনুমোদিত অ্যাডমিন ক্রেডেনশিয়াল:</div>
            <div>ইউজারনেম: <b>admin12345</b> | পাসওয়ার্ড: <b>admin123</b></div>
        </div>

        <a href="{{ route('home') }}" class="back-link">← মূল ওয়েবসাইটে ফিরে যান</a>
    </div>

    <script>
        function togglePasswordVisibility() {
            const pwdInput = document.getElementById('password');
            const eyeIcon = document.getElementById('pwdEyeIcon');
            if (pwdInput.type === 'password') {
                pwdInput.type = 'text';
                eyeIcon.textContent = '🙈';
            } else {
                pwdInput.type = 'password';
                eyeIcon.textContent = '👁️';
            }
        }
    </script>
</body>
</html>
