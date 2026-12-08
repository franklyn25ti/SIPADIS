<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta http-equiv="Content-Language" content="id">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Login - SIPADIS (Sistem Informasi Pengepul Kelapa Sawit)</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, shrink-to-fit=no" />
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <script type="module" crossorigin src="{{ asset('template/assets/scripts/main-Df65xusa.js') }}"></script>
    <link rel="stylesheet" crossorigin href="{{ asset('template/assets/styles/main.css') }}">
    <link rel="stylesheet" href="{{ asset('template/assets/styles/quantro-theme.css') }}">

    <style>
        :root {
            --login-bg: #f8f9fb;
            --login-accent: #f97316;
            --login-accent-deep: #ea580c;
            --login-amber: #f59e0b;
            --login-dark: #18191e;
            --login-text: #111827;
            --login-muted: #6b7280;
            --login-border: #e5e7eb;
        }

        body.login-page {
            min-height: 100vh;
            margin: 0;
            background:
                radial-gradient(900px 540px at 18% 20%, rgba(249, 115, 22, 0.13), transparent 65%),
                radial-gradient(850px 540px at 84% 80%, rgba(245, 158, 11, 0.12), transparent 65%),
                var(--login-bg) !important;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px 18px;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            overflow-x: hidden;
        }

        /* Main Split Card Container */
        .login-shell {
            width: 100%;
            max-width: 960px;
            background: #ffffff;
            border-radius: 28px;
            padding: 16px;
            display: grid;
            grid-template-columns: 1fr 1.08fr;
            min-height: 580px;
            box-shadow:
                0 32px 72px -18px rgba(17, 24, 39, 0.16),
                0 12px 32px -12px rgba(249, 115, 22, 0.12),
                0 0 0 1px rgba(237, 240, 245, 0.9);
            animation: cardEnter 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        @keyframes cardEnter {
            from {
                opacity: 0;
                transform: translateY(20px) scale(0.985);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* Left Visual Aurora Panel */
        .login-visual {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            padding: 34px 32px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: linear-gradient(140deg, #fb923c 0%, #c2410c 36%, #18191e 68%, #f59e0b 100%);
            color: #ffffff;
            isolation: isolate;
        }

        .aurora-layer {
            position: absolute;
            inset: -25%;
            z-index: 0;
            pointer-events: none;
            transition: filter 0.45s ease, transform 0.35s ease-out;
        }

        .login-visual.is-password-mode .aurora-layer {
            filter: saturate(1.12) brightness(0.86);
        }

        .aurora-blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(52px);
            will-change: transform;
            transition: transform 0.25s ease-out;
        }

        .aurora-blob-1 {
            width: 340px;
            height: 340px;
            top: -10%;
            left: -12%;
            background: radial-gradient(circle, #fde68a 0%, #fbbf24 55%, rgba(251, 191, 36, 0.12) 76%);
            opacity: 0.85;
            animation: blobFloat1 13s ease-in-out infinite alternate;
        }

        .aurora-blob-2 {
            width: 410px;
            height: 410px;
            bottom: -18%;
            left: -15%;
            background: radial-gradient(circle, #111827 0%, #18191e 58%, rgba(24, 25, 30, 0) 78%);
            opacity: 0.96;
            animation: blobFloat2 16s ease-in-out infinite alternate;
        }

        .aurora-blob-3 {
            width: 380px;
            height: 380px;
            top: 8%;
            right: -18%;
            background: radial-gradient(circle, #fff7ed 0%, #fed7aa 44%, rgba(254, 215, 170, 0) 76%);
            opacity: 0.9;
            animation: blobFloat3 14s ease-in-out infinite alternate;
        }

        .aurora-blob-4 {
            width: 300px;
            height: 300px;
            bottom: -10%;
            right: -6%;
            background: radial-gradient(circle, #f97316 0%, #ea580c 50%, rgba(234, 88, 12, 0) 78%);
            opacity: 0.9;
            animation: blobFloat4 11s ease-in-out infinite alternate;
        }

        @keyframes blobFloat1 {
            0% { transform: translate(0px, 0px) scale(1); }
            100% { transform: translate(38px, 44px) scale(1.12); }
        }

        @keyframes blobFloat2 {
            0% { transform: translate(0px, 0px) scale(1); }
            100% { transform: translate(42px, -36px) scale(1.08); }
        }

        @keyframes blobFloat3 {
            0% { transform: translate(0px, 0px) scale(1); }
            100% { transform: translate(-40px, 34px) scale(1.14); }
        }

        @keyframes blobFloat4 {
            0% { transform: translate(0px, 0px) scale(1); }
            100% { transform: translate(-30px, -42px) scale(1.1); }
        }

        .visual-noise {
            position: absolute;
            inset: 0;
            z-index: 1;
            background: radial-gradient(circle at 20% 20%, rgba(255, 255, 255, 0.12), transparent 55%);
            pointer-events: none;
        }

        .visual-top {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .visual-asterisk {
            width: 40px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            animation: idleFloat 4.8s ease-in-out infinite;
            transition: transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1), filter 0.25s ease;
        }

        .visual-asterisk svg {
            width: 34px;
            height: 34px;
            display: block;
            transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .visual-asterisk.is-reactive svg {
            filter: drop-shadow(0 0 10px rgba(255, 255, 255, 0.7));
        }

        @keyframes idleFloat {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-4px); }
        }

        .visual-live-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.16);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.28);
            color: #ffffff;
            font-size: 0.78rem;
            font-weight: 600;
            opacity: 0;
            transform: translateY(-6px) scale(0.96);
            transition: opacity 0.28s ease, transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.25s ease;
            max-width: 78%;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            pointer-events: none;
        }

        .visual-live-pill.is-visible {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        .visual-live-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #86efac;
            flex-shrink: 0;
            box-shadow: 0 0 0 3px rgba(134, 239, 172, 0.25);
        }

        .login-visual.is-password-mode .visual-live-dot {
            background: #fde047;
            box-shadow: 0 0 0 3px rgba(253, 224, 71, 0.28);
        }

        .visual-bottom {
            position: relative;
            z-index: 2;
            max-width: 315px;
        }

        .visual-eyebrow {
            font-size: 0.88rem;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.88);
            margin-bottom: 10px;
            letter-spacing: 0.01em;
        }

        .visual-headline {
            font-size: 1.55rem;
            font-weight: 700;
            line-height: 1.28;
            letter-spacing: -0.02em;
            color: #ffffff;
            margin: 0;
            text-shadow: 0 2px 18px rgba(17, 24, 39, 0.35);
        }

        /* Right Form Panel */
        .login-form-pane {
            padding: 38px 46px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-brand-mark {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
        }

        .form-asterisk {
            width: 26px;
            height: 26px;
            color: var(--login-accent);
            transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .form-brand-tag {
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.09em;
            color: #c2410c;
            background: rgba(249, 115, 22, 0.1);
            padding: 4px 10px;
            border-radius: 999px;
        }

        .login-title {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--login-text);
            letter-spacing: -0.025em;
            margin: 0 0 8px 0;
            line-height: 1.2;
        }

        .login-subtitle {
            font-size: 0.88rem;
            line-height: 1.55;
            color: var(--login-muted);
            margin: 0 0 26px 0;
        }

        .login-alert {
            border-radius: 12px;
            font-size: 0.83rem;
            padding: 10px 14px;
            margin-bottom: 18px;
            border: 1px solid #fecaca;
            background: #fef2f2;
            color: #b91c1c;
            display: flex;
            align-items: center;
            gap: 9px;
            animation: shakeX 0.42s ease-in-out;
        }

        @keyframes shakeX {
            0%, 100% { transform: translateX(0); }
            20% { transform: translateX(-6px); }
            45% { transform: translateX(6px); }
            70% { transform: translateX(-4px); }
            85% { transform: translateX(4px); }
        }

        .login-label-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 7px;
        }

        .login-label {
            font-size: 0.84rem;
            font-weight: 600;
            color: #1f2937;
            margin: 0;
        }

        .login-input-wrap {
            position: relative;
            margin-bottom: 18px;
        }

        .login-input {
            width: 100%;
            height: 46px;
            padding: 10px 15px !important;
            border-radius: 12px !important;
            border: 1.5px solid var(--login-border) !important;
            background-color: #ffffff !important;
            font-size: 0.9rem !important;
            color: var(--login-text) !important;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.16s ease;
        }

        .login-input-password {
            padding-right: 46px !important;
        }

        .login-input::placeholder {
            color: #9ca3af;
        }

        .login-input:focus {
            outline: none;
            border-color: var(--login-accent) !important;
            box-shadow: 0 0 0 4px rgba(249, 115, 22, 0.14) !important;
        }

        .login-input.is-typing {
            border-color: var(--login-amber) !important;
            box-shadow: 0 0 0 5px rgba(249, 115, 22, 0.18) !important;
        }

        .login-input.is-invalid {
            border-color: #ef4444 !important;
        }

        .password-toggle-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #9ca3af;
            width: 30px;
            height: 30px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: color 0.15s ease, background-color 0.15s ease;
        }

        .password-toggle-btn:hover {
            color: var(--login-accent);
            background-color: #fff7ed;
        }

        .login-remember {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 22px;
        }

        .login-remember .form-check-input {
            width: 17px;
            height: 17px;
            margin-top: 0;
            border-radius: 5px;
            border-color: #d1d5db;
            cursor: pointer;
        }

        .login-remember .form-check-input:checked {
            background-color: var(--login-accent);
            border-color: var(--login-accent);
        }

        .login-remember label {
            font-size: 0.84rem;
            color: var(--login-muted);
            cursor: pointer;
            user-select: none;
        }

        .btn-login-primary {
            position: relative;
            width: 100%;
            height: 46px;
            border: none;
            border-radius: 12px !important;
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%) !important;
            color: #ffffff !important;
            font-size: 0.92rem !important;
            font-weight: 700 !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            overflow: hidden;
            box-shadow:
                0 14px 28px -8px rgba(249, 115, 22, 0.48),
                0 4px 10px -2px rgba(234, 88, 12, 0.28) !important;
            transition: transform 0.18s ease, box-shadow 0.2s ease, opacity 0.2s ease !important;
        }

        .btn-login-primary::before {
            content: "";
            position: absolute;
            top: 0;
            left: -120%;
            width: 65%;
            height: 100%;
            background: linear-gradient(110deg, transparent, rgba(255, 255, 255, 0.26), transparent);
            transition: left 0.55s ease;
        }

        .btn-login-primary:hover::before {
            left: 140%;
        }

        .btn-login-primary:hover {
            transform: translateY(-1px);
            box-shadow:
                0 18px 34px -8px rgba(249, 115, 22, 0.58),
                0 6px 14px -2px rgba(234, 88, 12, 0.34) !important;
        }

        .btn-login-primary:active {
            transform: translateY(0);
        }

        .btn-login-primary:disabled {
            opacity: 0.82;
            cursor: wait;
        }

        /* Mobile / Tablet Responsive */
        @media (max-width: 859.98px) {
            body.login-page {
                padding: 18px 14px;
            }
            .login-shell {
                grid-template-columns: 1fr;
                max-width: 480px;
                min-height: auto;
                padding: 12px;
                border-radius: 24px;
            }
            .login-visual {
                min-height: 215px;
                padding: 24px 22px;
                border-radius: 16px;
            }
            .visual-headline {
                font-size: 1.22rem;
            }
            .login-form-pane {
                padding: 28px 20px 24px;
            }
            .login-title {
                font-size: 1.55rem;
            }
        }
    </style>
</head>

<body class="login-page">
    <div class="login-shell" id="loginShell">
        <!-- Left Animated Aurora Panel -->
        <div class="login-visual" id="loginVisual">
            <div class="aurora-layer" id="auroraLayer" aria-hidden="true">
                <span class="aurora-blob aurora-blob-1"></span>
                <span class="aurora-blob aurora-blob-2"></span>
                <span class="aurora-blob aurora-blob-3"></span>
                <span class="aurora-blob aurora-blob-4"></span>
            </div>
            <div class="visual-noise" aria-hidden="true"></div>

            <div class="visual-top">
                <span class="visual-asterisk" id="visualAsterisk" aria-hidden="true">
                    <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20 4V36M6.14359 12L33.8564 28M33.8564 12L6.14359 28" stroke="currentColor" stroke-width="4.6" stroke-linecap="round" />
                    </svg>
                </span>

                <div class="visual-live-pill" id="visualLivePill">
                    <span class="visual-live-dot"></span>
                    <span id="visualLiveText">Siap masuk ke SIPADIS</span>
                </div>
            </div>

            <div class="visual-bottom">
                <div class="visual-eyebrow">Kelola dengan mudah</div>
                <h2 class="visual-headline">Pusat kendali pasokan TBS, distribusi PKS, dan keuangan Anda</h2>
            </div>
        </div>

        <!-- Right Form Panel -->
        <div class="login-form-pane">
            <div class="form-brand-mark">
                <span class="form-asterisk" id="formAsterisk" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20 4V36M6.14359 12L33.8564 28M33.8564 12L6.14359 28" stroke="currentColor" stroke-width="5" stroke-linecap="round" />
                    </svg>
                </span>
                <span class="form-brand-tag">SIPADIS</span>
            </div>

            <h1 class="login-title">Masuk ke SIPADIS</h1>
            <p class="login-subtitle">
                Akses pencatatan pasokan petani, pengiriman PKS, dan arus kas dalam satu tempat.
            </p>

            @if($errors->any())
                <div class="login-alert" role="alert">
                    <i class="fa fa-exclamation-circle flex-shrink-0"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" id="loginForm">
                @csrf

                <div class="login-label-row">
                    <label for="login" class="login-label">Username atau Email</label>
                </div>
                <div class="login-input-wrap">
                    <input
                        type="text"
                        id="login"
                        name="login"
                        class="form-control login-input @error('login') is-invalid @enderror"
                        value="{{ old('login') }}"
                        placeholder="Masukkan username atau email"
                        autocomplete="username"
                        required
                        autofocus
                    >
                </div>

                <div class="login-label-row">
                    <label for="password" class="login-label">Password</label>
                </div>
                <div class="login-input-wrap">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control login-input login-input-password @error('password') is-invalid @enderror"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >
                    <button
                        type="button"
                        class="password-toggle-btn"
                        id="togglePasswordBtn"
                        aria-label="Tampilkan atau sembunyikan password"
                        title="Lihat / Sembunyikan Password"
                    >
                        <i class="fa fa-eye" id="togglePasswordIcon"></i>
                    </button>
                </div>

                <div class="form-check login-remember">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember">Ingat Saya</label>
                </div>

                <button type="submit" class="btn btn-login-primary" id="loginSubmitBtn">
                    <span>Masuk ke Sistem</span>
                    <i class="fa fa-arrow-right"></i>
                </button>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const loginShell = document.getElementById('loginShell');
            const loginVisual = document.getElementById('loginVisual');
            const auroraLayer = document.getElementById('auroraLayer');
            const visualAsterisk = document.getElementById('visualAsterisk');
            const visualAsteriskSvg = visualAsterisk ? visualAsterisk.querySelector('svg') : null;
            const formAsterisk = document.getElementById('formAsterisk');
            const visualLivePill = document.getElementById('visualLivePill');
            const visualLiveText = document.getElementById('visualLiveText');

            const loginInput = document.getElementById('login');
            const passwordInput = document.getElementById('password');
            const togglePasswordBtn = document.getElementById('togglePasswordBtn');
            const togglePasswordIcon = document.getElementById('togglePasswordIcon');
            const loginForm = document.getElementById('loginForm');
            const submitBtn = document.getElementById('loginSubmitBtn');

            let typingPulseTimer = null;
            let spinDeg = 0;

            function triggerTypingAnimation() {
                if (!loginInput) return;

                spinDeg += 24;
                if (visualAsteriskSvg) {
                    visualAsteriskSvg.style.transform = 'rotate(' + spinDeg + 'deg) scale(1.12)';
                }
                if (formAsterisk) {
                    formAsterisk.style.transform = 'rotate(' + spinDeg + 'deg)';
                }
                if (visualAsterisk) {
                    visualAsterisk.classList.add('is-reactive');
                }
                loginInput.classList.add('is-typing');

                clearTimeout(typingPulseTimer);
                typingPulseTimer = setTimeout(function () {
                    if (visualAsteriskSvg) {
                        visualAsteriskSvg.style.transform = 'rotate(' + spinDeg + 'deg) scale(1)';
                    }
                    if (visualAsterisk) {
                        visualAsterisk.classList.remove('is-reactive');
                    }
                    loginInput.classList.remove('is-typing');
                }, 260);
            }

            if (loginInput) {
                loginInput.addEventListener('input', triggerTypingAnimation);
                loginInput.addEventListener('focus', function () {
                    if (loginVisual) loginVisual.classList.remove('is-password-mode');
                    if (visualLivePill) visualLivePill.classList.remove('is-visible');
                });
            }

            if (passwordInput && loginVisual && visualLivePill && visualLiveText) {
                passwordInput.addEventListener('focus', function () {
                    loginVisual.classList.add('is-password-mode');
                    visualLiveText.textContent = 'Mode Aman • Kata sandi terlindungi';
                    visualLivePill.classList.add('is-visible');
                });
                passwordInput.addEventListener('blur', function () {
                    loginVisual.classList.remove('is-password-mode');
                    visualLivePill.classList.remove('is-visible');
                });
            }

            if (togglePasswordBtn && passwordInput && togglePasswordIcon) {
                togglePasswordBtn.addEventListener('click', function () {
                    const isHidden = passwordInput.getAttribute('type') === 'password';
                    passwordInput.setAttribute('type', isHidden ? 'text' : 'password');
                    togglePasswordIcon.classList.toggle('fa-eye', !isHidden);
                    togglePasswordIcon.classList.toggle('fa-eye-slash', isHidden);
                    passwordInput.focus();
                });
            }

            if (loginShell && auroraLayer) {
                loginShell.addEventListener('mousemove', function (e) {
                    if (window.innerWidth < 860) return;
                    const rect = loginShell.getBoundingClientRect();
                    const relX = (e.clientX - rect.left) / rect.width - 0.5;
                    const relY = (e.clientY - rect.top) / rect.height - 0.5;
                    auroraLayer.style.transform = 'translate3d(' + (relX * -22).toFixed(1) + 'px, ' + (relY * -22).toFixed(1) + 'px, 0)';
                });

                loginShell.addEventListener('mouseleave', function () {
                    auroraLayer.style.transform = 'translate3d(0, 0, 0)';
                });
            }

            if (loginForm && submitBtn) {
                loginForm.addEventListener('submit', function () {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i><span>Memproses Masuk...</span>';
                });
            }
        });
    </script>
</body>

</html>
