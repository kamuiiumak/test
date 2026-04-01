<?php
/**
 * login.php - Login Page
 * IMPORTANT: PHP session must be started BEFORE any HTML output
 */
require_once 'includes/auth.php';

// Already logged in → redirect to dashboard
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

// Generate CSRF token
$csrfToken = generateCsrfToken();

// Handle redirect messages
$msg = htmlspecialchars($_GET['msg'] ?? '', ENT_QUOTES, 'UTF-8');
$msgMap = [
    'timeout'         => ['icon' => 'clock',        'text' => 'เซสชันหมดอายุ กรุณาเข้าสู่ระบบใหม่',          'color' => '#fbbf24'],
    'session_invalid' => ['icon' => 'shield-halved', 'text' => 'เซสชันไม่ถูกต้อง กรุณาเข้าสู่ระบบใหม่',      'color' => '#f87171'],
    'access_denied'   => ['icon' => 'lock',          'text' => 'คุณไม่มีสิทธิ์เข้าถึงหน้านี้',              'color' => '#f87171'],
    'logged_out'      => ['icon' => 'check-circle',  'text' => 'ออกจากระบบเรียบร้อย',                        'color' => '#4ade80'],
];
$alertData = $msgMap[$msg] ?? null;
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="เข้าสู่ระบบบริหารจัดการโรงเรียนสาธิตวิทยา">
    <meta name="robots" content="noindex, nofollow">
    <title>เข้าสู่ระบบ | ระบบบริหารจัดการโรงเรียนสาธิตวิทยา</title>

    <link rel="icon" type="image/png" href="images/favicon.png">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --primary: #FE9EC7;
            --primary-dark: #f07eb0;
            --primary-deep: #d4608e;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Kanit', sans-serif;
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            background: #0f0c29;
            overflow: hidden; position: relative;
        }

        /* ANIMATED MESH GRADIENT BG */
        .bg-grad {
            position: fixed; inset: 0; z-index: 0;
            background: 
                radial-gradient(at 0% 0%, rgba(254, 158, 199, 0.4) 0px, transparent 50%),
                radial-gradient(at 50% 0%, rgba(124, 58, 237, 0.4) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(236, 72, 153, 0.4) 0px, transparent 50%),
                radial-gradient(at 50% 50%, rgba(15, 12, 41, 1) 0px, transparent 100%),
                #0f0c29;
            background-size: 200% 200%;
            animation: meshMove 15s ease infinite alternate;
        }
        @keyframes meshMove {
            0% { background-position: 0% 0%; }
            100% { background-position: 100% 100%; }
        }

        /* BLOBS (Modern Floating Glass) */
        .blob {
            position: fixed; border-radius: 50%; filter: blur(100px);
            opacity: .4; z-index: 0; animation: blobFloat 12s ease-in-out infinite;
        }
        .blob-1 { width:600px;height:600px;background:rgba(254,158,199,0.3);top:-200px;left:-200px; }
        .blob-2 { width:500px;height:500px;background:rgba(124,58,237,0.3);bottom:-150px;right:-150px;animation-delay:3s; }
        .blob-3 { width:400px;height:400px;background:rgba(236,72,153,0.3);top:40%;left:55%;animation-delay:6s; }
        
        @keyframes blobFloat {
            0%, 100% { transform: translate(0, 0) scale(1) rotate(0deg); }
            33% { transform: translate(50px, -50px) scale(1.1) rotate(10deg); }
            66% { transform: translate(-30px, 40px) scale(0.9) rotate(-10deg); }
        }

        /* CARD (Hyper-Glassmorphism) */
        .login-wrap { position:relative;z-index:10;width:100%;max-width:480px;padding:20px; }
        .login-card {
            background: rgba(255, 255, 255, 0.07);
            backdrop-filter: blur(30px); -webkit-backdrop-filter: blur(30px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 40px;
            box-shadow: 
                0 40px 100px rgba(0, 0, 0, 0.4),
                inset 0 1px 1px rgba(255, 255, 255, 0.2);
            padding: 50px 48px;
            animation: cardEntrance 1s cubic-bezier(0.19, 1, 0.22, 1) both;
            position: relative;
            overflow: hidden;
        }
        @keyframes cardEntrance {
            from { opacity: 0; transform: translateY(60px) scale(0.95); filter: blur(10px); }
            to   { opacity: 1; transform: translateY(0) scale(1); filter: blur(0); }
        }

        /* Glass Glow Effect */
        .login-card::after {
            content: ''; position: absolute; top: -50%; left: -50%; width: 200%; height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, transparent 60%);
            pointer-events: none;
        }

        /* LOGO */
        .logo-wrap { display:flex;align-items:center;justify-content:center;margin-bottom:8px; }
        .logo-circle {
            width:90px;height:90px;border-radius:50%;
            background:linear-gradient(135deg,#FE9EC7,#f07eb0);
            display:flex;align-items:center;justify-content:center;
            box-shadow:0 8px 30px rgba(254,158,199,.5),0 0 0 8px rgba(254,158,199,.1);
            animation:logoPulse 3s ease-in-out infinite;
        }
        @keyframes logoPulse {
            0%,100% { box-shadow:0 8px 30px rgba(254,158,199,.5),0 0 0 8px rgba(254,158,199,.1); }
            50%      { box-shadow:0 8px 40px rgba(254,158,199,.7),0 0 0 16px rgba(254,158,199,.06); }
        }
        .logo-circle img { width:55px;height:55px;object-fit:contain; }

        /* TITLES */
        .school-name { text-align:center;margin-bottom:4px;font-size:1.5rem;font-weight:700;color:#fff;text-shadow:0 2px 12px rgba(0,0,0,.3); }
        .school-sub  { text-align:center;margin-bottom:32px;font-size:.85rem;color:rgba(255,255,255,.6);letter-spacing:.5px; }

        /* ROLE TABS */
        .role-tabs {
            display:flex;gap:8px;margin-bottom:28px;
            background:rgba(0,0,0,.2);padding:5px;border-radius:14px;
        }
        .role-tab {
            flex:1;border:none;background:transparent;color:rgba(255,255,255,.55);
            font-family:'Kanit',sans-serif;font-size:.82rem;font-weight:500;
            padding:9px 6px;border-radius:10px;cursor:pointer;
            transition:all .25s cubic-bezier(.4,0,.2,1);
            display:flex;flex-direction:column;align-items:center;gap:3px;
        }
        .role-tab i { font-size:1rem; }
        .role-tab:hover { color:rgba(255,255,255,.85);background:rgba(255,255,255,.08); }
        .role-tab.active {
            background:linear-gradient(135deg,#FE9EC7,#f07eb0);color:#fff;
            box-shadow:0 4px 15px rgba(254,158,199,.5);transform:translateY(-1px);
        }

        /* INPUTS */
        .form-group { position:relative;margin-bottom:18px; }
        .input-icon {
            position:absolute;left:16px;top:50%;transform:translateY(-50%);
            color:rgba(255,255,255,.5);font-size:.9rem;z-index:1;transition:color .2s;
        }
        .form-ctrl {
            width:100%;padding:14px 46px 14px 42px;
            background:rgba(255,255,255,.08);
            border:1.5px solid rgba(255,255,255,.15);
            border-radius:12px;outline:none;color:#fff;
            font-family:'Kanit',sans-serif;font-size:.95rem;transition:all .25s;
            -webkit-appearance:none;
        }
        .form-ctrl::placeholder { color:rgba(255,255,255,.45); }
        .form-ctrl:focus {
            border-color:var(--primary);background:rgba(255,255,255,.12);
            box-shadow:0 0 0 3px rgba(254,158,199,.2);
        }
        .form-ctrl:focus + .input-icon { color:var(--primary); }
        .pw-toggle {
            position:absolute;right:14px;top:50%;transform:translateY(-50%);
            background:none;border:none;color:rgba(255,255,255,.45);cursor:pointer;
            padding:4px;font-size:.85rem;z-index:2;transition:color .2s;
        }
        .pw-toggle:hover { color:var(--primary); }

        /* LOCKOUT */
        #lockoutMsg {
            display:none;background:rgba(220,38,38,.15);border:1px solid rgba(220,38,38,.3);
            border-radius:10px;padding:10px 14px;color:#fca5a5;font-size:.85rem;
            text-align:center;margin-bottom:16px;
        }

        /* SUBMIT */
        .btn-login {
            width:100%;padding:14px;
            background:linear-gradient(135deg,#FE9EC7 0%,#f07eb0 50%,#d4608e 100%);
            background-size:200% auto;
            border:none;border-radius:12px;color:#fff;
            font-family:'Kanit',sans-serif;font-size:1rem;font-weight:600;letter-spacing:.5px;
            cursor:pointer;margin-top:10px;
            transition:all .3s cubic-bezier(.4,0,.2,1);
            box-shadow:0 6px 20px rgba(254,158,199,.5);
            position:relative;overflow:hidden;
        }
        .btn-login:hover { background-position:right center;transform:translateY(-2px);box-shadow:0 10px 30px rgba(254,158,199,.6); }
        .btn-login:active { transform:translateY(0); }
        .btn-login:disabled { opacity:.7;cursor:not-allowed;transform:none!important; }

        /* SPINNER */
        .spin-ring {
            display:inline-block;width:18px;height:18px;
            border:2px solid rgba(255,255,255,.4);border-top-color:#fff;
            border-radius:50%;animation:spin .7s linear infinite;vertical-align:middle;margin-right:6px;
        }
        @keyframes spin { to { transform:rotate(360deg); } }

        /* SECURITY BADGES */
        .sec-badges { display:flex;justify-content:center;gap:16px;margin-top:16px;flex-wrap:wrap; }
        .sec-badge { display:flex;align-items:center;gap:5px;color:rgba(255,255,255,.35);font-size:.72rem; }
        .sec-badge i { color:rgba(255,255,255,.5); }

        /* DEMO HINT */
        .demo-hint {
            background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);
            border-radius:10px;padding:10px 14px;margin-bottom:20px;font-size:.78rem;
            color:rgba(255,255,255,.55);
        }
        .demo-hint strong { color:rgba(255,255,255,.8); }
        .demo-hint code {
            background:rgba(255,255,255,.12);padding:1px 6px;border-radius:4px;
            color:#FE9EC7;font-family:monospace;font-size:.8rem;
        }

        /* ALERT */
        .redirect-alert {
            background:rgba(0,0,0,.2);border:1px solid rgba(255,255,255,.1);
            border-radius:10px;padding:10px 14px;margin-bottom:20px;
            display:flex;align-items:center;gap:10px;font-size:.85rem;
        }

        /* FOOTER */
        .login-footer { text-align:center;margin-top:28px;color:rgba(255,255,255,.4);font-size:.78rem; }
        .login-footer span { color:rgba(255,255,255,.6); }

        /* SHAKE */
        @keyframes shake {
            10%,90%      { transform:translateX(-2px); }
            20%,80%      { transform:translateX(4px); }
            30%,50%,70%  { transform:translateX(-6px); }
            40%,60%      { transform:translateX(6px); }
        }
        .shake { animation:shake .4s cubic-bezier(.36,.07,.19,.97) both; }

        @media(max-width:480px) {
            .login-card { padding:32px 24px; }
        }
    </style>
</head>
<body>

<!-- Background -->
<div class="bg-grad" aria-hidden="true"></div>
<div class="blob blob-1" aria-hidden="true"></div>
<div class="blob blob-2" aria-hidden="true"></div>
<div class="blob blob-3" aria-hidden="true"></div>
<div class="grid-overlay" aria-hidden="true"></div>

<main class="login-wrap" role="main">
    <div class="login-card" id="loginCard">

        <!-- Logo -->
        <div class="logo-wrap">
            <div class="logo-circle">
                <img src="images/favicon.png" alt="โลโก้โรงเรียนสาธิตวิทยา"
                     onerror="this.style.display='none';this.parentElement.innerHTML='<i class=\'fas fa-graduation-cap\' style=\'font-size:2rem;color:#fff\'></i>';">
            </div>
        </div>

        <h1 class="school-name">โรงเรียนสาธิตวิทยา</h1>
        <p class="school-sub">ระบบบริหารจัดการโรงเรียน &bull; Satit Wittaya School</p>

        <!-- Alert message -->
        <?php if ($alertData): ?>
        <div class="redirect-alert" style="color:<?= $alertData['color'] ?>">
            <i class="fas fa-<?= $alertData['icon'] ?>" aria-hidden="true"></i>
            <span><?= $alertData['text'] ?></span>
        </div>
        <?php endif; ?>

        <!-- Demo hint -->
        <div class="demo-hint" role="note">
            <i class="fas fa-circle-info me-1" aria-hidden="true"></i>
            <strong>บัญชีทดสอบ:</strong>
            Admin: <code>admin</code> &nbsp;|&nbsp; ครู: <code>T001</code> &nbsp;|&nbsp; นักเรียน: <code>S00001</code>
            &nbsp;(รหัสผ่าน: <code>password123</code>)
        </div>

        <!-- Role Tabs -->
        <div class="role-tabs" role="tablist" aria-label="เลือกประเภทผู้ใช้">
            <button type="button" class="role-tab active" data-role="admin" role="tab" aria-selected="true" id="tab-admin">
                <i class="fas fa-user-shield" aria-hidden="true"></i>
                <span>Admin</span>
            </button>
            <button type="button" class="role-tab" data-role="teacher" role="tab" aria-selected="false" id="tab-teacher">
                <i class="fas fa-chalkboard-teacher" aria-hidden="true"></i>
                <span>ครู</span>
            </button>
            <button type="button" class="role-tab" data-role="student" role="tab" aria-selected="false" id="tab-student">
                <i class="fas fa-user-graduate" aria-hidden="true"></i>
                <span>นักเรียน</span>
            </button>
        </div>

        <!-- Lockout warning -->
        <div id="lockoutMsg" role="alert" aria-live="assertive">
            <i class="fas fa-lock me-1" aria-hidden="true"></i>
            <span id="lockoutText"></span>
        </div>

        <!-- Login Form -->
        <form id="loginForm" novalidate autocomplete="off">
            <input type="hidden" name="csrf_token" id="csrfTokenInput" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="action" value="login">

            <!-- Username -->
            <div class="form-group">
                <input type="text" id="username" name="username"
                       class="form-ctrl"
                       placeholder="ชื่อผู้ใช้งาน (admin)"
                       autocomplete="username"
                       required maxlength="50"
                       aria-label="ชื่อผู้ใช้งาน" aria-required="true">
                <i class="fas fa-user input-icon" aria-hidden="true"></i>
            </div>

            <!-- Password -->
            <div class="form-group">
                <input type="password" id="password" name="password"
                       class="form-ctrl"
                       placeholder="รหัสผ่าน"
                       autocomplete="current-password"
                       required maxlength="128"
                       aria-label="รหัสผ่าน" aria-required="true">
                <i class="fas fa-lock input-icon" aria-hidden="true"></i>
                <button type="button" class="pw-toggle" id="pwToggle" aria-label="แสดง/ซ่อนรหัสผ่าน">
                    <i class="fas fa-eye" id="pwIcon" aria-hidden="true"></i>
                </button>
            </div>

            <!-- Submit -->
            <button type="submit" class="btn-login" id="btnLogin">
                <i class="fas fa-arrow-right-to-bracket me-2" aria-hidden="true"></i>เข้าสู่ระบบ
            </button>
        </form>

        <!-- Security badges -->
        <div class="sec-badges">
            <span class="sec-badge"><i class="fas fa-shield-halved" aria-hidden="true"></i> ป้องกัน SQL Injection</span>
            <span class="sec-badge"><i class="fas fa-lock" aria-hidden="true"></i> Encrypted Passwords</span>
            <span class="sec-badge"><i class="fas fa-clock" aria-hidden="true"></i> Session Timeout</span>
        </div>

        <p class="login-footer">&copy; 2026 <span>โรงเรียนสาธิตวิทยา</span> &mdash; ระบบบริหารจัดการ</p>
    </div>
</main>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function () {
    'use strict';

    // ---- Role tab UX ----
    const placeholders = {
        admin:   'ชื่อผู้ใช้ (admin)',
        teacher: 'รหัสครู เช่น T001',
        student: 'รหัสนักเรียน เช่น S00001',
    };

    $('.role-tab').on('click', function () {
        $('.role-tab').removeClass('active').attr('aria-selected','false');
        $(this).addClass('active').attr('aria-selected','true');
        $('#username').attr('placeholder', placeholders[$(this).data('role')]).val('').focus();
    });

    // ---- Password toggle ----
    $('#pwToggle').on('click', function () {
        const pw   = $('#password');
        const icon = $('#pwIcon');
        const show = pw.attr('type') === 'password';
        pw.attr('type', show ? 'text' : 'password');
        icon.toggleClass('fa-eye fa-eye-slash');
    });

    // ---- Form submit ----
    $('#loginForm').on('submit', function (e) {
        e.preventDefault();

        const u = $('#username').val().trim();
        const p = $('#password').val();

        if (!u || !p) {
            showSwal('warning', 'กรุณากรอกข้อมูล', 'กรุณากรอกชื่อผู้ใช้และรหัสผ่าน');
            return;
        }

        setLoading(true);

        $.ajax({
            url:      'api/auth_api.php',
            type:     'POST',
            data:     $(this).serialize(),
            dataType: 'json',
        })
        .done(function (res) {
            if (res.status === 'success') {
                $('#btnLogin')
                    .html('<i class="fas fa-check me-2"></i>เข้าสู่ระบบสำเร็จ!')
                    .css('background','linear-gradient(135deg,#10b981,#059669)');

                Swal.fire({
                    icon: 'success',
                    title: 'ยินดีต้อนรับ! 🎉',
                    text:  res.message,
                    timer: 1800,
                    timerProgressBar: true,
                    showConfirmButton: false,
                    background: 'rgba(15,12,41,0.95)',
                    color: '#fff',
                    iconColor: '#FE9EC7',
                }).then(function () {
                    window.location.href = res.redirect || 'dashboard.php';
                });

            } else if (res.locked) {
                setLoading(false);
                $('#lockoutText').text(res.message);
                $('#lockoutMsg').slideDown();
                $('#btnLogin').prop('disabled', true).html('<i class="fas fa-lock me-2"></i>บัญชีถูกล็อค');

            } else {
                setLoading(false);
                $('#loginCard').addClass('shake');
                setTimeout(function () { $('#loginCard').removeClass('shake'); }, 500);
                showSwal('error', 'เข้าสู่ระบบไม่สำเร็จ', res.message || 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง');
            }
        })
        .fail(function (xhr) {
            setLoading(false);
            var msg = (xhr.status === 403)
                ? 'กรุณาโหลดหน้าเว็บใหม่แล้วลองอีกครั้ง'
                : 'ไม่สามารถเชื่อมต่อกับเซิร์ฟเวอร์ได้';
            showSwal('error', 'เกิดข้อผิดพลาด', msg);
        });
    });

    function setLoading(state) {
        if (state) {
            $('#btnLogin').prop('disabled', true)
                .html('<span class="spin-ring"></span>กำลังตรวจสอบ...');
        } else {
            $('#btnLogin').prop('disabled', false)
                .html('<i class="fas fa-arrow-right-to-bracket me-2"></i>เข้าสู่ระบบ');
        }
    }

    function showSwal(icon, title, text) {
        Swal.fire({
            icon, title, text,
            confirmButtonColor: '#FE9EC7',
            background: 'rgba(15,12,41,0.95)',
            color: '#fff',
        });
    }
});
</script>
</body>
</html>
