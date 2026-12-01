<?php
// ⚠️ เปิดเฉพาะตอน Development เท่านั้น เมื่อขึ้น Production ให้เปลี่ยนเป็น false
ini_set('display_errors', 0);
error_reporting(E_ALL);
session_start();
require_once __DIR__ . '/../config/db.php';

if (isset($_SESSION['user_id'])) {
    header("Location: " . BASE_URL . "/" . $_SESSION['role'] . "/dashboard.php");
    exit();
}
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrfToken();
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error = 'กรุณากรอกชื่อผู้ใช้และรหัสผ่าน';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND status = 'active'");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            // ป้องกัน session fixation: สร้าง session id ใหม่ทุกครั้งที่ล็อกอินสำเร็จ
            session_regenerate_id(true);

            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['role']     = $user['role'];
            $_SESSION['avatar']   = $user['avatar'] ?? null;

            header("Location: " . BASE_URL . "/" . $user['role'] . "/dashboard.php");
            exit();
        } else {
            $error = 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ - ระบบแจ้งซ่อมไอที โรงเรียนบ้านครัว(ซิเมนต์ไทยสงเคราะห์)</title>
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>/assets/img/school-logo.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Prompt', 'Inter', sans-serif;
            background:
                linear-gradient(180deg, rgba(247, 249, 255, 0.22), rgba(247, 249, 255, 0.14)),
                url('<?= BASE_URL ?>/assets/img/school-bg.jpg') center center / cover no-repeat fixed,
                #eff6ff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            margin: 0;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.9);
            box-shadow: 0 20px 45px -12px rgba(15, 23, 42, 0.22);
            overflow: hidden;
        }

        .login-header {
            background: #2563eb;
            color: white;
            padding: 30px 24px;
            text-align: center;
        }

        .login-header .logo-badge {
            width: 78px;
            height: 78px;
            background: #ffffff;
            border-radius: 50%;
            padding: 4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.18);
            margin-bottom: 12px;
            overflow: hidden;
        }
        .login-header .logo-badge img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 50%;
        }

        .login-header h4 {
            font-weight: 700;
            margin: 0;
            font-size: 18px;
        }

        .login-header p {
            font-size: 13px;
            opacity: 0.85;
            margin: 4px 0 0;
        }

        .login-clock {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            margin-top: 12px;
            padding: 5px 14px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 999px;
            font-size: 12px;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.95);
        }

        .card-body {
            padding: 26px 28px 30px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 500;
            color: #475569;
            margin-bottom: 6px;
        }

        .input-group {
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #cbd5e1;
            transition: all 0.2s ease;
        }

        .input-group:focus-within {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .input-group-text {
            background-color: #f8fafc;
            border: none;
            color: #64748b;
            padding-left: 12px;
            padding-right: 12px;
        }

        .form-control {
            border: none !important;
            box-shadow: none !important;
            padding: 10px 12px;
            font-size: 14px;
            color: #0f172a;
        }

        .btn-login {
            background: #2563eb;
            border: none;
            border-radius: 8px;
            padding: 11px;
            font-size: 14.5px;
            font-weight: 600;
            color: #ffffff;
            transition: all 0.2s ease;
        }

        .btn-login:hover {
            background: #1d4ed8;
        }

        .alert {
            border-radius: 8px;
            font-size: 13px;
            padding: 11px 14px;
            border: none;
        }
    </style>
</head>
<body>

    <div class="login-card">
    <div class="login-header">
        <div class="logo-badge">
            <img src="<?= BASE_URL ?>/assets/img/school-logo.png" alt="โลโก้โรงเรียนบ้านครัว(ซิเมนต์ไทยสงเคราะห์)">
        </div>
        <h3>โรงเรียนบ้านครัว(ซิเมนต์ไทยสงเคราะห์)</h3>
        <p>ระบบแจ้งซ่อมคอมพิวเตอร์และอุปกรณ์ออนไลน์ภายในโรงเรียน</p>
        <div class="login-clock">
            <i class="bi bi-calendar3"></i>
            <span id="loginDate"></span>
            <span style="opacity:0.65;">•</span>
            <span id="loginTime">--:--</span> น.
        </div>
    </div>
    <div class="card-body">

        <?php if ($error): ?>
            <div class="alert alert-danger mb-4">
                <i class="bi bi-exclamation-circle-fill me-2"></i><?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($_SESSION['flash_error'])): ?>
            <div class="alert alert-warning mb-4">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($_SESSION['flash_error']) ?>
            </div>
            <?php unset($_SESSION['flash_error']); ?>
        <?php endif; ?>

        <form method="POST" onsubmit="this.querySelector('button[type=submit]').disabled = true;">
            <?= csrfInput() ?>
            <div class="mb-3">
                <label class="form-label">ชื่อผู้ใช้ (Username)</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="กรอกชื่อผู้ใช้" required autofocus>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label">รหัสผ่าน (Password)</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" id="loginPwd" class="form-control" placeholder="กรอกรหัสผ่าน" required>
                    <button class="input-group-text" type="button" onclick="togglePwd('loginPwd', this)" style="cursor:pointer; border-left:none;">
                        <i class="bi bi-eye-slash"></i>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn btn-login w-100">
                <i class="bi bi-box-arrow-in-right me-2"></i>เข้าสู่ระบบ
            </button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// แสดงวันที่/เวลาแบบย่อบรรทัดเดียวบนหน้า login (ไม่แสดงวินาที)
function updateLoginClock() {
    const now = new Date();
    const timeEl = document.getElementById('loginTime');
    const dateEl = document.getElementById('loginDate');
    if (!timeEl || !dateEl) return;
    timeEl.textContent = new Intl.DateTimeFormat('th-TH', {
        hour: '2-digit', minute: '2-digit', hour12: false
    }).format(now);
    dateEl.textContent = new Intl.DateTimeFormat('th-TH', {
        weekday: 'long', day: 'numeric', month: 'short', year: 'numeric'
    }).format(now);
}
updateLoginClock();
setInterval(updateLoginClock, 15000);

function togglePwd(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye-slash';
    }
}
</script>
</body>
</html>
